<?php
require_once '../config.php';
require_role('admin');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post_guard();
    $vendorId = (int)($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') !== 'approve_vendor' || $vendorId < 1) {
        $error = 'The vendor approval request is invalid.';
    } else {
        $stmt = $conn->prepare("UPDATE users SET status = 'approved' WHERE id = ? AND role = 'vendor' AND status = 'pending'");
        $stmt->bind_param('i', $vendorId);
        $stmt->execute();
        if ($stmt->affected_rows === 1) {
            $mailSent = approval_mail($vendorId);
            header('Location: vendors.php?updated=approved&mail=' . (int)$mailSent);
            exit;
        }
        $error = 'That vendor is no longer waiting for approval.';
    }
}

$pendingVendors = $conn->query("SELECT id, name, shop_name, email, phone, address, nid_front, nid_back, created_at FROM users WHERE role = 'vendor' AND status = 'pending' ORDER BY id ASC");
include '../includes/header.php';
?>
<main class="admin-page">
  <div class="admin-page-header">
    <div>
      <span class="admin-eyebrow">SELLER ONBOARDING</span>
      <h1>Vendor approvals</h1>
      <p>Review shop details and NID documents before activating new vendor accounts.</p>
    </div>
    <span class="admin-section-count"><?= $pendingVendors->num_rows ?> pending</span>
  </div>

  <?php if (($_GET['updated'] ?? '') === 'approved'): ?>
    <div class="alert success">
      Vendor approved and account activated.
      <?= ($_GET['mail'] ?? '0') === '1' ? 'The confirmation email was accepted by the mail transport.' : 'The confirmation email was not sent; check the mail configuration.' ?>
    </div>
  <?php endif; ?>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

  <section class="admin-data-section">
    <div class="admin-section-heading">
      <div><span class="admin-eyebrow">APPLICATION QUEUE</span><h2>Pending vendors</h2></div>
      <span class="admin-section-count"><?= $pendingVendors->num_rows ?> applications</span>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-data-table">
        <thead><tr><th>Applicant</th><th>Shop</th><th>Contact</th><th>Address</th><th>NID documents</th><th>Applied</th><th>Action</th></tr></thead>
        <tbody>
        <?php if ($pendingVendors->num_rows === 0): ?>
          <tr><td colspan="7" class="admin-empty-cell">There are no vendor applications waiting for approval.</td></tr>
        <?php else: ?>
          <?php while ($vendor = $pendingVendors->fetch_assoc()): ?>
          <tr>
            <td><strong><?= e($vendor['name']) ?></strong></td>
            <td><?= e($vendor['shop_name'] ?: '—') ?></td>
            <td><?= e($vendor['email']) ?><br><?= e($vendor['phone'] ?: '—') ?></td>
            <td><?= nl2br(e($vendor['address'] ?: '—')) ?></td>
            <td>
              <?php if ($vendor['nid_front'] && $vendor['nid_back']): ?>
                <a href="<?= BASE ?>/admin/vendor-document.php?vendor_id=<?= (int)$vendor['id'] ?>&amp;side=front" target="_blank" rel="noopener">Front</a>
                ·
                <a href="<?= BASE ?>/admin/vendor-document.php?vendor_id=<?= (int)$vendor['id'] ?>&amp;side=back" target="_blank" rel="noopener">Back</a>
              <?php else: ?>
                <span class="muted">Missing documents</span>
              <?php endif; ?>
            </td>
            <td><?= date('d M Y', strtotime($vendor['created_at'])) ?></td>
            <td>
              <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$vendor['id'] ?>">
                <button class="btn btn-small" type="submit" name="action" value="approve_vendor">Approve vendor</button>
              </form>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<?php include '../includes/footer.php'; ?>
