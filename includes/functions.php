<?php
// =====================================================
// Helper Functions
// =====================================================

function e($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

function url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect($path) {
    header('Location: ' . url($path));
    exit;
}

function money($amount) {
    return number_format((float)$amount, 0, '.', ',') . ' ₭';
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="_csrf" value="' . csrf_token() . '">';
}

function csrf_verify() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['_csrf'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(419);
            die('Invalid CSRF token');
        }
    }
}

function flash($key, $value = null) {
    if ($value === null) {
        $v = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $v;
    }
    $_SESSION['_flash'][$key] = $value;
}

function slug($text) {
    $text = trim($text);
    $text = preg_replace('/\s+/', '-', $text);
    return strtolower($text);
}

function generate_order_number() {
    return 'ORD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

function upload_image($file, $prefix = 'img') {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return null;
    $allowed = ['jpg','jpeg','png','gif','webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return null;
    if ($file['size'] > 5 * 1024 * 1024) return null;
    if (!is_dir(UPLOAD_PATH)) mkdir(UPLOAD_PATH, 0755, true);
    $name = $prefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (move_uploaded_file($file['tmp_name'], UPLOAD_PATH . $name)) {
        return UPLOAD_URL . $name;
    }
    return null;
}

function cart_count() {
    global $pdo;
    $sid = session_id();
    $uid = $_SESSION['user_id'] ?? null;
    if ($uid) {
        $st = $pdo->prepare("SELECT COALESCE(SUM(quantity),0) FROM carts WHERE user_id = ?");
        $st->execute([$uid]);
    } else {
        $st = $pdo->prepare("SELECT COALESCE(SUM(quantity),0) FROM carts WHERE session_id = ? AND user_id IS NULL");
        $st->execute([$sid]);
    }
    return (int)$st->fetchColumn();
}

function get_setting($key, $default = '') {
    global $pdo;
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach ($pdo->query("SELECT `key`, value FROM settings") as $r) {
            $cache[$r['key']] = $r['value'];
        }
    }
    return $cache[$key] ?? $default;
}

function get_categories() {
    global $pdo;
    return $pdo->query("SELECT * FROM categories WHERE status=1 ORDER BY name")->fetchAll();
}
