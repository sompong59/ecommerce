<?php
require_once __DIR__ . '/../config/config.php';
csrf_verify();
if (is_logged_in()) redirect('public/index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $st = $pdo->prepare("SELECT * FROM users WHERE email=? AND status='active'");
    $st->execute([$email]);
    $user = $st->fetch();
    if ($user && password_verify($password, $user['password'])) {
        login_user($user['id']);
        flash('success', 'ຍິນດີຕ້ອນຮັບ ' . $user['name']);
        $st = $pdo->prepare("SELECT name FROM roles WHERE id=?");
        $st->execute([$user['role_id']]);
        $role = $st->fetchColumn();
        redirect($role === 'admin' ? 'admin/index.php' : ($role === 'vendor' ? 'vendor_panel/index.php' : 'customer/index.php'));
    } else {
        flash('error', 'ອີເມລ ຫຼື ລະຫັດຜ່ານບໍ່ຖືກຕ້ອງ');
        redirect('auth/login.php');
    }
}
$pageTitle = 'ເຂົ້າສູ່ລະບົບ';
?>
<!DOCTYPE html><html lang="lo"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?></title>
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head><body>
<div class="auth-wrap"><div class="auth-box">
    <h2><i class="fa-solid fa-right-to-bracket"></i> ເຂົ້າສູ່ລະບົບ</h2>
    <?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <div class="form-group"><label class="form-label">ອີເມລ</label><input type="email" name="email" class="form-control" required></div>
        <div class="form-group"><label class="form-label">ລະຫັດຜ່ານ</label><input type="password" name="password" class="form-control" required></div>
        <button class="btn btn-block"><i class="fa-solid fa-right-to-bracket"></i> ເຂົ້າສູ່ລະບົບ</button>
    </form>
    <div class="social-login">
        <div style="text-align:center;color:var(--gray);margin:15px 0">ຫຼື ເຂົ້າດ້ວຍ</div>
        <a href="<?= url('auth/social.php?provider=google') ?>" class="social-btn google"><i class="fa-brands fa-google"></i> Google</a>
        <a href="<?= url('auth/social.php?provider=facebook') ?>" class="social-btn facebook"><i class="fa-brands fa-facebook"></i> Facebook</a>
    </div>
    <p style="text-align:center;margin-top:20px">ຍັງບໍ່ມີບັນຊີ? <a href="<?= url('auth/register.php') ?>">ສະໝັກທີ່ນີ້</a></p>
    <p style="text-align:center;font-size:0.85rem;color:var(--gray)">Demo: admin@shop.la / vendor@shop.la / customer@shop.la<br>ລະຫັດ: <strong>admin123</strong></p>
</div></div>
</body></html>
