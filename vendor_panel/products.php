<?php
require_once __DIR__ . '/../config/config.php';
require_role('vendor');
require_permission('products.own');
csrf_verify();

$u = current_user();
$st = $pdo->prepare("SELECT * FROM vendors WHERE user_id=?");
$st->execute([$u['id']]);
$vendor = $st->fetch();
if (!$vendor) { die('ບໍ່ພົບຮ້ານ'); }

$action = $_GET['action'] ?? 'list';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $data = [
        'vendor_id' => $vendor['id'],
        'category_id' => (int)$_POST['category_id'],
        'name' => trim($_POST['name']),
        'description' => $_POST['description'],
        'price' => (float)$_POST['price'],
        'sale_price' => $_POST['sale_price'] ? (float)$_POST['sale_price'] : null,
        'stock' => (int)$_POST['stock'],
        'image' => $_POST['image_url'] ?? '',
        'status' => $_POST['status'],
    ];
    if (!empty($_FILES['image']['name'])) {
        $up = upload_image($_FILES['image'], 'prod');
        if ($up) $data['image'] = $up;
    }
    if ($id) {
        $chk = $pdo->prepare("SELECT id FROM products WHERE id=? AND vendor_id=?");
        $chk->execute([$id, $vendor['id']]);
        if (!$chk->fetch()) die('ບໍ່ພົບ');
        unset($data['vendor_id']);
        $sets = implode(',', array_map(fn($k)=>"$k=?", array_keys($data)));
        $pdo->prepare("UPDATE products SET $sets WHERE id=?")->execute([...array_values($data), $id]);
    } else {
        $data['slug'] = slug($data['name']) . '-' . time();
        $cols = implode(',', array_keys($data));
        $ph = implode(',', array_fill(0, count($data), '?'));
        $pdo->prepare("INSERT INTO products ($cols) VALUES ($ph)")->execute(array_values($data));
    }
    flash('success', 'ບັນທຶກແລ້ວ');
    redirect('vendor_panel/products.php');
}
if ($action === 'delete' && !empty($_GET['id'])) {
    $pdo->prepare("DELETE FROM products WHERE id=? AND vendor_id=?")->execute([(int)$_GET['id'], $vendor['id']]);
    redirect('vendor_panel/products.php');
}

$editing = null;
if ($action === 'edit' && !empty($_GET['id'])) {
    $st = $pdo->prepare("SELECT * FROM products WHERE id=? AND vendor_id=?");
    $st->execute([(int)$_GET['id'], $vendor['id']]);
    $editing = $st->fetch();
}

$st = $pdo->prepare("SELECT p.*, c.name as cat_name FROM products p JOIN categories c ON c.id=p.category_id WHERE p.vendor_id=? ORDER BY p.created_at DESC");
$st->execute([$vendor['id']]);
$products = $st->fetchAll();
$categories = get_categories();
$pageTitle = 'ສິນຄ້າຂອງຂ້ອຍ';
require __DIR__ . '/../includes/dash_header.php';
?>
<h1><i class="fa-solid fa-box"></i> ສິນຄ້າຂອງຂ້ອຍ</h1>

<?php if ($action === 'new' || $editing): ?>
<div class="card"><div class="card-body">
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editing['id'] ?>"><?php endif; ?>
        <div class="grid grid-2">
            <div class="form-group"><label class="form-label">ຊື່</label><input name="name" class="form-control" value="<?= e($editing['name'] ?? '') ?>" required></div>
            <div class="form-group"><label class="form-label">ໝວດ</label><select name="category_id" class="form-control"><?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= ($editing['category_id']??0)==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label class="form-label">ລາຄາ</label><input type="number" step="0.01" name="price" class="form-control" value="<?= e($editing['price'] ?? '') ?>" required></div>
            <div class="form-group"><label class="form-label">ລາຄາຫຼຸດ</label><input type="number" step="0.01" name="sale_price" class="form-control" value="<?= e($editing['sale_price'] ?? '') ?>"></div>
            <div class="form-group"><label class="form-label">ສະຕັອກ</label><input type="number" name="stock" class="form-control" value="<?= e($editing['stock'] ?? 0) ?>"></div>
            <div class="form-group"><label class="form-label">ສະຖານະ</label><select name="status" class="form-control"><option value="published">Published</option><option value="draft" <?= ($editing['status']??'')==='draft'?'selected':'' ?>>Draft</option></select></div>
        </div>
        <div class="form-group"><label class="form-label">ຄຳອະທິບາຍ</label><textarea name="description" class="form-control"><?= e($editing['description'] ?? '') ?></textarea></div>
        <div class="form-group"><label class="form-label">URL ຮູບ</label><input name="image_url" class="form-control" value="<?= e($editing['image'] ?? '') ?>"></div>
        <div class="form-group"><label class="form-label">ຫຼື ອັບໂຫຼດຮູບ</label><input type="file" name="image" class="form-control"></div>
        <button class="btn"><i class="fa-solid fa-save"></i> ບັນທຶກ</button>
        <a href="<?= url('vendor_panel/products.php') ?>" class="btn btn-outline">ຍົກເລີກ</a>
    </form>
</div></div>
<?php else: ?>
<a href="?action=new" class="btn"><i class="fa-solid fa-plus"></i> ເພີ່ມສິນຄ້າ</a>
<div class="table-wrap" style="margin-top:15px"><table class="table">
    <thead><tr><th>ຮູບ</th><th>ຊື່</th><th>ໝວດ</th><th>ລາຄາ</th><th>ສະຕັອກ</th><th>ສະຖານະ</th><th></th></tr></thead>
    <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><img src="<?= e($p['image']) ?>" style="width:50px;height:50px;object-fit:cover;border-radius:6px"></td>
            <td><?= e($p['name']) ?></td>
            <td><?= e($p['cat_name']) ?></td>
            <td><?= money($p['sale_price'] ?: $p['price']) ?></td>
            <td><?= $p['stock'] ?></td>
            <td><span class="status-badge"><?= e($p['status']) ?></span></td>
            <td>
                <a href="?action=edit&id=<?= $p['id'] ?>" class="btn btn-sm"><i class="fa-solid fa-edit"></i></a>
                <a href="?action=delete&id=<?= $p['id'] ?>" onclick="return confirm('ລຶບ?')" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
