<?php
function login_session(string $role, int $userId): void {
    $keep = $_SESSION['uid'] ?? [];
    $cart = $_SESSION['cart'] ?? null;
    session_regenerate_id(true);
    unset($_SESSION['password_reset_user'], $_SESSION['password_reset_role'], $_SESSION['password_reset_next']);
    $keep[$role] = $userId; $_SESSION['uid'] = $keep;
}
function current_user(string $role): ?array {
    static $cache = [];
    $id = (int)($_SESSION['uid'][$role] ?? 0);
    if (!$id) return null;
    if (!array_key_exists($role, $cache) || ($cache[$role]['id'] ?? 0) !== $id) {
        $cache[$role] = one("SELECT * FROM users WHERE id = ? AND role = ? AND status = 'active'", [$id, $role]);
    }
    if (!$cache[$role]) { unset($_SESSION['uid'][$role]); return null; }
    return $cache[$role];
}
function current_vendor(): ?array {
    static $v = false;
    $u = current_user('vendor');
    if (!$u) return null;
    if ($v === false || ($v['user_id'] ?? 0) !== (int)$u['id']) {
        $v = one("SELECT v.*, u.email, u.name AS owner_name FROM vendors v JOIN users u ON u.id = v.user_id WHERE v.user_id = ?", [$u['id']]);
    }
    return $v ?: null;
}
function require_role(string $role): array {
    $u = current_user($role);
    if (!$u) redirect($role === 'customer' ? 'login.php?next=' . urlencode($_SERVER['REQUEST_URI'] ?? '') : $role . '/login.php');
    if ($role === 'vendor') {
        $v = current_vendor();
        if (!$v || $v['status'] !== 'active') { unset($_SESSION['uid']['vendor']); flash('error', 'Your vendor account is suspended. Please contact the marketplace admin.'); redirect('vendor/login.php'); }
    }
    return $u;
}
function logout_role(string $role): void { unset($_SESSION['uid'][$role]); session_regenerate_id(true); }

function throttle_blocked(string $ident): bool {
    return (int)val('SELECT COUNT(*) FROM login_attempts WHERE created_at > (NOW() - INTERVAL 15 MINUTE) AND (ident = ? OR ip = ?)', [strtolower($ident), ip()]) >= 8;
}
function attempt_login(string $role, string $email, string $pass): array {
    $email = strtolower(trim($email));
    if (throttle_blocked($email)) return [false, 'Too many failed attempts. Please wait 15 minutes and try again.'];
    $u = one('SELECT * FROM users WHERE email = ? AND role = ?', [$email, $role]);
    if (!$u || !password_verify($pass, $u['password_hash'])) {
        insert('login_attempts', ['ip' => ip(), 'ident' => $email]);
        if ($role === 'vendor') {
            $app = one("SELECT status, ref FROM vendor_applications WHERE email = ? ORDER BY id DESC LIMIT 1", [$email]);
            if ($app && $app['status'] === 'pending') return [false, 'Your seller application (' . e($app['ref']) . ') is still waiting for admin approval. You will get a confirmation email once it is approved.'];
            if ($app && $app['status'] === 'rejected') return [false, 'Your seller application was not approved. Check your email or contact support.'];
        }
        return [false, 'Incorrect email or password.'];
    }
    if ($u['status'] !== 'active') return [false, 'This account has been suspended. Please contact support.'];
    if ($role === 'vendor') {
        $v = one('SELECT status FROM vendors WHERE user_id = ?', [$u['id']]);
        if (!$v || $v['status'] !== 'active') return [false, 'Your store is suspended. Please contact the marketplace admin.'];
    }
    q('DELETE FROM login_attempts WHERE ident = ?', [$email]);
    if (!empty($u['password_reset_required'])) {
        unset($_SESSION['uid']);
        session_regenerate_id(true);
        $_SESSION['password_reset_user'] = (int)$u['id'];
        $_SESSION['password_reset_role'] = $role;
        return [true, ''];
    }
    if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) update('users', ['password_hash' => password_hash($pass, PASSWORD_DEFAULT)], 'id = ?', [$u['id']]);
    update('users', ['last_login' => now()], 'id = ?', [$u['id']]);
    login_session($role, (int)$u['id']);
    log_activity('login', ucfirst($role) . ' signed in', (int)$u['id'], $role);
    return [true, ''];
}
function attempt_login_any_role(string $email, string $pass): array {
    $email = strtolower(trim($email));
    $user = one('SELECT role FROM users WHERE email = ?', [$email]);
    $role = $user['role'] ?? 'customer';
    [$ok, $message] = attempt_login($role, $email, $pass);
    return [$ok, $message, $role];
}
function create_token(int $userId, string $purpose = 'reset', int $hours = 2): string {
    q("UPDATE password_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL", [$userId]);
    $raw = bin2hex(random_bytes(24));
    insert('password_tokens', ['user_id' => $userId, 'token_hash' => hash('sha256', $raw), 'purpose' => $purpose, 'expires_at' => date('Y-m-d H:i:s', time() + $hours * 3600)]);
    return $raw;
}
function find_token(string $raw): ?array {
    if (!preg_match('/^[a-f0-9]{48}$/', $raw)) return null;
    return one("SELECT t.*, u.email, u.name, u.role FROM password_tokens t JOIN users u ON u.id = t.user_id WHERE t.token_hash = ? AND t.used_at IS NULL AND t.expires_at > NOW()", [hash('sha256', $raw)]);
}
function strong_password(string $p): ?string {
    if (strlen($p) < 8) return 'Password must be at least 8 characters.';
    if (!preg_match('/[A-Za-z]/', $p) || !preg_match('/[0-9]/', $p)) return 'Password must contain letters and numbers.';
    return null;
}
