<?php
require_once __DIR__ . '/../config/config.php';
require_login();
csrf_verify();

$u = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare("UPDATE users SET name=?, phone=?, address=? WHERE id=?")
        ->execute([trim($_POST['name']), trim($_POST['phone']), trim($_POST['address']), $u['id']]);
    if (!empty($_POST['password'])) {
        $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([password_hash($_POST['password'], PASSWORD_DEFAULT), $u['id']]);
    }
    flash('success', 'ອັບເດດແລ້ວ');
    redirect('customer/index.php');
}

$st = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id=?");
$st->execute([$u['id']]);
$totalOrders = $st->fetchColumn();

$pageTitle = 'ບັນຊີຂອງຂ້ອຍ';
require __DIR__ . '/../includes/dash_header.php';
?>
<h1><i class="fa-solid fa-user"></i> ບັນຊີຂອງຂ້ອຍ</h1>
<div class="grid grid-3">
    <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-cart-shopping"></i></div><div><div class="stat-value"><?= $totalOrders ?></div><div class="stat-label">ອໍເດີທັງໝົດ</div></div></div>
</div>

<div class="card" style="margin-top:20px"><div class="card-body">
    <h3>ຂໍ້ມູນສ່ວນຕົວ</h3>
    <form method="post">
        <?= csrf_field() ?>
        <div class="form-group"><label class="form-label">ຊື່</label><input name="name" class="form-control" value="<?= e($u['name']) ?>" required></div>
        <div class="form-group"><label class="form-label">ອີເມລ</label><input class="form-control" value="<?= e($u['email']) ?>" disabled></div>
        <div class="form-group"><label class="form-label">ເບີໂທ</label><input name="phone" class="form-control" value="<?= e($u['phone']) ?>"></div>
        <div class="form-group"><label class="form-label">ທີ່ຢູ່</label><textarea name="address" class="form-control"><?= e($u['address']) ?></textarea></div>
        <div class="form-group"><label class="form-label">ລະຫັດຜ່ານໃໝ່ (ຖ້າຢາກປ່ຽນ)</label><input type="password" name="password" class="form-control"></div>
        <button class="btn"><i class="fa-solid fa-save"></i> ບັນທຶກ</button>
    </form>
</div></div>
<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
