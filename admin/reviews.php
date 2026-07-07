<?php
require_once __DIR__ . '/../config/config.php';
require_permission('reviews.manage');

if (!empty($_GET['approve'])) {
    $pdo->prepare("UPDATE reviews SET status='approved' WHERE id=?")->execute([(int)$_GET['approve']]);
    redirect('admin/reviews.php');
}
if (!empty($_GET['reject'])) {
    $pdo->prepare("UPDATE reviews SET status='rejected' WHERE id=?")->execute([(int)$_GET['reject']]);
    redirect('admin/reviews.php');
}
if (!empty($_GET['delete'])) {
    $pdo->prepare("DELETE FROM reviews WHERE id=?")->execute([(int)$_GET['delete']]);
    redirect('admin/reviews.php');
}

$reviews = $pdo->query("SELECT r.*, u.name, p.name as pname FROM reviews r JOIN users u ON u.id=r.user_id JOIN products p ON p.id=r.product_id ORDER BY r.created_at DESC")->fetchAll();
$pageTitle = 'Reviews';
require __DIR__ . '/../includes/dash_header.php';
?>
<h1><i class="fa-solid fa-star"></i> Reviews</h1>
<div class="table-wrap"><table class="table">
    <thead><tr><th>ID</th><th>ສິນຄ້າ</th><th>ຜູ້ໃຊ້</th><th>ຄະແນນ</th><th>ຄຳຄິດເຫັນ</th><th>ສະຖານະ</th><th></th></tr></thead>
    <tbody>
        <?php foreach ($reviews as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= e($r['pname']) ?></td>
            <td><?= e($r['name']) ?></td>
            <td><?= str_repeat('⭐', $r['rating']) ?></td>
            <td><?= e($r['comment']) ?></td>
            <td><span class="status-badge"><?= e($r['status']) ?></span></td>
            <td>
                <a href="?approve=<?= $r['id'] ?>" class="btn btn-sm btn-success"><i class="fa-solid fa-check"></i></a>
                <a href="?reject=<?= $r['id'] ?>" class="btn btn-sm"><i class="fa-solid fa-xmark"></i></a>
                <a href="?delete=<?= $r['id'] ?>" onclick="return confirm('ລຶບແທ້ບໍ່?')" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
