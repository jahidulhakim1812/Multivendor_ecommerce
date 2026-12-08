<?php
require_once '../config.php';
require_role('admin');

$vendorId = (int)($_GET['vendor_id'] ?? 0);
$side = $_GET['side'] ?? '';
if ($vendorId < 1 || !in_array($side, ['front', 'back'], true)) {
    http_response_code(404);
    exit('Document not found.');
}

$stmt = $conn->prepare("SELECT nid_front, nid_back FROM users WHERE id = ? AND role = 'vendor'");
$stmt->bind_param('i', $vendorId);
$stmt->execute();
$vendor = $stmt->get_result()->fetch_assoc();
$filename = $vendor ? $vendor['nid_' . $side] : null;
$path = $filename ? vendor_nid_document_path($filename) : null;
if (!$path || !is_file($path) || !is_readable($path)) {
    http_response_code(404);
    exit('Document not found.');
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = $finfo ? finfo_file($finfo, $path) : false;
if ($finfo) {
    finfo_close($finfo);
}
if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'], true)) {
    http_response_code(404);
    exit('Document not found.');
}

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
header('Content-Disposition: ' . ($mime === 'application/pdf' ? 'attachment' : 'inline') . '; filename="vendor-nid-' . $side . '.' . pathinfo($filename, PATHINFO_EXTENSION) . '"');
header('Cache-Control: private, no-store, max-age=0');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'none'; sandbox");
header('X-Robots-Tag: noindex, nofollow');
readfile($path);
