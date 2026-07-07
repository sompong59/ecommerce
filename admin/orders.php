<?php
require_once __DIR__ . '/../config/config.php';
require_permission('orders.manage');
csrf_verify();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['update_status'])) {
    $id = (int)$_POST['id'];
    $status = $_POST['status'];
    $tracking = trim($_POST['tracking_number'] ?? '');
    $note = trim($_POST['note'] ?? '');
    $payment = $_POST['payment_status'];
    $pdo->prepare("UPDATE orders SET status=?, payment_status=?, tracking_number=? WHERE id=?")->execute([$status, $payment, $tracking, $id]);
    $pdo->prepare("INSERT INTO order_tracking (order_id, status, note) VALUES (?,?,?)")->execute([$id, $status, $note]);
    flash('success', 'ອັບເດດແລ້ວ');
    redirect('admin/orders.php?id=' . $id);
}

$id = (int)($_GET['id'] ?? 0);
$viewOrder = null;
$items = [];
if ($id) {
    $st = $pdo->prepare("SELECT o.*, u.name as customer_name, u.email FROM orders o JOIN users u ON u.id=o.user_id WHERE o.id=?");
    $st->execute([$id]);
    $viewOrder = $st->fetch();
    $st = $pdo->prepare("SELECT * FROM order_items WHERE order_id=?");
    $st->execute([$id]);
    $items = $st->fetchAll();
}
$orders = $pdo->query("SELECT o.*, u.name FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC LIMIT 100")->fetchAll();
$pageTitle = 'ຈັດການອໍເດີ';
require __DIR__ . '/../includes/dash_header.php';
?>
<h1><i class="fa-solid fa-cart-shopping"></i> ຈັດການອໍເດີ</h1>

<?php if ($viewOrder): ?>
<a href="<?= url('admin/orders.php') ?>" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> ກັບຄືນ</a>
<div class="grid grid-2" style="margin-top:15px">
    <div class="card"><div class="card-body">
        <h3>ອໍເດີ #<?= e($viewOrder['order_number']) ?></h3>
        <p><strong>ລູກຄ້າ:</strong> <?= e($viewOrder['customer_name']) ?> (<?= e($viewOrder['email']) ?>)</p>
        <p><strong>ຜູ້ຮັບ:</strong> <?= e($viewOrder['shipping_name']) ?></p>
        <p><strong>ໂທ:</strong> <?= e($viewOrder['shipping_phone']) ?></p>
        <p><strong>ທີ່ຢູ່:</strong> <?= e($viewOrder['shipping_address']) ?></p>
        <p><strong>ຊຳລະ:</strong> <?= e($viewOrder['payment_method']) ?> - <?= e($viewOrder['payment_status']) ?></p>
        <h4>ລາຍການ</h4>
        <?php foreach ($items as $it): ?>
            <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--border)"><?= e($it['product_name']) ?> × <?= $it['quantity'] ?><span><?= money($it['subtotal']) ?></span></div>
        <?php endforeach; ?>
        <p style="font-weight:700;text-align:right;font-size:1.2rem;color:var(--primary);margin-top:10px">ລວມ: <?= money($viewOrder['total']) ?></p>
    </div></div>
    <div class="card"><div class="card-body">
        <h3>ອັບເດດສະຖານະ</h3>
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $viewOrder['id'] ?>">
            <input type="hidden" name="update_status" value="1">
            <div class="form-group"><label class="form-label">ສະຖານະອໍເດີ</label>
                <select name="status" class="form-control">
                    <?php foreach (['pending','processing','shipped','delivered','cancelled'] as $s): ?>
                        <option value="<?= $s ?>" <?= $viewOrder['status']===$s?'selected':'' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label class="form-label">ສະຖານະການຈ່າຍ</label>
                <select name="payment_status" class="form-control">
                    <?php foreach (['pending','paid','failed','refunded'] as $s): ?>
                        <option value="<?= $s ?>" <?= $viewOrder['payment_status']===$s?'selected':'' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label class="form-label">ເລກຂົນສົ່ງ (Tracking)</label><input name="tracking_number" class="form-control" value="<?= e($viewOrder['tracking_number']) ?>"></div>
            <div class="form-group"><label class="form-label">ໝາຍເຫດ</label><textarea name="note" class="form-control"></textarea></div>
            <button class="btn"><i class="fa-solid fa-save"></i> ບັນທຶກ</button>
        </form>
    </div></div>
</div>
<?php else: ?>
<div class="table-wrap"><table class="table">
    <thead><tr><th>ເລກທີ່</th><th>ລູກຄ້າ</th><th>ຍອດ</th><th>ຈ່າຍ</th><th>ສະຖານະ</th><th>ວັນທີ</th><th></th></tr></thead>
    <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
            <td><?= e($o['order_number']) ?></td>
            <td><?= e($o['name']) ?></td>
            <td><?= money($o['total']) ?></td>
            <td><span class="status-badge"><?= e($o['payment_status']) ?></span></td>
            <td><span class="status-badge status-<?= e($o['status']) ?>"><?= e($o['status']) ?></span></td>
            <td><?= e($o['created_at']) ?></td>
            <td><a href="?id=<?= $o['id'] ?>" class="btn btn-sm"><i class="fa-solid fa-eye"></i></a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
