<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$u = require_role('vendor'); $v = current_vendor(); $vid = (int)$v['id'];
$bal = vendor_balance($vid); $min = (float)setting('min_payout', 500);
if (is_post()) {
    $amountValue = $_POST['amount'] ?? '';
    $amt = is_scalar($amountValue) ? round((float)$amountValue, 2) : 0.0;
    $methodValue = $_POST['method'] ?? '';
    $method = in_array($methodValue, ['bkash', 'nagad', 'rocket', 'bank'], true) ? $methodValue : '';
    $accountValue = $_POST['account'] ?? '';
    $acc = is_string($accountValue) ? trim($accountValue) : '';
    $noteValue = $_POST['note'] ?? '';
    $note = is_string($noteValue) ? trim($noteValue) : '';
    $error = '';
    if ($amt < $min) $error = 'The minimum payout is ' . money($min) . '.';
    elseif (!$method || $acc === '') $error = 'Choose a payment method and enter the account number.';
    else {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            if (!one('SELECT id FROM vendors WHERE id = ? FOR UPDATE', [$vid])) throw new RuntimeException('Your store account is unavailable.');
            $bal = vendor_balance($vid);
            if ($amt > $bal['available'] + 0.001) {
                $error = 'You can request up to ' . money($bal['available']) . ' right now.';
                $pdo->rollBack();
            } else {
                insert('payouts', ['vendor_id' => $vid, 'amount' => $amt, 'method' => $method, 'account' => mb_substr($acc, 0, 120), 'vendor_note' => mb_substr($note, 0, 250) ?: null]);
                $pdo->commit();
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }
    if ($error !== '') flash('error', $error);
    else {
        foreach (all("SELECT email FROM users WHERE role = 'admin' AND status = 'active'") as $ad) send_mail($ad['email'], 'Payout request: ' . $v['store_name'], email_html('New payout request', '<p><b>' . e($v['store_name']) . '</b> requested <b>' . e(money($amt)) . '</b> via ' . e($method) . ' (' . e($acc) . ').</p>', 'Review request', abs_url('admin/payouts.php')));
        flash('success', 'Payout requested. You will get an email once the admin sends the money.');
    }
    redirect('vendor/payouts.php');
}
$rows = all('SELECT * FROM payouts WHERE vendor_id = ? ORDER BY id DESC LIMIT 100', [$vid]);
panel_header('vendor', 'Payouts', 'payouts');
?>
<div class="row g-3 mb-3"><?= stat_card('Earned (verified & delivered)', money($bal['earned']), 'bi-cash-stack', 'purple', 'after commission') ?><?= stat_card('Paid out', money($bal['paid']), 'bi-check2-circle', 'green') ?><?= stat_card('Requested', money($bal['requested']), 'bi-hourglass-split', 'orange') ?><?= stat_card('Available now', money($bal['available']), 'bi-wallet2', 'blue', 'minimum ' . money($min)) ?></div>
<div class="small text-muted mb-2">Available balance includes delivered orders whose payment the admin has verified, less paid and requested payouts.</div>
<?php if ($bal['awaiting_payment'] > 0): ?><div class="alert alert-info py-2"><i class="bi bi-info-circle me-1"></i><?= e(money($bal['awaiting_payment'])) ?> of earnings from delivered items is waiting for the admin to confirm payment. It is not yet available to withdraw.</div><?php endif; ?>
<div class="row g-3"><div class="col-lg-4"><div class="card-box"><h5>Request a payout</h5><form method="post"><?= csrf_field() ?>
 <label class="form-label">Amount</label><input type="number" step="0.01" min="<?= e($min) ?>" max="<?= e($bal['available']) ?>" class="form-control mb-3" name="amount" value="<?= e(floor($bal['available'])) ?>" required>
 <label class="form-label">Send to</label><select class="form-select mb-3" name="method"><?php foreach (['bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket', 'bank' => 'Bank account'] as $k => $l): ?><option value="<?= $k ?>" <?= $v['payout_method'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select>
 <label class="form-label">Account number</label><input class="form-control mb-3" name="account" value="<?= e($v['payout_account']) ?>" required><label class="form-label">Note (optional)</label><input class="form-control mb-3" name="note" maxlength="250">
 <button class="btn btn-primary w-100" <?= $bal['available'] < $min ? 'disabled' : '' ?>>Request payout</button><?php if ($bal['available'] < $min): ?><div class="small text-muted mt-2">You can request once your available balance reaches <?= e(money($min)) ?>.</div><?php endif; ?></form></div></div>
<div class="col-lg-8"><div class="card-box p-0"><div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>Requested</th><th>Amount</th><th>To</th><th>Status</th><th>Details</th></tr></thead><tbody><?php foreach ($rows as $p): ?><tr><td><?= dt($p['requested_at'], 'd M Y') ?></td><td class="fw-semibold"><?= e(money($p['amount'])) ?></td><td><?= e(strtoupper($p['method'])) ?> <?= e($p['account']) ?></td><td><?= badge($p['status']) ?></td><td class="small text-muted"><?= $p['transaction_ref'] ? 'Ref ' . e($p['transaction_ref']) . '<br>' : '' ?><?= e($p['admin_note']) ?><?= $p['processed_at'] ? '<br>' . dt($p['processed_at'], 'd M Y') : '' ?></td></tr><?php endforeach; ?><?php if (!$rows): ?><tr><td colspan="5" class="empty"><i class="bi bi-cash-coin"></i>No payouts yet</td></tr><?php endif; ?></tbody></table></div></div></div></div>
<?php panel_footer();
