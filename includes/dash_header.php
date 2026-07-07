<?php if (!defined('BASE_URL')) require_once __DIR__ . '/../config/config.php'; ?>
<!DOCTYPE html>
<html lang="lo">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'Dashboard') ?> - <?= e(get_setting('site_name')) ?></title>
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script>window.APP_URL = "<?= BASE_URL ?>";</script>
</head>
<body>
<nav class="navbar">
    <div class="navbar-inner">
        <button class="mobile-toggle"><i class="fa-solid fa-bars"></i></button>
        <a href="<?= url('public/index.php') ?>" class="navbar-brand"><i class="fa-solid fa-store"></i> <?= e(get_setting('site_name')) ?></a>
        <div style="flex:1"></div>
        <div class="navbar-actions">
            <?php $u = current_user(); ?>
            <span><i class="fa-solid fa-user-circle"></i> <?= e($u['name']) ?> <small style="color:var(--gray)">(<?= e($u['role_display']) ?>)</small></span>
        </div>
    </div>
</nav>
<div class="dashboard">
<?php require __DIR__ . '/sidebar.php'; ?>
<main class="main-content">
<?php if ($msg = flash('success')): ?><div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> <?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?= e($msg) ?></div><?php endif; ?>
