<?php
require_once __DIR__ . '/../config/config.php';
require_role('vendor');
require_permission('dashboard.view');

$u = current_user();
$st = $pdo->prepare("SELECT * FROM vendors WHERE user_id=?");
$st->execute([$u['id']]);
$vendor = $st->fetch();

$stats = [];
if ($vendor) {
    $stats['products'] = $pdo->prepare("SELECT COUNT(*) FROM products WHERE vendor_id=?");
    $stats['products']->execute([$vendor['id']]);
    $stats['products'] = $stats['products']->fetchColumn();

    $st2 = $pdo->prepare("SELECT COUNT(DISTINCT o.id) as c, COALESCE(SUM(oi.subtotal),0) as t FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE oi.vendor_id=?");
    $st2->execute([$vendor['id']]);
    $r = $st2->fetch();
    $stats['orders'] = $r['c'];
    $stats['revenue'] = $r['t'];
}
$pageTitle = 'ຮ້ານຂອງຂ້ອຍ';
require __DIR__ . '/../includes/dash_header.php';
?>
<h1><i class="fa-solid fa-store"></i> <?= e($vendor['shop_name'] ?? 'ຮ້ານຂອງຂ້ອຍ') ?></h1>
<?php if ($vendor && !$vendor['approved']): ?>
    <div class="alert alert-warning"><i class="fa-solid fa-clock"></i> ຮ້ານຍັງລໍຖ້າອະນຸມັດຈາກ Admin</div>
<?php endif; ?>
<div class="grid grid-3">
    <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-box"></i></div><div><div class="stat-value"><?= $stats['products'] ?? 0 ?></div><div class="stat-label">ສິນຄ້າຂອງຂ້ອຍ</div></div></div>
    <div class="stat-card"><div class="stat-icon bg-info"><i class="fa-solid fa-cart-shopping"></i></div><div><div class="stat-value"><?= $stats['orders'] ?? 0 ?></div><div class="stat-label">ອໍເດີ</div></div></div>
    <div class="stat-card"><div class="stat-icon bg-success"><i class="fa-solid fa-sack-dollar"></i></div><div><div class="stat-value"><?= money($stats['revenue'] ?? 0) ?></div><div class="stat-label">ຍອດຂາຍ</div></div></div>
</div>
<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
