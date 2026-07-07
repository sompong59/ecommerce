<?php
require_once __DIR__ . '/../config/config.php';
require_permission('roles.manage');
csrf_verify();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rid = (int)$_POST['role_id'];
    $perms = $_POST['permissions'] ?? [];
    $pdo->prepare("DELETE FROM role_permissions WHERE role_id=?")->execute([$rid]);
    $stmt = $pdo->prepare("INSERT INTO role_permissions (role_id, permission_id) VALUES (?,?)");
    foreach ($perms as $pid) $stmt->execute([$rid, (int)$pid]);
    flash('success', 'ອັບເດດສິດແລ້ວ');
    redirect('admin/roles.php');
}

$roles = $pdo->query("SELECT * FROM roles")->fetchAll();
$permissions = $pdo->query("SELECT * FROM permissions ORDER BY module, name")->fetchAll();
$rolePerms = [];
foreach ($pdo->query("SELECT * FROM role_permissions") as $r) {
    $rolePerms[$r['role_id']][] = $r['permission_id'];
}
$pageTitle = 'ຈັດການສິດ';
require __DIR__ . '/../includes/dash_header.php';
?>
<h1><i class="fa-solid fa-user-shield"></i> ຈັດການສິດ (Permissions) — ກຳນົດວ່າ User ໃດເຫັນເມນູໃດ</h1>
<div class="alert alert-info"><i class="fa-solid fa-info-circle"></i> ຕິກໃສ່ສິດທີ່ຕ້ອງການໃຫ້ແຕ່ລະ Role ເຫັນ. ເມນູໃນ Sidebar ຈະສະແດງອັດຕະໂນມັດຕາມສິດ.</div>

<?php foreach ($roles as $role): ?>
<div class="card" style="margin-bottom:20px"><div class="card-body">
    <h3><i class="fa-solid fa-user-tag"></i> <?= e($role['display_name']) ?> <small style="color:var(--gray)">(<?= e($role['name']) ?>)</small></h3>
    <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="role_id" value="<?= $role['id'] ?>">
        <div class="grid grid-3">
            <?php foreach ($permissions as $p): ?>
                <label style="display:flex;gap:8px;padding:8px;border:1px solid var(--border);border-radius:6px">
                    <input type="checkbox" name="permissions[]" value="<?= $p['id'] ?>" <?= in_array($p['id'], $rolePerms[$role['id']] ?? []) ? 'checked' : '' ?>>
                    <span><strong><?= e($p['display_name']) ?></strong><br><small style="color:var(--gray)"><?= e($p['module']) ?> · <?= e($p['name']) ?></small></span>
                </label>
            <?php endforeach; ?>
        </div>
        <button class="btn" style="margin-top:15px"><i class="fa-solid fa-save"></i> ບັນທຶກສິດຂອງ <?= e($role['display_name']) ?></button>
    </form>
</div></div>
<?php endforeach; ?>
<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
