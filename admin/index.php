<?php
require_once __DIR__ . '/../config/config.php';
require_permission('dashboard.view');
require_role('admin');

$stats = [
    'orders' => $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
    'products' => $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(),
    'users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'revenue' => $pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE payment_status='paid'")->fetchColumn(),
];
$recentOrders = $pdo->query("SELECT o.*, u.name FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC LIMIT 10")->fetchAll();
$pageTitle = 'Admin Dashboard';
require __DIR__ . '/../includes/dash_header.php';
?>
<h1>Dashboard</h1>
<div class="grid grid-4">
    <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-cart-shopping"></i></div><div><div class="stat-value"><?= $stats['orders'] ?></div><div class="stat-label">ອໍເດີທັງໝົດ</div></div></div>
    <div class="stat-card"><div class="stat-icon bg-info"><i class="fa-solid fa-box"></i></div><div><div class="stat-value"><?= $stats['products'] ?></div><div class="stat-label">ສິນຄ້າ</div></div></div>
    <div class="stat-card"><div class="stat-icon bg-warning"><i class="fa-solid fa-users"></i></div><div><div class="stat-value"><?= $stats['users'] ?></div><div class="stat-label">ຜູ້ໃຊ້</div></div></div>
    <div class="stat-card"><div class="stat-icon bg-success"><i class="fa-solid fa-sack-dollar"></i></div><div><div class="stat-value"><?= money($stats['revenue']) ?></div><div class="stat-label">ຍອດຂາຍ</div></div></div>
</div>

<h2 class="section-title"><i class="fa-solid fa-clock"></i> ອໍເດີຫຼ້າສຸດ</h2>
<div class="table-wrap"><table class="table">
    <thead><tr><th>ເລກທີ່</th><th>ລູກຄ້າ</th><th>ຍອດ</th><th>ສະຖານະ</th><th>ວັນທີ</th><th></th></tr></thead>
    <tbody>
        <?php foreach ($recentOrders as $o): ?>
        <tr>
            <td><?= e($o['order_number']) ?></td>
            <td><?= e($o['name']) ?></td>
            <td><?= money($o['total']) ?></td>
            <td><span class="status-badge status-<?= e($o['status']) ?>"><?= e($o['status']) ?></span></td>
            <td><?= e($o['created_at']) ?></td>
            <td><a href="<?= url('admin/orders.php?id=' . $o['id']) ?>" class="btn btn-sm"><i class="fa-solid fa-eye"></i></a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
