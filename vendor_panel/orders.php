<?php
require_once __DIR__ . '/../config/config.php';
require_role('vendor');
require_permission('orders.own');

$u = current_user();
$st = $pdo->prepare("SELECT * FROM vendors WHERE user_id=?");
$st->execute([$u['id']]);
$vendor = $st->fetch();

$st = $pdo->prepare("SELECT DISTINCT o.*, u.name FROM orders o JOIN order_items oi ON oi.order_id=o.id JOIN users u ON u.id=o.user_id WHERE oi.vendor_id=? ORDER BY o.created_at DESC");
$st->execute([$vendor['id']]);
$orders = $st->fetchAll();
$pageTitle = 'ອໍເດີຂອງຮ້ານ';
require __DIR__ . '/../includes/dash_header.php';
?>
<h1><i class="fa-solid fa-cart-shopping"></i> ອໍເດີຂອງຮ້ານຂ້ອຍ</h1>
<div class="table-wrap"><table class="table">
    <thead><tr><th>ເລກທີ່</th><th>ລູກຄ້າ</th><th>ຍອດ</th><th>ສະຖານະ</th><th>ວັນທີ</th></tr></thead>
    <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
            <td><?= e($o['order_number']) ?></td>
            <td><?= e($o['name']) ?></td>
            <td><?= money($o['total']) ?></td>
            <td><span class="status-badge status-<?= e($o['status']) ?>"><?= e($o['status']) ?></span></td>
            <td><?= e($o['created_at']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
