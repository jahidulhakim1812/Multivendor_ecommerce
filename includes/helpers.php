<?php
/* ---------- basics ---------- */
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url(string $p = ''): string { return BASE . '/' . ltrim($p, '/'); }
function asset(string $p): string { return url('assets/' . ltrim($p, '/')); }
function upload_url(?string $f): string { return $f ? url('uploads/' . $f) : ''; }
function redirect(string $to): void {
    if (!preg_match('#^(https?:)?//#', $to)) $to = url($to);
    header('Location: ' . $to); exit;
}
function is_post(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function ip(): string { return substr($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0', 0, 45); }
function now(): string { return date('Y-m-d H:i:s'); }
function abs_url(string $p = ''): string {
    $site = function_exists('setting') ? setting('site_url') : '';
    if ($site) return rtrim($site, '/') . '/' . ltrim($p, '/');
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    return ($https ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost') . url($p);
}

/* ---------- CSRF + flash ---------- */
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function flash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }
function render_flash(): string {
    $out = '';
    foreach ($_SESSION['flash'] ?? [] as [$t, $m]) {
        $cls = ['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'][$t] ?? 'info';
        $out .= '<div class="alert alert-' . $cls . ' alert-dismissible fade show" role="alert">' . $m . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    unset($_SESSION['flash']);
    return $out;
}
function old(string $k, $default = '') { return $_POST[$k] ?? $default; }
function input(string $k, $default = ''): string { return trim((string)($_POST[$k] ?? $_GET[$k] ?? $default)); }

/* ---------- settings ---------- */
function settings_all(bool $refresh = false): array {
    static $cache = null;
    if ($cache === null || $refresh) {
        $cache = [];
        try { foreach (all('SELECT k, v FROM settings') as $r) $cache[$r['k']] = $r['v']; } catch (Throwable $e) {}
    }
    return $cache;
}
function setting(string $k, $default = '') { $s = settings_all(); return array_key_exists($k, $s) && $s[$k] !== null && $s[$k] !== '' ? $s[$k] : $default; }
function set_setting(string $k, $v): void {
    q('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)', [$k, (string)$v]);
    settings_all(true);
}
function site_name(): string { return setting('site_name', APP_NAME_DEFAULT); }

/* ---------- formatting ---------- */
function money($n, bool $plain = false): string {
    $n = (float)$n;
    $sym = setting('currency_symbol', '৳');
    $s = number_format(abs($n), 0 === fmod(abs($n), 1.0) ? 0 : 2);
    return ($n < 0 ? '-' : '') . ($plain ? '' : $sym) . $s;
}
function money2($n): string { $n = (float)$n; return ($n < 0 ? '-' : '') . setting('currency_symbol', '৳') . number_format(abs($n), 2); }
function num($n): string { return number_format((float)$n); }
function dt($d, string $f = 'd M Y, h:i A'): string { return $d ? date($f, strtotime($d)) : '—'; }
function d($d): string { return $d ? date('d M Y', strtotime($d)) : '—'; }
function short_k($n): string {
    $n = (float)$n;
    if ($n >= 1000000) return round($n / 1000000, 1) . 'M';
    if ($n >= 1000) return round($n / 1000, 1) . 'K';
    return (string)(int)$n;
}
function slugify(string $t): string {
    $t = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $t), '-'));
    return $t !== '' ? $t : 'item';
}
function unique_slug(string $table, string $text, ?int $ignoreId = null): string {
    $base = slugify($text); $slug = $base; $i = 1;
    while (val("SELECT id FROM `$table` WHERE slug = ?" . ($ignoreId ? ' AND id <> ' . (int)$ignoreId : ''), [$slug])) { $slug = $base . '-' . (++$i); }
    return $slug;
}
function text_excerpt(?string $s, int $n = 120): string {
    $s = trim(strip_tags((string)$s));
    return mb_strlen($s) > $n ? mb_substr($s, 0, $n - 1) . '…' : $s;
}
function valid_email(string $e): bool { return (bool)filter_var($e, FILTER_VALIDATE_EMAIL); }
function valid_phone(string $p): bool { return (bool)preg_match('/^[0-9+\-\s()]{7,20}$/', $p); }
function hex_ok(string $c, string $default = '#2563eb'): string { return preg_match('/^#[0-9a-fA-F]{6}$/', $c) ? $c : $default; }
function icon_ok(string $c, string $default = 'bi-tag'): string { return preg_match('/^bi-[a-z0-9\-]{1,40}$/', $c) ? $c : $default; }

function badge(string $status): string {
    $map = [
        'pending' => 'warning', 'requested' => 'warning', 'confirmed' => 'info', 'processing' => 'info', 'shipped' => 'primary',
        'delivered' => 'success', 'completed' => 'success', 'active' => 'success', 'approved' => 'success', 'paid' => 'success', 'sent' => 'success',
        'cancelled' => 'danger', 'rejected' => 'danger', 'failed' => 'danger', 'returned' => 'danger', 'suspended' => 'danger', 'hidden' => 'secondary',
        'unpaid' => 'secondary', 'draft' => 'secondary', 'refunded' => 'dark',
    ];
    return '<span class="badge text-bg-' . ($map[$status] ?? 'secondary') . ' badge-status">' . e(ucfirst($status)) . '</span>';
}

/* ---------- query-string + pagination ---------- */
function qs(array $override = [], array $drop = []): string {
    $q = array_merge($_GET, $override);
    foreach ($drop as $d) unset($q[$d]);
    foreach ($q as $k => $v) if ($v === '' || $v === null) unset($q[$k]);
    return $q ? '?' . http_build_query($q) : '?';
}
function page_no(): int { return max(1, (int)($_GET['page'] ?? 1)); }
function pager(int $total, int $per, string $class = ''): string {
    $pages = (int)ceil($total / max(1, $per)); $cur = page_no();
    if ($pages <= 1) return '';
    $h = '<nav class="mt-4 ' . $class . '"><ul class="pagination justify-content-center flex-wrap">';
    $link = function ($p, $label, $active = false, $disabled = false) {
        return '<li class="page-item' . ($active ? ' active' : '') . ($disabled ? ' disabled' : '') . '"><a class="page-link" href="' . e(qs(['page' => $p])) . '">' . $label . '</a></li>';
    };
    $h .= $link($cur - 1, '&laquo;', false, $cur <= 1);
    for ($i = 1; $i <= $pages; $i++) {
        if ($i == 1 || $i == $pages || abs($i - $cur) <= 2) $h .= $link($i, $i, $i == $cur);
        elseif (abs($i - $cur) == 3) $h .= '<li class="page-item disabled"><span class="page-link">…</span></li>';
    }
    $h .= $link($cur + 1, '&raquo;', false, $cur >= $pages);
    return $h . '</ul></nav>';
}

/* ---------- uploads ---------- */
function save_upload(array $file, int $maxMB = 4): ?string {
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Image upload failed (error ' . $file['error'] . ').');
    if ($file['size'] > $maxMB * 1048576) throw new RuntimeException("Images must be {$maxMB} MB or smaller.");
    if (!is_uploaded_file($file['tmp_name'])) throw new RuntimeException('Upload could not be verified.');
    $info = @getimagesize($file['tmp_name']);
    $mime = $info['mime'] ?? '';
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$mime] ?? null;
    if (!$ext) throw new RuntimeException('Please choose a JPG, PNG, WebP or GIF image.');
    $dir = ROOT . '/uploads';
    if (!is_dir($dir) || !is_writable($dir)) throw new RuntimeException('The uploads folder is not writable.');
    $name = bin2hex(random_bytes(12)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) throw new RuntimeException('Could not save the image.');
    return $name;
}
function save_uploads_multi(string $field, int $max = 6): array {
    $out = [];
    if (empty($_FILES[$field]['name']) || !is_array($_FILES[$field]['name'])) return $out;
    foreach ($_FILES[$field]['name'] as $i => $n) {
        if (count($out) >= $max) break;
        if ($n === '') continue;
        $f = ['name' => $n, 'type' => $_FILES[$field]['type'][$i], 'tmp_name' => $_FILES[$field]['tmp_name'][$i], 'error' => $_FILES[$field]['error'][$i], 'size' => $_FILES[$field]['size'][$i]];
        $s = save_upload($f); if ($s) $out[] = $s;
    }
    return $out;
}
function delete_upload(?string $f): void {
    if ($f && preg_match('/^[a-f0-9]{24}\.(jpg|png|webp|gif)$/', $f)) @unlink(ROOT . '/uploads/' . $f);
}
/** Identity documents are stored outside public reach in storage/private and served only to the super admin. */
function save_private_doc(array $file): ?string {
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Document upload failed.');
    if ($file['size'] > 5 * 1048576) throw new RuntimeException('Each document must be 5 MB or smaller.');
    $fi = finfo_open(FILEINFO_MIME_TYPE); $mime = finfo_file($fi, $file['tmp_name']); finfo_close($fi);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'application/pdf' => 'pdf'][$mime] ?? null;
    if (!$ext) throw new RuntimeException('Documents must be JPG, PNG, WebP or PDF.');
    $dir = ROOT . '/storage/private';
    if (!is_dir($dir)) @mkdir($dir, 0750, true);
    $name = 'doc_' . bin2hex(random_bytes(14)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) throw new RuntimeException('Could not save the document.');
    return $name;
}

