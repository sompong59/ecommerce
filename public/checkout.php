<?php
require_once __DIR__ . '/../config/config.php';
csrf_verify();
require_login();

$user = current_user();
$uid = $user['id'];

$st = $pdo->prepare("SELECT c.*, p.name, p.price, p.sale_price, p.vendor_id FROM carts c JOIN products p ON p.id=c.product_id WHERE c.user_id=?");
$st->execute([$uid]);
$items = $st->fetchAll();
if (empty($items)) redirect('public/cart.php');

$subtotal = 0;
foreach ($items as $i) $subtotal += ($i['sale_price'] ?: $i['price']) * $i['quantity'];
$shipping = 20000;
$tax = 0;
$total = $subtotal + $shipping + $tax;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $method = $_POST['payment_method'];
    $ship = $_POST['shipping_method'];
    $notes = trim($_POST['notes'] ?? '');

    if (!$name || !$phone || !$address) {
        flash('error', 'ກະລຸນາປ້ອນຂໍ້ມູນຄົບ');
        redirect('public/checkout.php');
    }

    $pdo->beginTransaction();
    try {
        $orderNo = generate_order_number();
        $pdo->prepare("INSERT INTO orders (order_number, user_id, subtotal, shipping_fee, tax, total, payment_method, shipping_method, shipping_name, shipping_phone, shipping_address, notes) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)")
            ->execute([$orderNo, $uid, $subtotal, $shipping, $tax, $total, $method, $ship, $name, $phone, $address, $notes]);
        $orderId = $pdo->lastInsertId();
        foreach ($items as $i) {
            $p = $i['sale_price'] ?: $i['price'];
            $pdo->prepare("INSERT INTO order_items (order_id, product_id, vendor_id, product_name, price, quantity, subtotal) VALUES (?,?,?,?,?,?,?)")
                ->execute([$orderId, $i['product_id'], $i['vendor_id'], $i['name'], $p, $i['quantity'], $p * $i['quantity']]);
            $pdo->prepare("UPDATE products SET stock = GREATEST(0, stock - ?) WHERE id = ?")->execute([$i['quantity'], $i['product_id']]);
        }
        $pdo->prepare("INSERT INTO order_tracking (order_id, status, note) VALUES (?, 'pending', 'ໄດ້ຮັບອໍເດີແລ້ວ')")->execute([$orderId]);
        $pdo->prepare("DELETE FROM carts WHERE user_id=?")->execute([$uid]);
        $pdo->commit();
        flash('success', "ສ້າງອໍເດີສຳເລັດ! ເລກທີ່ອໍເດີ: $orderNo");
        redirect('public/track.php?order=' . $orderNo);
    } catch (Exception $e) {
        $pdo->rollBack();
        flash('error', 'ເກີດຂໍ້ຜິດພາດ: ' . $e->getMessage());
        redirect('public/checkout.php');
    }
}

$pageTitle = 'ຊຳລະເງິນ';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h2 class="section-title"><i class="fa-solid fa-credit-card"></i> ຊຳລະເງິນ</h2>
    <form method="post" class="grid grid-2">
        <?= csrf_field() ?>
        <div class="card"><div class="card-body">
            <h3>ຂໍ້ມູນຈັດສົ່ງ</h3>
            <div class="form-group"><label class="form-label">ຊື່ຜູ້ຮັບ *</label><input name="name" class="form-control" value="<?= e($user['name']) ?>" required></div>
            <div class="form-group"><label class="form-label">ເບີໂທ *</label><input name="phone" class="form-control" value="<?= e($user['phone']) ?>" required></div>
            <div class="form-group"><label class="form-label">ທີ່ຢູ່ *</label><textarea name="address" class="form-control" required><?= e($user['address']) ?></textarea></div>
            <div class="form-group"><label class="form-label">ໝາຍເຫດ</label><textarea name="notes" class="form-control"></textarea></div>

            <h3>ວິທີການຂົນສົ່ງ</h3>
            <label style="display:block;padding:10px;border:1px solid var(--border);border-radius:8px;margin-bottom:8px"><input type="radio" name="shipping_method" value="standard" checked> ຂົນສົ່ງມາດຕະຖານ (2-3 ວັນ)</label>
            <label style="display:block;padding:10px;border:1px solid var(--border);border-radius:8px;margin-bottom:8px"><input type="radio" name="shipping_method" value="express"> ຂົນສົ່ງດ່ວນ (1 ວັນ)</label>

            <h3>ວິທີການຊຳລະ</h3>
            <label style="display:block;padding:10px;border:1px solid var(--border);border-radius:8px;margin-bottom:8px"><input type="radio" name="payment_method" value="cod" checked> <i class="fa-solid fa-money-bill-wave"></i> ຈ່າຍເມື່ອຮັບເຄື່ອງ (COD)</label>
            <label style="display:block;padding:10px;border:1px solid var(--border);border-radius:8px;margin-bottom:8px"><input type="radio" name="payment_method" value="bank_transfer"> <i class="fa-solid fa-building-columns"></i> ໂອນຜ່ານທະນາຄານ</label>
            <label style="display:block;padding:10px;border:1px solid var(--border);border-radius:8px;margin-bottom:8px"><input type="radio" name="payment_method" value="bcel_one"> <i class="fa-solid fa-mobile-screen"></i> BCEL One</label>
            <label style="display:block;padding:10px;border:1px solid var(--border);border-radius:8px;margin-bottom:8px"><input type="radio" name="payment_method" value="credit_card"> <i class="fa-solid fa-credit-card"></i> ບັດເຄຣດິດ / VISA / Master</label>
        </div></div>
        <div class="card"><div class="card-body">
            <h3>ສະຫຼຸບອໍເດີ</h3>
            <?php foreach ($items as $i): $p=$i['sale_price']?:$i['price']; ?>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border)">
                    <span><?= e($i['name']) ?> × <?= $i['quantity'] ?></span>
                    <span><?= money($p * $i['quantity']) ?></span>
                </div>
            <?php endforeach; ?>
            <div style="display:flex;justify-content:space-between;padding:8px 0">ຍອດລວມ: <span><?= money($subtotal) ?></span></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0">ຄ່າຂົນສົ່ງ: <span><?= money($shipping) ?></span></div>
            <div style="display:flex;justify-content:space-between;padding:15px 0;border-top:2px solid var(--border);font-size:1.2rem;font-weight:700">ລວມທັງໝົດ: <span style="color:var(--primary)"><?= money($total) ?></span></div>
            <button class="btn btn-block" style="margin-top:15px"><i class="fa-solid fa-check"></i> ຢືນຢັນອໍເດີ</button>
        </div></div>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
