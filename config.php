<?php
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();

define('BASE', getenv('SHOP_BASE') !== false ? getenv('SHOP_BASE') : '/e-commerce');   // folder name inside htdocs

$conn = new mysqli(getenv('DB_HOST') ?: 'localhost', getenv('DB_USER') ?: 'root', getenv('DB_PASS') ?: '', getenv('DB_NAME') ?: 'multivendor_shop');
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
// Schema changes are performed by migrate.php, never during storefront requests.
// Escape output (prevents XSS)
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token() {
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], (string)$_POST['csrf_token']);
}

function db($sql, $types = '', ...$args) {
 global $conn; $s=$conn->prepare($sql); if($types) $s->bind_param($types,...$args); $s->execute(); return $s;
}
function csrf_field() { return '<input type="hidden" name="csrf_token" value="'.e(csrf_token()).'">'; }
function post_guard() { if (!verify_csrf_token()) { http_response_code(403); exit('Invalid session token. Reload the page.'); } }
function approval_mail($id) {
 $u=db("SELECT email FROM users WHERE id=? AND role='vendor' AND status='approved'",'i',$id)->get_result()->fetch_assoc();
 if (!$u) return false;
 $from=getenv('SHOP_MAIL_FROM');
 $ok=$from && filter_var($from,FILTER_VALIDATE_EMAIL) && @mail($u['email'],'Multi Shop vendor approval','Your vendor application is approved. Sign in at '.(getenv('SHOP_URL') ?: BASE).'/vendor/login.php','From: '.$from);
 db('INSERT INTO approval_mail_log(vendor_id,sent) VALUES (?,?)','ii',$id,(int)$ok); return $ok;
}
function taka($amount) {
    return '৳' . number_format((float)$amount, 2);
}

function is_logged_in() {
    return isset($_SESSION['user']);
}

// Allow only one role onto a page
function require_role($role) {
    if (!is_logged_in() || $_SESSION['user']['role'] !== $role || !db('SELECT id FROM users WHERE id=? AND role=? AND status=\'approved\'','is',(int)($_SESSION['user']['id']??0),$role)->get_result()->num_rows) {
        header('Location: ' . BASE . ($role === 'customer' ? '/login.php' : '/'.$role.'/login.php'));
        exit;
    }

    // Pending vendors cannot keep using protected vendor pages after approval changes.
    if ($role === 'vendor') {
        global $conn;
        $id = (int)$_SESSION['user']['id'];
        $stmt = $conn->prepare("SELECT status FROM users WHERE id = ? AND role = 'vendor'");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $vendor = $stmt->get_result()->fetch_assoc();
        if (!$vendor || $vendor['status'] !== 'approved') {
            unset($_SESSION['user']);
            header('Location: ' . BASE . '/login.php?approval=pending');
            exit;
        }
    }
}

// Handle image upload, returns file name or null
function upload_image($field) {
    if (empty($_FILES[$field]['name'])) return null;
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) return null;
    $newName = uniqid('p_') . '.' . $ext;
    move_uploaded_file($_FILES[$field]['tmp_name'], __DIR__ . '/uploads/' . $newName);
    return $newName;
}

function upload_managed_image($field, $prefix) {
    if (!isset($_FILES[$field])) {
        return null;
    }
    return upload_managed_image_file($_FILES[$field], $prefix);
}

function upload_managed_image_file($file, $prefix) {
    if (!isset($file['name'], $file['error']) || $file['name'] === '' || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The image upload failed. Please try again.');
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Images must be 5 MB or smaller.');
    }

    $tmpName = $file['tmp_name'];
    if (!is_uploaded_file($tmpName)) {
        throw new RuntimeException('The uploaded image could not be verified.');
    }

    $imageInfo = @getimagesize($tmpName);
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? finfo_file($finfo, $tmpName) : false;
    if ($finfo) {
        finfo_close($finfo);
    }
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp'
    ];
    if (!$imageInfo || !$mime || !isset($extensions[$mime])) {
        throw new RuntimeException('Choose a valid JPG, PNG, GIF or WebP image.');
    }

    $uploadDirectory = __DIR__ . '/uploads';
    if (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) {
        throw new RuntimeException('The image upload directory is unavailable.');
    }
    $newName = $prefix . bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($tmpName, $uploadDirectory . '/' . $newName)) {
        throw new RuntimeException('The image could not be saved. Please try again.');
    }
    return $newName;
}

function private_vendor_document_directory() {
    $documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $configuredDirectory = getenv('SHOP_PRIVATE_UPLOAD_DIR');
    if ($configuredDirectory !== false && $configuredDirectory !== '') {
        $directory = $configuredDirectory;
    } else {
        $baseDirectory = $documentRoot ? dirname($documentRoot) : sys_get_temp_dir();
        $directory = $baseDirectory . DIRECTORY_SEPARATOR . 'multi-shop-private' . DIRECTORY_SEPARATOR . 'vendor-nid';
    }

    if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('The private document directory is unavailable.');
    }
    $directory = realpath($directory);
    if (!$directory) {
        throw new RuntimeException('The private document directory is unavailable.');
    }

    if ($documentRoot) {
        $documentRoot = rtrim($documentRoot, DIRECTORY_SEPARATOR);
        $directoryPrefix = strtolower($documentRoot . DIRECTORY_SEPARATOR);
        if (strtolower($directory) === strtolower($documentRoot) || strpos(strtolower($directory), $directoryPrefix) === 0) {
            throw new RuntimeException('Vendor identity documents must be stored outside the public web directory.');
        }
    }

    return $directory;
}

function upload_vendor_nid_document($field) {
    $file = $_FILES[$field] ?? null;
    if (!$file || !isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        throw new RuntimeException('Upload both the front and back of your NID.');
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('An NID upload failed. Please try again.');
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Each NID file must be 5 MB or smaller.');
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('The NID upload could not be verified.');
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : false;
    if ($finfo) {
        finfo_close($finfo);
    }
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'application/pdf' => 'pdf'
    ];
    if (!$mime || !isset($extensions[$mime])) {
        throw new RuntimeException('NID files must be JPG, PNG, WebP, or PDF.');
    }
    if ($mime === 'application/pdf') {
        if (file_get_contents($file['tmp_name'], false, null, 0, 5) !== '%PDF-') {
            throw new RuntimeException('Choose a valid PDF for the NID document.');
        }
    } else {
        $imageInfo = @getimagesize($file['tmp_name']);
        if (!$imageInfo || $imageInfo['mime'] !== $mime) {
            throw new RuntimeException('Choose a valid image for the NID document.');
        }
    }

    $filename = 'vendor_nid_' . bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    $destination = private_vendor_document_directory() . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('The NID document could not be saved.');
    }
    return $filename;
}

function vendor_nid_document_path($filename) {
    if (!preg_match('/^vendor_nid_[a-f0-9]{32}\.(jpg|png|webp|pdf)$/', (string)$filename)) {
        return null;
    }
    return private_vendor_document_directory() . DIRECTORY_SEPARATOR . $filename;
}

function remove_vendor_nid_document($filename) {
    $path = vendor_nid_document_path($filename);
    if ($path && is_file($path) && !unlink($path)) {
        error_log('Unable to remove vendor NID upload: ' . $path);
    }
}
