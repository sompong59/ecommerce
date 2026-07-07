<?php
require_once __DIR__ . '/../config/config.php';
require_login();
$u = current_user();
$st = $pdo->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$st->execute([$u['id']]);
$orders = $st->fetchAll();
$pageTitle = 'ອໍເດີຂອງຂ້ອຍ';
require __DIR__ . '/../includes/dash_header.php';
?>
<h1><i class="fa-solid fa-cart-shopping"></i> ອໍເດີຂອງຂ້ອຍ</h1>
<?php if (empty($orders)): ?>
    <div class="card"><div class="card-body" style="text-align:center;padding:40px">ຍັງບໍ່ມີອໍເດີ <br><a href="<?= url('public/index.php') ?>" class="btn">ໄປຊື້ສິນຄ້າ</a></div></div>
<?php else: ?>
<div class="table-wrap"><table class="table">
    <thead><tr><th>ເລກທີ່</th><th>ຍອດ</th><th>ຈ່າຍ</th><th>ສະຖານະ</th><th>ວັນທີ</th><th></th></tr></thead>
    <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
            <td><?= e($o['order_number']) ?></td>
            <td><?= money($o['total']) ?></td>
            <td><span class="status-badge"><?= e($o['payment_status']) ?></span></td>
            <td><span class="status-badge status-<?= e($o['status']) ?>"><?= e($o['status']) ?></span></td>
            <td><?= e($o['created_at']) ?></td>
            <td><a href="<?= url('public/track.php?order=' . $o['order_number']) ?>" class="btn btn-sm"><i class="fa-solid fa-eye"></i> ຕິດຕາມ</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
