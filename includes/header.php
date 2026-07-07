<?php if (!defined('BASE_URL')) require_once __DIR__ . '/../config/config.php'; ?>
<!DOCTYPE html>
<html lang="lo">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? get_setting('site_name', 'Lao Shop')) ?></title>
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script>window.APP_URL = "<?= BASE_URL ?>";</script>
</head>
<body>
<nav class="navbar">
    <div class="navbar-inner">
        <a href="<?= url('public/index.php') ?>" class="navbar-brand">
            <i class="fa-solid fa-store"></i> <?= e(get_setting('site_name', 'Lao Shop')) ?>
        </a>
        <form class="navbar-search" action="<?= url('public/index.php') ?>" method="get">
            <input type="text" name="q" placeholder="ຄົ້ນຫາສິນຄ້າ..." value="<?= e($_GET['q'] ?? '') ?>">
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
        <div class="navbar-actions">
            <a href="<?= url('public/cart.php') ?>">
                <i class="fa-solid fa-cart-shopping"></i>
                <span class="label-txt">ຕູ້ສິນຄ້າ</span>
                <?php $cc = cart_count(); if ($cc > 0): ?><span class="cart-badge"><?= $cc ?></span><?php endif; ?>
            </a>
            <a href="<?= url('public/track.php') ?>"><i class="fa-solid fa-truck"></i><span class="label-txt">ຕິດຕາມ</span></a>
            <?php if (is_logged_in()): $u = current_user(); ?>
                <?php if ($u['role_name'] === 'admin'): ?>
                    <a href="<?= url('admin/index.php') ?>"><i class="fa-solid fa-gauge-high"></i><span class="label-txt">Admin</span></a>
                <?php elseif ($u['role_name'] === 'vendor'): ?>
                    <a href="<?= url('vendor_panel/index.php') ?>"><i class="fa-solid fa-store"></i><span class="label-txt">ຮ້ານຂ້ອຍ</span></a>
                <?php else: ?>
                    <a href="<?= url('customer/index.php') ?>"><i class="fa-solid fa-user"></i><span class="label-txt"><?= e($u['name']) ?></span></a>
                <?php endif; ?>
                <a href="<?= url('auth/logout.php') ?>"><i class="fa-solid fa-right-from-bracket"></i><span class="label-txt">ອອກ</span></a>
            <?php else: ?>
                <a href="<?= url('auth/login.php') ?>"><i class="fa-solid fa-right-to-bracket"></i><span class="label-txt">ເຂົ້າ</span></a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<?php if ($msg = flash('success')): ?><div class="container"><div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> <?= e($msg) ?></div></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="container"><div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?= e($msg) ?></div></div><?php endif; ?>
