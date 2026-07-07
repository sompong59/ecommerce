<?php
require_once __DIR__ . '/../config/config.php';
require_permission('categories.manage');
csrf_verify();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name']);
    $icon = trim($_POST['icon']);
    if ($id) {
        $pdo->prepare("UPDATE categories SET name=?, icon=? WHERE id=?")->execute([$name, $icon, $id]);
    } else {
        $pdo->prepare("INSERT INTO categories (name, slug, icon) VALUES (?,?,?)")->execute([$name, slug($name).'-'.time(), $icon]);
    }
    flash('success', 'ບັນທຶກແລ້ວ');
    redirect('admin/categories.php');
}
if (!empty($_GET['delete'])) {
    $pdo->prepare("DELETE FROM categories WHERE id=?")->execute([(int)$_GET['delete']]);
    redirect('admin/categories.php');
}

$cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$pageTitle = 'ໝວດໝູ່';
require __DIR__ . '/../includes/dash_header.php';
?>
<h1><i class="fa-solid fa-tags"></i> ຈັດການໝວດໝູ່</h1>
<div class="card"><div class="card-body">
    <form method="post" style="display:flex;gap:10px;flex-wrap:wrap">
        <?= csrf_field() ?>
        <input name="name" class="form-control" placeholder="ຊື່ໝວດ" required style="flex:1;min-width:200px">
        <input name="icon" class="form-control" placeholder="fa-icon (ຕົວຢ່າງ: fa-box)" style="flex:1;min-width:200px">
        <button class="btn"><i class="fa-solid fa-plus"></i> ເພີ່ມ</button>
    </form>
</div></div>
<div class="table-wrap" style="margin-top:15px"><table class="table">
    <thead><tr><th>ID</th><th>Icon</th><th>ຊື່</th><th>Slug</th><th></th></tr></thead>
    <tbody>
        <?php foreach ($cats as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><i class="fa-solid <?= e($c['icon']) ?>"></i> <?= e($c['icon']) ?></td>
            <td><?= e($c['name']) ?></td>
            <td><?= e($c['slug']) ?></td>
            <td><a href="?delete=<?= $c['id'] ?>" onclick="return confirm('ລຶບແທ້ບໍ່?')" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
