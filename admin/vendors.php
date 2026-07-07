<?php
require_once __DIR__ . '/../config/config.php';
require_permission('vendors.manage');
csrf_verify();

if (!empty($_GET['approve'])) {
    $pdo->prepare("UPDATE vendors SET approved=1 WHERE id=?")->execute([(int)$_GET['approve']]);
    flash('success', 'ອະນຸມັດຮ້ານແລ້ວ');
    redirect('admin/vendors.php');
}

$vendors = $pdo->query("SELECT v.*, u.name, u.email, u.status as user_status FROM vendors v JOIN users u ON u.id=v.user_id ORDER BY v.created_at DESC")->fetchAll();
$pageTitle = 'ຜູ້ຂາຍ';
require __DIR__ . '/../includes/dash_header.php';
?>
<h1><i class="fa-solid fa-store"></i> ຈັດການຜູ້ຂາຍ</h1>
<div class="table-wrap"><table class="table">
    <thead><tr><th>ID</th><th>ຮ້ານ</th><th>ເຈົ້າຂອງ</th><th>ອີເມລ</th><th>ອະນຸມັດ</th><th></th></tr></thead>
    <tbody>
        <?php foreach ($vendors as $v): ?>
        <tr>
            <td><?= $v['id'] ?></td>
            <td><?= e($v['shop_name']) ?></td>
            <td><?= e($v['name']) ?></td>
            <td><?= e($v['email']) ?></td>
            <td><?= $v['approved'] ? '<span class="status-badge status-delivered">Approved</span>' : '<span class="status-badge status-pending">Pending</span>' ?></td>
            <td><?php if (!$v['approved']): ?><a href="?approve=<?= $v['id'] ?>" class="btn btn-sm btn-success"><i class="fa-solid fa-check"></i> ອະນຸມັດ</a><?php endif; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
