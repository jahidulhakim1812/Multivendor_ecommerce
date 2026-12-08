<?php
require_once __DIR__.'/config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post_guard();
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param('s', $_POST['email']);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();

    if (!$u || $u['role'] !== ($loginRole ?? 'customer') || !password_verify($_POST['password'], $u['password'])) {
        $error = 'Wrong email or password.';
    } elseif ($u['status'] !== 'approved') {
        $error = 'Your vendor account is waiting for admin approval.';
    } else {
        $returnToCheckout = $u['role'] === 'customer' && ($_POST['return'] ?? '') === 'checkout' && !empty($_SESSION['cart']);
        session_regenerate_id(true);
        if ($u['role'] !== 'customer') {
            $_SESSION['cart'] = [];
        }
        $_SESSION['user'] = ['id' => $u['id'], 'name' => $u['name'], 'role' => $u['role']];
        if ($u['role'] === 'admin')       header('Location: '.BASE.'/admin/dashboard.php');
        elseif ($u['role'] === 'vendor')  header('Location: '.BASE.'/vendor/dashboard.php');
        elseif ($returnToCheckout)        header('Location: '.BASE.'/checkout.php');
        else                              header('Location: '.BASE.'/index.php');
        exit;
    }
}
$returnToCheckout = ($_GET['return'] ?? '') === 'checkout';
include __DIR__.'/includes/header.php';
?>
<form class="box" method="post"><?= csrf_field() ?>
  <?php if ($returnToCheckout): ?><input type="hidden" name="return" value="checkout"><?php endif; ?>
  <h2><?= e(ucfirst($loginRole ?? "customer")) ?> Login</h2>
  <?php if (isset($_GET['registered'])): ?>
    <div class="alert success">
      Account created!
      <?= $_GET['registered'] === 'vendor' ? 'Please wait for admin approval before logging in.' : 'You can log in now.' ?>
    </div>
  <?php endif; ?>
    <?php if (isset($_GET['approval']) && $_GET['approval'] === 'pending'): ?>
      <div class="alert error">Your vendor account is waiting for super-admin approval.</div>
    <?php endif; ?>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <label>Email</label><input type="email" name="email" required>
  <label>Password</label><input type="password" name="password" required>
  <br><button class="btn">Login</button>
  <p class="muted"><a href="<?= BASE ?>/vendor/login.php">Vendor login</a> · <a href="<?= BASE ?>/admin/login.php">Super admin login</a><br>No account? <a href="<?= BASE ?>/register.php">Register here</a></p>
</form>
<?php include __DIR__.'/includes/footer.php'; ?>
