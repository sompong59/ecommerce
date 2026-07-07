<?php
// =====================================================
// App Configuration
// =====================================================
if (session_status() === PHP_SESSION_NONE) {
    // Secure session settings
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}

// Auto-detect base URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));

// Normalize base path (strip /admin, /vendor_panel, /customer, /auth, /public, /api)
$basePath = preg_replace('#/(admin|vendor_panel|customer|auth|public|api).*$#', '', $scriptDir);
if ($basePath === '' || $basePath === '/') $basePath = '';

define('BASE_URL', $protocol . '://' . $host . $basePath);
define('APP_NAME', 'Lao Shop');
define('APP_VERSION', '1.0.0');
define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', BASE_URL . '/assets/uploads/');

// Timezone
date_default_timezone_set('Asia/Vientiane');

// Social login (fill in your OAuth credentials)
define('GOOGLE_CLIENT_ID', '');
define('GOOGLE_CLIENT_SECRET', '');
define('FACEBOOK_APP_ID', '');
define('FACEBOOK_APP_SECRET', '');

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
