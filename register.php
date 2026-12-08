<?php
require_once 'config.php';
$error = '';
$name = '';
$email = '';
$phone = '';
$address = '';
$shop = '';
$role = 'customer';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post_guard();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $role = ($_POST['role'] ?? '') === 'vendor' ? 'vendor' : 'customer';
    $shop = trim($_POST['shop_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name === '' || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100 || strlen($pass) < 6) {
        $error = 'Enter a valid name and email. Password must be at least 6 characters.';
    } elseif ($phone === '' || strlen($phone) > 30) {
        $error = 'Enter a phone number of 30 characters or fewer.';
    } elseif ($role === 'vendor' && ($shop === '' || strlen($shop) > 100 || $address === '')) {
        $error = 'Vendors must provide a shop name and address.';
    } else {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'This email is already registered.';
        } else {
            $nidFront = null;
            $nidBack = null;
            $uploadedDocuments = [];
            if ($role === 'vendor') {
                try {
                    $nidFront = upload_vendor_nid_document('nid_front');
                    $uploadedDocuments[] = $nidFront;
                    $nidBack = upload_vendor_nid_document('nid_back');
                    $uploadedDocuments[] = $nidBack;
                } catch (RuntimeException $exception) {
                    foreach ($uploadedDocuments as $document) {
                        remove_vendor_nid_document($document);
                    }
                    $error = $exception->getMessage();
                }
            }

            if ($error === '') {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $status = $role === 'vendor' ? 'pending' : 'approved';
                $shopValue = $role === 'vendor' ? $shop : null;
                $phoneValue = $phone !== '' ? $phone : null;
                $addressValue = $address !== '' ? $address : null;
                try {
                    $stmt = $conn->prepare('INSERT INTO users (name, email, password, role, shop_name, status, phone, address, nid_front, nid_back) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
                    $stmt->bind_param('ssssssssss', $name, $email, $hash, $role, $shopValue, $status, $phoneValue, $addressValue, $nidFront, $nidBack);
                    $stmt->execute();
                } catch (mysqli_sql_exception $exception) {
                    foreach ($uploadedDocuments as $document) {
                        remove_vendor_nid_document($document);
                    }
                    error_log('Unable to create account: ' . $exception->getMessage());
                    $error = 'Your account could not be created. Please check the details and try again.';
                }

                if ($error === '') {
                    header('Location: ' . BASE . ($role === 'vendor' ? '/vendor/login.php' : '/login.php') . '?registered=' . $role);
                    exit;
                }
            }
        }
    }
}
include 'includes/header.php';
?>
<form class="box" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <h2>Create Account</h2>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <label for="register-name">Full Name</label>
  <input id="register-name" name="name" maxlength="100" autocomplete="name" value="<?= e($name) ?>" required>
  <label for="register-email">Email</label>
  <input id="register-email" type="email" name="email" maxlength="100" autocomplete="email" value="<?= e($email) ?>" required>
  <label for="register-password">Password</label>
  <input id="register-password" type="password" name="password" minlength="6" autocomplete="new-password" required>
  <label for="register-phone">Phone <span class="muted">(required)</span></label>
  <input id="register-phone" type="tel" name="phone" maxlength="30" autocomplete="tel" value="<?= e($phone) ?>" required>
  <label for="register-address">Address <span class="muted">(optional for customers; required for vendors)</span></label>
  <textarea id="register-address" name="address" rows="3" autocomplete="street-address"><?= e($address) ?></textarea>
  <label for="register-role">Register as</label>
  <select name="role" id="register-role">
    <option value="customer" <?= $role === 'customer' ? 'selected' : '' ?>>Customer</option>
    <option value="vendor" <?= $role === 'vendor' ? 'selected' : '' ?>>Vendor (seller)</option>
  </select>
  <div id="vendor-fields">
    <h3>Vendor details</h3>
    <p class="muted">Required for vendor accounts. Upload clear images or PDF scans of both sides of your NID. Documents are stored privately and can only be opened by an admin.</p>
    <label for="register-shop">Shop Name</label>
    <input id="register-shop" name="shop_name" maxlength="100" value="<?= e($shop) ?>">
    <label for="nid-front">NID front side (JPG, PNG, WebP, or PDF; max 5 MB)</label>
    <input id="nid-front" type="file" name="nid_front" accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf">
    <label for="nid-back">NID back side (JPG, PNG, WebP, or PDF; max 5 MB)</label>
    <input id="nid-back" type="file" name="nid_back" accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf">
  </div>
  <br><button class="btn" type="submit">Register</button>
</form>
<script>
var registrationRole = document.getElementById('register-role');
var vendorFields = document.getElementById('vendor-fields');
var vendorRequiredFields = [
  document.getElementById('register-address'),
  document.getElementById('register-shop'),
  document.getElementById('nid-front'),
  document.getElementById('nid-back')
];
function updateVendorFields() {
  var isVendor = registrationRole.value === 'vendor';
  vendorFields.hidden = !isVendor;
  vendorRequiredFields.forEach(function (field) { field.required = isVendor; });
}
registrationRole.addEventListener('change', updateVendorFields);
updateVendorFields();
</script>
<?php include 'includes/footer.php'; ?>
