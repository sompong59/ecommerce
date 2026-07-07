<?php
require_once __DIR__ . '/../config/config.php';
require_permission('settings.manage');
csrf_verify();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['settings'] ?? [] as $k => $v) {
        $pdo->prepare("INSERT INTO settings (`key`, value) VALUES (?,?) ON DUPLICATE KEY UPDATE value=?")->execute([$k, $v, $v]);
    }
    flash('success', 'ບັນທຶກແລ້ວ');
    redirect('admin/settings.php');
}

$settings = [];
foreach ($pdo->query("SELECT * FROM settings") as $s) $settings[$s['key']] = $s['value'];
$pageTitle = 'ຕັ້ງຄ່າ';
require __DIR__ . '/../includes/dash_header.php';
?>
<h1><i class="fa-solid fa-gear"></i> ຕັ້ງຄ່າລະບົບ</h1>
<div class="card"><div class="card-body">
    <form method="post">
        <?= csrf_field() ?>
        <div class="form-group"><label class="form-label">ຊື່ເວັບໄຊ</label><input name="settings[site_name]" class="form-control" value="<?= e($settings['site_name'] ?? '') ?>"></div>
        <div class="form-group"><label class="form-label">ອີເມລຕິດຕໍ່</label><input name="settings[contact_email]" class="form-control" value="<?= e($settings['contact_email'] ?? '') ?>"></div>
        <div class="form-group"><label class="form-label">ເບີໂທຕິດຕໍ່</label><input name="settings[contact_phone]" class="form-control" value="<?= e($settings['contact_phone'] ?? '') ?>"></div>
        <div class="form-group"><label class="form-label">ສະກຸນເງິນ</label><input name="settings[currency]" class="form-control" value="<?= e($settings['currency'] ?? 'LAK') ?>"></div>
        <button class="btn"><i class="fa-solid fa-save"></i> ບັນທຶກ</button>
    </form>
</div></div>
<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
