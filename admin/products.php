<?php
require_once __DIR__ . '/../config/config.php';
require_permission('products.manage');
csrf_verify();

$action = $_GET['action'] ?? 'list';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $data = [
        'category_id' => (int)$_POST['category_id'],
        'name' => trim($_POST['name']),
        'slug' => slug($_POST['name']) . '-' . time(),
        'sku' => trim($_POST['sku']),
        'description' => $_POST['description'],
        'short_description' => $_POST['short_description'] ?? '',
        'price' => (float)$_POST['price'],
        'sale_price' => $_POST['sale_price'] ? (float)$_POST['sale_price'] : null,
        'stock' => (int)$_POST['stock'],
        'image' => $_POST['image_url'] ?? '',
        'featured' => isset($_POST['featured']) ? 1 : 0,
        'status' => $_POST['status'],
    ];
    if (!empty($_FILES['image']['name'])) {
        $up = upload_image($_FILES['image'], 'prod');
        if ($up) $data['image'] = $up;
    }
    if ($id) {
        unset($data['slug']);
        $sets = implode(',', array_map(fn($k)=>"$k=?", array_keys($data)));
        $pdo->prepare("UPDATE products SET $sets WHERE id=?")->execute([...array_values($data), $id]);
        flash('success', 'ອັບເດດສິນຄ້າແລ້ວ');
    } else {
        $cols = implode(',', array_keys($data));
        $ph = implode(',', array_fill(0, count($data), '?'));
        $pdo->prepare("INSERT INTO products ($cols) VALUES ($ph)")->execute(array_values($data));
        flash('success', 'ເພີ່ມສິນຄ້າແລ້ວ');
    }
    redirect('admin/products.php');
}

if ($action === 'delete' && !empty($_GET['id'])) {
    $pdo->prepare("DELETE FROM products WHERE id=?")->execute([(int)$_GET['id']]);
    flash('success', 'ລຶບແລ້ວ');
    redirect('admin/products.php');
}

$editing = null;
if ($action === 'edit' && !empty($_GET['id'])) {
    $st = $pdo->prepare("SELECT * FROM products WHERE id=?");
    $st->execute([(int)$_GET['id']]);
    $editing = $st->fetch();
}

$products = $pdo->query("SELECT p.*, c.name as cat_name FROM products p JOIN categories c ON c.id=p.category_id ORDER BY p.created_at DESC")->fetchAll();
$categories = get_categories();
$pageTitle = 'ຈັດການສິນຄ້າ';
require __DIR__ . '/../includes/dash_header.php';
?>
<h1><i class="fa-solid fa-box"></i> ຈັດການສິນຄ້າ</h1>

<?php if ($action === 'new' || $editing): ?>
<div class="card"><div class="card-body">
    <h3><?= $editing ? 'ແກ້ໄຂ' : 'ເພີ່ມ' ?>ສິນຄ້າ</h3>
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editing['id'] ?>"><?php endif; ?>
        <div class="grid grid-2">
            <div class="form-group"><label class="form-label">ຊື່</label><input name="name" class="form-control" value="<?= e($editing['name'] ?? '') ?>" required></div>
            <div class="form-group"><label class="form-label">SKU</label><input name="sku" class="form-control" value="<?= e($editing['sku'] ?? '') ?>"></div>
            <div class="form-group"><label class="form-label">ໝວດໝູ່</label><select name="category_id" class="form-control"><?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= ($editing['category_id'] ?? 0)==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label class="form-label">ສະຖານະ</label><select name="status" class="form-control"><option value="published" <?= ($editing['status']??'')==='published'?'selected':'' ?>>Published</option><option value="draft" <?= ($editing['status']??'')==='draft'?'selected':'' ?>>Draft</option></select></div>
            <div class="form-group"><label class="form-label">ລາຄາ</label><input type="number" step="0.01" name="price" class="form-control" value="<?= e($editing['price'] ?? '') ?>" required></div>
            <div class="form-group"><label class="form-label">ລາຄາຫຼຸດ</label><input type="number" step="0.01" name="sale_price" class="form-control" value="<?= e($editing['sale_price'] ?? '') ?>"></div>
            <div class="form-group"><label class="form-label">ສະຕັອກ</label><input type="number" name="stock" class="form-control" value="<?= e($editing['stock'] ?? 0) ?>"></div>
            <div class="form-group"><label class="form-label">Featured</label><br><input type="checkbox" name="featured" value="1" <?= ($editing['featured'] ?? 0) ? 'checked' : '' ?>> ສິນຄ້າແນະນຳ</div>
        </div>
        <div class="form-group"><label class="form-label">ຄຳອະທິບາຍ</label><textarea name="description" class="form-control"><?= e($editing['description'] ?? '') ?></textarea></div>
        <div class="form-group"><label class="form-label">URL ຮູບ (ຫຼື ອັບໂຫຼດ)</label><input name="image_url" class="form-control" value="<?= e($editing['image'] ?? '') ?>" placeholder="https://..."></div>
        <div class="form-group"><label class="form-label">ຫຼື ອັບໂຫຼດຮູບ</label><input type="file" name="image" class="form-control" accept="image/*"></div>
        <button class="btn"><i class="fa-solid fa-save"></i> ບັນທຶກ</button>
        <a href="<?= url('admin/products.php') ?>" class="btn btn-outline">ຍົກເລີກ</a>
    </form>
</div></div>
<?php else: ?>
<a href="?action=new" class="btn"><i class="fa-solid fa-plus"></i> ເພີ່ມສິນຄ້າ</a>
<div class="table-wrap" style="margin-top:15px"><table class="table">
    <thead><tr><th>ID</th><th>ຮູບ</th><th>ຊື່</th><th>ໝວດ</th><th>ລາຄາ</th><th>ສະຕັອກ</th><th>ສະຖານະ</th><th></th></tr></thead>
    <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><img src="<?= e($p['image']) ?>" style="width:50px;height:50px;object-fit:cover;border-radius:6px"></td>
            <td><?= e($p['name']) ?></td>
            <td><?= e($p['cat_name']) ?></td>
            <td><?= money($p['sale_price'] ?: $p['price']) ?></td>
            <td><?= $p['stock'] ?></td>
            <td><span class="status-badge"><?= e($p['status']) ?></span></td>
            <td>
                <a href="?action=edit&id=<?= $p['id'] ?>" class="btn btn-sm"><i class="fa-solid fa-edit"></i></a>
                <a href="?action=delete&id=<?= $p['id'] ?>" onclick="return confirm('ລຶບແທ້ບໍ່?')" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
