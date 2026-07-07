<?php
require_once __DIR__ . '/../config/config.php';

$orderNo = $_GET['order'] ?? '';
$order = null;
$items = [];
$tracking = [];
if ($orderNo) {
    $st = $pdo->prepare("SELECT * FROM orders WHERE order_number=?");
    $st->execute([$orderNo]);
    $order = $st->fetch();
    if ($order) {
        $st = $pdo->prepare("SELECT * FROM order_items WHERE order_id=?");
        $st->execute([$order['id']]);
        $items = $st->fetchAll();
        $st = $pdo->prepare("SELECT * FROM order_tracking WHERE order_id=? ORDER BY created_at DESC");
        $st->execute([$order['id']]);
        $tracking = $st->fetchAll();
    }
}

$pageTitle = 'ຕິດຕາມອໍເດີ';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h2 class="section-title"><i class="fa-solid fa-truck"></i> ຕິດຕາມການຈັດສົ່ງ</h2>
    <div class="card"><div class="card-body">
        <form method="get" style="display:flex;gap:10px">
            <input type="text" name="order" class="form-control" placeholder="ປ້ອນເລກທີ່ອໍເດີ (ຕົວຢ່າງ ORD-...)" value="<?= e($orderNo) ?>" required>
            <button class="btn"><i class="fa-solid fa-search"></i> ຄົ້ນຫາ</button>
        </form>
    </div></div>

    <?php if ($orderNo && !$order): ?>
        <div class="alert alert-danger" style="margin-top:20px">ບໍ່ພົບອໍເດີ</div>
    <?php elseif ($order): ?>
        <div class="grid grid-2" style="margin-top:20px">
            <div class="card"><div class="card-body">
                <h3>ຂໍ້ມູນອໍເດີ #<?= e($order['order_number']) ?></h3>
                <p><strong>ສະຖານະ:</strong> <span class="status-badge status-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></p>
                <p><strong>ວັນທີ:</strong> <?= e($order['created_at']) ?></p>
                <p><strong>ຜູ້ຮັບ:</strong> <?= e($order['shipping_name']) ?> (<?= e($order['shipping_phone']) ?>)</p>
                <p><strong>ທີ່ຢູ່:</strong> <?= e($order['shipping_address']) ?></p>
                <p><strong>ຊຳລະ:</strong> <?= e($order['payment_method']) ?> (<?= e($order['payment_status']) ?>)</p>
                <?php if ($order['tracking_number']): ?><p><strong>ເລກຂົນສົ່ງ:</strong> <?= e($order['tracking_number']) ?></p><?php endif; ?>
                <h4>ລາຍການສິນຄ້າ</h4>
                <?php foreach ($items as $it): ?>
                    <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border)">
                        <span><?= e($it['product_name']) ?> × <?= $it['quantity'] ?></span>
                        <span><?= money($it['subtotal']) ?></span>
                    </div>
                <?php endforeach; ?>
                <div style="font-weight:700;font-size:1.2rem;color:var(--primary);text-align:right;margin-top:15px">ລວມ: <?= money($order['total']) ?></div>
            </div></div>
            <div class="card"><div class="card-body">
                <h3><i class="fa-solid fa-timeline"></i> ປະຫວັດການຈັດສົ່ງ</h3>
                <?php foreach ($tracking as $t): ?>
                    <div style="border-left:3px solid var(--primary);padding:10px 15px;margin-bottom:10px;background:var(--light);border-radius:0 8px 8px 0">
                        <div style="font-weight:600"><?= e($t['status']) ?></div>
                        <div><?= e($t['note']) ?></div>
                        <small style="color:var(--gray)"><?= e($t['created_at']) ?></small>
                    </div>
                <?php endforeach; ?>
            </div></div>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
