<?php
require_once __DIR__ . '/../config/config.php';
csrf_verify();

$uid = $_SESSION['user_id'] ?? null;
$sid = session_id();

// Buy now
if (!empty($_GET['buy_now'])) {
    $pid = (int)$_GET['buy_now'];
    if ($uid) {
        $pdo->prepare("INSERT INTO carts (user_id, product_id, quantity) VALUES (?,?,1)")->execute([$uid, $pid]);
    } else {
        $pdo->prepare("INSERT INTO carts (session_id, product_id, quantity) VALUES (?,?,1)")->execute([$sid, $pid]);
    }
    redirect('public/cart.php');
}

// Update / remove
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove'])) {
        $id = (int)$_POST['remove'];
        $pdo->prepare("DELETE FROM carts WHERE id=? AND (user_id=? OR session_id=?)")->execute([$id, $uid, $sid]);
    } elseif (isset($_POST['update'])) {
        foreach ($_POST['qty'] ?? [] as $id => $q) {
            $pdo->prepare("UPDATE carts SET quantity=? WHERE id=? AND (user_id=? OR session_id=?)")
                ->execute([max(1,(int)$q), (int)$id, $uid, $sid]);
        }
    }
    redirect('public/cart.php');
}

$where = $uid ? "c.user_id = ?" : "c.session_id = ? AND c.user_id IS NULL";
$val = $uid ?: $sid;
$st = $pdo->prepare("SELECT c.*, p.name, p.image, p.price, p.sale_price, p.stock FROM carts c JOIN products p ON p.id=c.product_id WHERE $where");
$st->execute([$val]);
$items = $st->fetchAll();

$total = 0;
foreach ($items as $i) $total += ($i['sale_price'] ?: $i['price']) * $i['quantity'];

$pageTitle = 'ຕູ້ສິນຄ້າ';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h2 class="section-title"><i class="fa-solid fa-cart-shopping"></i> ຕູ້ສິນຄ້າ</h2>
    <?php if (empty($items)): ?>
        <div class="card"><div class="card-body" style="text-align:center;padding:60px 20px">
            <i class="fa-solid fa-cart-shopping" style="font-size:4rem;color:var(--gray)"></i>
            <p style="margin-top:20px">ຕູ້ສິນຄ້າຂອງທ່ານຫວ່າງເປົ່າ</p>
            <a href="<?= url('public/index.php') ?>" class="btn"><i class="fa-solid fa-bag-shopping"></i> ໄປຊື້ສິນຄ້າ</a>
        </div></div>
    <?php else: ?>
    <form method="post">
        <?= csrf_field() ?>
        <div class="table-wrap"><table class="table">
            <thead><tr><th>ສິນຄ້າ</th><th>ລາຄາ</th><th>ຈຳນວນ</th><th>ລວມ</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($items as $i): $price = $i['sale_price'] ?: $i['price']; ?>
                <tr>
                    <td><div style="display:flex;gap:10px;align-items:center"><img src="<?= e($i['image']) ?>" style="width:60px;height:60px;object-fit:cover;border-radius:8px"><?= e($i['name']) ?></div></td>
                    <td><?= money($price) ?></td>
                    <td><input type="number" name="qty[<?= $i['id'] ?>]" value="<?= $i['quantity'] ?>" min="1" max="<?= $i['stock'] ?>" class="form-control" style="width:80px"></td>
                    <td><strong><?= money($price * $i['quantity']) ?></strong></td>
                    <td><button type="submit" name="remove" value="<?= $i['id'] ?>" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:20px;flex-wrap:wrap;gap:10px">
            <button type="submit" name="update" value="1" class="btn btn-outline"><i class="fa-solid fa-arrows-rotate"></i> ອັບເດດຕູ້</button>
            <div style="display:flex;gap:15px;align-items:center">
                <div>ລວມທັງໝົດ: <strong style="color:var(--primary);font-size:1.3rem"><?= money($total) ?></strong></div>
                <a href="<?= url('public/checkout.php') ?>" class="btn btn-secondary"><i class="fa-solid fa-credit-card"></i> ຊຳລະເງິນ</a>
            </div>
        </div>
    </form>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
