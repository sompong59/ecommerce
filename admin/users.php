<?php
require_once __DIR__ . '/../config/config.php';
require_permission('users.manage');
csrf_verify();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $pdo->prepare("UPDATE users SET role_id=?, status=? WHERE id=?")->execute([(int)$_POST['role_id'], $_POST['status'], $id]);
    flash('success', 'ອັບເດດຜູ້ໃຊ້ແລ້ວ');
    redirect('admin/users.php');
}
if (!empty($_GET['delete'])) {
    $pdo->prepare("DELETE FROM users WHERE id=? AND id!=?")->execute([(int)$_GET['delete'], current_user()['id']]);
    flash('success', 'ລຶບແລ້ວ');
    redirect('admin/users.php');
}

$users = $pdo->query("SELECT u.*, r.display_name as role_name FROM users u JOIN roles r ON r.id=u.role_id ORDER BY u.created_at DESC")->fetchAll();
$roles = $pdo->query("SELECT * FROM roles")->fetchAll();
$pageTitle = 'ຈັດການຜູ້ໃຊ້';
require __DIR__ . '/../includes/dash_header.php';
?>
<h1><i class="fa-solid fa-users"></i> ຈັດການຜູ້ໃຊ້</h1>
<div class="table-wrap"><table class="table">
    <thead><tr><th>ID</th><th>ຊື່</th><th>ອີເມລ</th><th>ບົດບາດ</th><th>ສະຖານະ</th><th>ວັນສະໝັກ</th><th>ຈັດການ</th></tr></thead>
    <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= e($u['name']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td>
                <form method="post" style="display:inline-flex;gap:5px">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                    <select name="role_id" class="form-control" style="width:auto;padding:4px">
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= $r['id'] ?>" <?= $r['id']==$u['role_id']?'selected':'' ?>><?= e($r['display_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="status" class="form-control" style="width:auto;padding:4px">
                        <?php foreach (['active','inactive','banned'] as $s): ?>
                            <option value="<?= $s ?>" <?= $u['status']===$s?'selected':'' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-sm"><i class="fa-solid fa-save"></i></button>
                </form>
            </td>
            <td><span class="status-badge status-<?= $u['status']==='active'?'delivered':'cancelled' ?>"><?= e($u['status']) ?></span></td>
            <td><?= e($u['created_at']) ?></td>
            <td><a href="?delete=<?= $u['id'] ?>" onclick="return confirm('ລຶບແທ້ບໍ່?')" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
