<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_role('admin');
if (is_post()) {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    if (!in_array($action, ['pay', 'reject'], true)) {
        flash('error', 'Choose a valid payout action.');
        redirect('admin/payouts.php');
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $vendorId = val('SELECT vendor_id FROM payouts WHERE id = ?', [$id]);
        if (!$vendorId) {
            $pdo->rollBack();
            flash('error', 'This payout request no longer exists.');
            redirect('admin/payouts.php');
        }
        if (!one('SELECT id FROM vendors WHERE id = ? FOR UPDATE', [(int)$vendorId])) {
            $pdo->rollBack();
            flash('error', 'The vendor account for this payout no longer exists.');
            redirect('admin/payouts.php');
        }
        $p = one("SELECT p.*, u.email, u.name FROM payouts p JOIN vendors v ON v.id = p.vendor_id JOIN users u ON u.id = v.user_id WHERE p.id = ? AND p.status = 'requested' FOR UPDATE", [$id]);
        if (!$p) {
            $pdo->rollBack();
            flash('error', 'This request was already processed.');
            redirect('admin/payouts.php');
        }
        $noteValue = $_POST['note'] ?? '';
        $note = is_string($noteValue) ? trim($noteValue) : '';
        if ($action === 'pay') {
            $refValue = $_POST['ref'] ?? '';
            $ref = is_string($refValue) ? trim($refValue) : '';
            $updated = update('payouts', ['status' => 'paid', 'transaction_ref' => $ref ?: null, 'admin_note' => $note ?: null, 'processed_at' => now()], 'id = ? AND status = ?', [$p['id'], 'requested']);
        } else {
            $updated = update('payouts', ['status' => 'rejected', 'admin_note' => $note ?: null, 'processed_at' => now()], 'id = ? AND status = ?', [$p['id'], 'requested']);
        }
        if ($updated !== 1) throw new RuntimeException('The payout status could not be updated.');
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }

    if ($action === 'pay') {
        send_mail($p['email'], 'Payout of ' . money($p['amount']) . ' sent', email_html('Payout sent', '<p>Hi ' . e($p['name']) . ', we sent <b>' . e(money($p['amount'])) . '</b> to your ' . e($p['method']) . ' account <b>' . e($p['account']) . '</b>.' . ($ref ? '<br>Transaction reference: <b>' . e($ref) . '</b>' : '') . '</p>'));
        flash('success', 'Marked as paid and the vendor was notified.');
    } else {
        send_mail($p['email'], 'Payout request declined', email_html('Payout request declined', '<p>Hi ' . e($p['name']) . ', your payout request of ' . e(money($p['amount'])) . ' was declined.' . ($note !== '' ? '<br>Reason: ' . e($note) : '') . '</p><p>The amount is back in your available balance.</p>'));
        flash('success', 'Request rejected — the amount returns to the vendor balance.');
    }
    redirect('admin/payouts.php');
}
$st = input('status', 'requested');
$w = in_array($st, ['requested', 'paid', 'rejected']) ? 'p.status = ?' : '1'; $a = $w === '1' ? [] : [$st];
$rows = all("SELECT p.*, v.store_name FROM payouts p JOIN vendors v ON v.id = p.vendor_id WHERE $w ORDER BY p.id DESC LIMIT 200", $a);
panel_header('admin', 'Vendor payouts', 'payouts');
?>
<ul class="nav nav-pills mb-3"><?php foreach (['requested' => 'Requested', 'paid' => 'Paid', 'rejected' => 'Rejected', 'all' => 'All'] as $k => $l): ?><li class="nav-item"><a class="nav-link <?= $st === $k ? 'active' : '' ?>" href="?status=<?= $k ?>"><?= $l ?></a></li><?php endforeach; ?></ul>
<div class="card-box p-0"><div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>Vendor</th><th>Amount</th><th>Send to</th><th>Requested</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $p): ?><tr><td class="fw-semibold"><?= e($p['store_name']) ?></td><td class="fw-bold"><?= e(money($p['amount'])) ?></td><td><?= e(strtoupper($p['method'])) ?> <b><?= e($p['account']) ?></b><?php if ($p['vendor_note']): ?><div class="small text-muted"><?= e($p['vendor_note']) ?></div><?php endif; ?></td><td><?= dt($p['requested_at'], 'd M Y, h:i A') ?></td><td><?= badge($p['status']) ?><?php if ($p['transaction_ref']): ?><div class="small text-muted">Ref <?= e($p['transaction_ref']) ?></div><?php endif; ?></td>
<td class="text-end"><?php if ($p['status'] === 'requested'): ?><form method="post" class="d-flex gap-1 flex-wrap justify-content-end"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $p['id'] ?>"><input name="ref" class="form-control form-control-sm" style="width:130px" placeholder="Trx ref"><input name="note" class="form-control form-control-sm" style="width:130px" placeholder="Note"><button name="action" value="pay" class="btn btn-sm btn-success" onclick="return confirm('Confirm you have sent this payment?')">Mark paid</button><button name="action" value="reject" class="btn btn-sm btn-outline-danger">Reject</button></form><?php endif; ?></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6" class="empty"><i class="bi bi-cash-coin"></i>No payout requests</td></tr><?php endif; ?></tbody></table></div></div>
<?php panel_footer();
