<?php
// Serves a private seller document (NID / licence) to the logged-in super admin only.
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('admin');
$f = basename((string)($_GET['f'] ?? ''));
if (!preg_match('/^doc_[a-f0-9]{28}\.(jpg|png|webp|pdf)$/', $f) || !val('SELECT id FROM vendor_applications WHERE nid_front = ? OR nid_back = ? OR trade_license = ?', [$f, $f, $f])) { http_response_code(404); exit('Not found'); }
$path = ROOT . '/storage/private/' . $f;
if (!is_file($path)) { http_response_code(404); exit('File missing'); }
$types = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'pdf' => 'application/pdf'];
header('Content-Type: ' . $types[pathinfo($f, PATHINFO_EXTENSION)]); header('X-Content-Type-Options: nosniff'); header('Cache-Control: private, no-store');
header('Content-Disposition: inline; filename="' . $f . '"'); readfile($path);