/* ---------- misc ---------- */
function log_activity(string $action, string $details = '', ?int $uid = null, ?string $role = null): void {
    try { insert('activity_log', ['user_id' => $uid, 'role' => $role, 'action' => $action, 'details' => mb_substr($details, 0, 500), 'ip' => ip()]); } catch (Throwable $e) {}
}
function json_out(array $data, int $code = 200): void {
    http_response_code($code); header('Content-Type: application/json'); echo json_encode($data); exit;
}
function csv_download(string $filename, array $header, array $rows): void {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF");
    fputcsv($o, $header); foreach ($rows as $r) fputcsv($o, $r); fclose($o); exit;
}
function date_range(): array {
    $from = $_GET['from'] ?? date('Y-m-01'); $to = $_GET['to'] ?? date('Y-m-d');
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) $from = date('Y-m-01');
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) $to = date('Y-m-d');
    if ($from > $to) [$from, $to] = [$to, $from];
    return [$from, $to];
}

/** Keep a small safe subset of HTML (vendor-written descriptions): no attributes, no scripts. */
function clean_html(string $s): string {
    $s = strip_tags($s, '<p><br><ul><ol><li><b><strong><i><em><h4><h5><h6>');
    $s = preg_replace('/<(\/?)(p|br|ul|ol|li|b|strong|i|em|h4|h5|h6)\b[^>]*>/i', '<$1$2>', $s);
    return trim($s);
}
/** Plain text typed in a textarea -> safe paragraphs */
function text_to_html(string $s): string {
    $s = trim($s); if ($s === '') return '';
    if (preg_match('/<\s*(p|ul|ol|li|br|h[4-6])\b/i', $s)) return clean_html($s);
    $out = ''; foreach (preg_split('/\R{2,}/', $s) as $para) $out .= '<p>' . nl2br(e(trim($para))) . '</p>';
    return $out;
}
function html_to_text(?string $h): string { return trim(html_entity_decode(strip_tags(preg_replace('/<(br\s*\/?|\/p|\/li|\/h\d)>/i', "\n", (string)$h)), ENT_QUOTES, 'UTF-8')); }
