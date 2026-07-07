<?php
require_once __DIR__ . '/../config/config.php';
csrf_verify();
if (is_logged_in()) redirect('public/index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $role = $_POST['role'] === 'vendor' ? 2 : 3;

    if (strlen($password) < 6) { flash('error', 'ລະຫັດຜ່ານຢ່າງໜ້ອຍ 6 ຕົວ'); redirect('auth/register.php'); }
    $st = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $st->execute([$email]);
    if ($st->fetch()) { flash('error', 'ອີເມລນີ້ຖືກໃຊ້ແລ້ວ'); redirect('auth/register.php'); }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $pdo->prepare("INSERT INTO users (role_id, name, email, phone, password, status) VALUES (?,?,?,?,?, 'active')")
        ->execute([$role, $name, $email, $phone, $hash]);
    $uid = $pdo->lastInsertId();

    if ($role === 2) {
        $shopName = trim($_POST['shop_name']) ?: ($name . ' Shop');
        $pdo->prepare("INSERT INTO vendors (user_id, shop_name, shop_slug, approved) VALUES (?,?,?,0)")
            ->execute([$uid, $shopName, slug($shopName) . '-' . $uid]);
    }
    login_user($uid);
    flash('success', 'ສະໝັກສະມາຊິກສຳເລັດ');
    redirect($role === 2 ? 'vendor_panel/index.php' : 'customer/index.php');
}
?>
<!DOCTYPE html><html lang="lo"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ສະໝັກສະມາຊິກ</title>
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head><body>
<div class="auth-wrap"><div class="auth-box">
    <h2><i class="fa-solid fa-user-plus"></i> ສະໝັກສະມາຊິກ</h2>
    <?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <div class="form-group">
            <label class="form-label">ປະເພດບັນຊີ</label>
            <select name="role" class="form-control" id="roleSel" onchange="document.getElementById('shopFld').style.display=this.value==='vendor'?'block':'none'">
                <option value="customer">ລູກຄ້າ</option>
                <option value="vendor">ຜູ້ຂາຍ (Vendor)</option>
            </select>
        </div>
        <div class="form-group"><label class="form-label">ຊື່</label><input name="name" class="form-control" required></div>
        <div class="form-group"><label class="form-label">ອີເມລ</label><input type="email" name="email" class="form-control" required></div>
        <div class="form-group"><label class="form-label">ເບີໂທ</label><input name="phone" class="form-control"></div>
        <div class="form-group"><label class="form-label">ລະຫັດຜ່ານ (ຢ່າງໜ້ອຍ 6 ຕົວ)</label><input type="password" name="password" class="form-control" required minlength="6"></div>
        <div class="form-group" id="shopFld" style="display:none"><label class="form-label">ຊື່ຮ້ານ</label><input name="shop_name" class="form-control"></div>
        <button class="btn btn-block"><i class="fa-solid fa-user-plus"></i> ສະໝັກ</button>
    </form>
    <p style="text-align:center;margin-top:20px">ມີບັນຊີແລ້ວ? <a href="<?= url('auth/login.php') ?>">ເຂົ້າສູ່ລະບົບ</a></p>
</div></div>
</body></html>
