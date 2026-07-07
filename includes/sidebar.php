<?php
$menu = get_menu_for_user();
$currentUrl = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-brand"><i class="fa-solid fa-store"></i> <?= e(get_setting('site_name')) ?></div>
    <ul class="sidebar-menu">
        <?php foreach ($menu as $m): $active = basename($m['url']) === $currentUrl ? 'active' : ''; ?>
            <li><a href="<?= url($m['url']) ?>" class="<?= $active ?>"><i class="fa-solid <?= e($m['icon']) ?>"></i> <?= e($m['label']) ?></a></li>
        <?php endforeach; ?>
        <li><a href="<?= url('public/index.php') ?>"><i class="fa-solid fa-globe"></i> ໄປໜ້າຮ້ານ</a></li>
        <li><a href="<?= url('auth/logout.php') ?>"><i class="fa-solid fa-right-from-bracket"></i> ອອກຈາກລະບົບ</a></li>
    </ul>
</aside>
<div class="sidebar-overlay"></div>
