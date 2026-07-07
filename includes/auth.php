<?php
// =====================================================
// Authentication & Permissions
// =====================================================

function current_user() {
    global $pdo;
    static $user = null;
    if ($user !== null) return $user;
    if (empty($_SESSION['user_id'])) return $user = false;
    $st = $pdo->prepare("SELECT u.*, r.name as role_name, r.display_name as role_display FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ? AND u.status = 'active'");
    $st->execute([$_SESSION['user_id']]);
    return $user = $st->fetch() ?: false;
}

function is_logged_in() { return current_user() !== false; }

function has_role($role) {
    $u = current_user();
    return $u && $u['role_name'] === $role;
}

function user_permissions() {
    global $pdo;
    static $perms = null;
    if ($perms !== null) return $perms;
    $u = current_user();
    if (!$u) return $perms = [];
    $st = $pdo->prepare("SELECT p.name FROM permissions p JOIN role_permissions rp ON rp.permission_id = p.id WHERE rp.role_id = ?");
    $st->execute([$u['role_id']]);
    return $perms = $st->fetchAll(PDO::FETCH_COLUMN);
}

function can($permission) {
    return in_array($permission, user_permissions());
}

function require_login() {
    if (!is_logged_in()) {
        flash('error', 'ກະລຸນາເຂົ້າສູ່ລະບົບກ່ອນ');
        redirect('auth/login.php');
    }
}

function require_permission($permission) {
    require_login();
    if (!can($permission)) {
        http_response_code(403);
        die('ທ່ານບໍ່ມີສິດເຂົ້າເຖິງໜ້ານີ້');
    }
}

function require_role($role) {
    require_login();
    if (!has_role($role)) {
        http_response_code(403);
        die('ທ່ານບໍ່ມີສິດເຂົ້າເຖິງໜ້ານີ້');
    }
}

function login_user($user_id) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user_id;
    // Merge session cart to user cart
    global $pdo;
    $sid = session_id();
    $pdo->prepare("UPDATE carts SET user_id = ? WHERE session_id = ? AND user_id IS NULL")->execute([$user_id, $sid]);
}

function logout_user() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

// Menu structure - Admin can configure via role_permissions which menus each role sees
function get_menu_for_user() {
    $u = current_user();
    if (!$u) return [];

    $all_menus = [
        // Admin menus
        ['label' => 'Dashboard', 'icon' => 'fa-gauge-high', 'url' => 'admin/index.php', 'permission' => 'dashboard.view', 'role' => 'admin'],
        ['label' => 'ຈັດການສິນຄ້າ', 'icon' => 'fa-box', 'url' => 'admin/products.php', 'permission' => 'products.manage', 'role' => 'admin'],
        ['label' => 'ໝວດໝູ່', 'icon' => 'fa-tags', 'url' => 'admin/categories.php', 'permission' => 'categories.manage', 'role' => 'admin'],
        ['label' => 'ອໍເດີ', 'icon' => 'fa-cart-shopping', 'url' => 'admin/orders.php', 'permission' => 'orders.manage', 'role' => 'admin'],
        ['label' => 'ຜູ້ໃຊ້', 'icon' => 'fa-users', 'url' => 'admin/users.php', 'permission' => 'users.manage', 'role' => 'admin'],
        ['label' => 'ຜູ້ຂາຍ', 'icon' => 'fa-store', 'url' => 'admin/vendors.php', 'permission' => 'vendors.manage', 'role' => 'admin'],
        ['label' => 'Review', 'icon' => 'fa-star', 'url' => 'admin/reviews.php', 'permission' => 'reviews.manage', 'role' => 'admin'],
        ['label' => 'ລາຍງານ', 'icon' => 'fa-chart-line', 'url' => 'admin/reports.php', 'permission' => 'reports.view', 'role' => 'admin'],
        ['label' => 'ສິດ & ບົດບາດ', 'icon' => 'fa-user-shield', 'url' => 'admin/roles.php', 'permission' => 'roles.manage', 'role' => 'admin'],
        ['label' => 'ຕັ້ງຄ່າ', 'icon' => 'fa-gear', 'url' => 'admin/settings.php', 'permission' => 'settings.manage', 'role' => 'admin'],
        // Vendor menus
        ['label' => 'Dashboard', 'icon' => 'fa-gauge-high', 'url' => 'vendor_panel/index.php', 'permission' => 'dashboard.view', 'role' => 'vendor'],
        ['label' => 'ສິນຄ້າຂອງຂ້ອຍ', 'icon' => 'fa-box', 'url' => 'vendor_panel/products.php', 'permission' => 'products.own', 'role' => 'vendor'],
        ['label' => 'ອໍເດີຂອງຂ້ອຍ', 'icon' => 'fa-cart-shopping', 'url' => 'vendor_panel/orders.php', 'permission' => 'orders.own', 'role' => 'vendor'],
        // Customer menus
        ['label' => 'ບັນຊີຂອງຂ້ອຍ', 'icon' => 'fa-user', 'url' => 'customer/index.php', 'permission' => 'dashboard.view', 'role' => 'customer'],
        ['label' => 'ອໍເດີຂອງຂ້ອຍ', 'icon' => 'fa-cart-shopping', 'url' => 'customer/orders.php', 'permission' => 'orders.own', 'role' => 'customer'],
    ];

    $menu = [];
    foreach ($all_menus as $m) {
        if ($m['role'] === $u['role_name'] && can($m['permission'])) {
            $menu[] = $m;
        }
    }
    return $menu;
}
