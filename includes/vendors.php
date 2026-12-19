<?php
/** Approve a seller application: create the vendor account + store, then email a confirmation with a password-setup link. */
function approve_application(int $appId, int $adminId, float $rate, string $note = ''): array {
    $a = one("SELECT * FROM vendor_applications WHERE id = ? AND status = 'pending'", [$appId]);
    if (!$a) return [false, 'This application is no longer pending.', null];
    if (val('SELECT id FROM users WHERE email = ?', [strtolower($a['email'])])) return [false, 'An account with this email already exists.', null];
    $pdo = db(); $pdo->beginTransaction();
    try {
        $uid = insert('users', ['role' => 'vendor', 'name' => $a['owner_name'], 'email' => strtolower($a['email']), 'phone' => $a['phone'], 'address' => $a['address'], 'city' => $a['city'],
            'password_hash' => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT)]);
        insert('vendors', ['user_id' => $uid, 'application_id' => $a['id'], 'store_name' => $a['store_name'], 'slug' => unique_slug('vendors', $a['store_name']), 'phone' => $a['phone'], 'address' => $a['address'],
            'city' => $a['city'], 'description' => $a['description'], 'commission_rate' => $rate, 'tagline' => 'Welcome to ' . $a['store_name'], 'icon' => 'bi-shop', 'color' => '#2563eb']);
        update('vendor_applications', ['status' => 'approved', 'admin_note' => $note ?: null, 'reviewed_by' => $adminId, 'reviewed_at' => now()], 'id = ?', [$appId]);
        $pdo->commit();
    } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
    [$sent, $link] = send_vendor_confirmation($uid, $note);
    log_activity('application_approved', $a['store_name'], $adminId, 'admin');
    return [true, '', ['user_id' => $uid, 'sent' => $sent, 'link' => $link]];
}
function send_vendor_confirmation(int $uid, string $note = ''): array {
    $u = one('SELECT u.*, v.store_name, v.commission_rate FROM users u JOIN vendors v ON v.user_id = u.id WHERE u.id = ?', [$uid]);
    $tok = create_token($uid, 'setup', 72);
    $link = abs_url('reset-password.php?token=' . $tok);
    $body = '<p>Hi ' . e($u['name']) . ',</p><p>Great news — your request to sell on <b>' . e(site_name()) . '</b> has been <b>approved</b> by the super admin. Your store <b>' . e($u['store_name']) . '</b> is ready.</p>'
        . '<p>Your sign-in email is <b>' . e($u['email']) . '</b>. Click the button below to set your password (the link is valid for 72 hours), then sign in to your vendor panel to add products.</p>'
        . '<p style="font-size:13px;color:#6b7280">Marketplace commission on your sales: <b>' . e(rtrim(rtrim(number_format($u['commission_rate'], 2), '0'), '.')) . '%</b>.' . ($note !== '' ? '<br>Note from admin: ' . e($note) : '') . '</p>';
    $sent = send_mail($u['email'], 'Confirmed: your seller account on ' . site_name(), email_html('Your seller account is confirmed', $body, 'Set my password', $link));
    return [$sent, $link];
}
function reject_application(int $appId, int $adminId, string $reason): bool {
    $a = one("SELECT * FROM vendor_applications WHERE id = ? AND status = 'pending'", [$appId]);
    if (!$a) return false;
    update('vendor_applications', ['status' => 'rejected', 'admin_note' => $reason ?: null, 'reviewed_by' => $adminId, 'reviewed_at' => now()], 'id = ?', [$appId]);
    send_mail($a['email'], 'Update on your seller application (' . $a['ref'] . ')', email_html('Application update', '<p>Hi ' . e($a['owner_name']) . ', thank you for your interest in selling on ' . e(site_name()) . '. After review we are unable to approve your application at this time.</p>' . ($reason !== '' ? '<p><b>Reason:</b> ' . e($reason) . '</p>' : '') . '<p>You are welcome to apply again with updated details.</p>'));
    log_activity('application_rejected', $a['store_name'], $adminId, 'admin');
    return true;
}
