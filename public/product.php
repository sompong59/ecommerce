<?php
require_once __DIR__ . '/../config/config.php';
csrf_verify();

$slug = $_GET['slug'] ?? '';
$st = $pdo->prepare("SELECT p.*, c.name as cat_name, v.shop_name FROM products p JOIN categories c ON c.id=p.category_id LEFT JOIN vendors v ON v.id=p.vendor_id WHERE p.slug=? AND p.status='published'");
$st->execute([$slug]);
$product = $st->fetch();
if (!$product) { http_response_code(404); die('ບໍ່ພົບສິນຄ້າ'); }
$pdo->prepare("UPDATE products SET views=views+1 WHERE id=?")->execute([$product['id']]);

// Post review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review'])) {
    require_login();
    $rating = max(1, min(5, (int)$_POST['rating']));
    $comment = trim($_POST['comment'] ?? '');
    $pdo->prepare("INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?,?,?,?)")
        ->execute([$product['id'], current_user()['id'], $rating, $comment]);
    flash('success', 'ຂອບໃຈສຳລັບຄຳຕິຊົມ');
    redirect('public/product.php?slug=' . $slug);
}

$revs = $pdo->prepare("SELECT r.*, u.name FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.product_id=? AND r.status='approved' ORDER BY r.created_at DESC");
$revs->execute([$product['id']]);
$reviews = $revs->fetchAll();
$avg = $pdo->prepare("SELECT AVG(rating) FROM reviews WHERE product_id=? AND status='approved'");
$avg->execute([$product['id']]);
$avgRating = round((float)$avg->fetchColumn(), 1);

$pageTitle = $product['name'];
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <div class="grid grid-2">
        <div class="card"><img src="<?= e($product['image']) ?>" style="width:100%;height:auto;display:block" alt=""></div>
        <div class="card"><div class="card-body">
            <div style="color:var(--gray);font-size:0.9rem"><?= e($product['cat_name']) ?><?php if ($product['shop_name']): ?> · ຮ້ານ: <?= e($product['shop_name']) ?><?php endif; ?></div>
            <h1 style="margin:10px 0"><?= e($product['name']) ?></h1>
            <div class="product-rating"><?php for($i=1;$i<=5;$i++): ?><i class="fa-<?= $i<=round($avgRating)?'solid':'regular' ?> fa-star"></i><?php endfor; ?> <span style="color:var(--gray)">(<?= count($reviews) ?> Review)</span></div>
            <div style="font-size:1.8rem;color:var(--primary);font-weight:700;margin:15px 0">
                <?= money($product['sale_price'] ?: $product['price']) ?>
                <?php if ($product['sale_price']): ?><span style="text-decoration:line-through;color:var(--gray);font-size:1.1rem;margin-left:10px"><?= money($product['price']) ?></span><?php endif; ?>
            </div>
            <p><?= nl2br(e($product['description'])) ?></p>
            <div style="margin:15px 0;color:<?= $product['stock']>0?'var(--success)':'var(--danger)' ?>">
                <i class="fa-solid fa-<?= $product['stock']>0?'check-circle':'xmark-circle' ?>"></i>
                <?= $product['stock']>0 ? "ຍັງມີ {$product['stock']} ຊິ້ນ" : 'ໝົດສະຕັອກ' ?>
            </div>
            <?php if ($product['stock'] > 0): ?>
            <div style="display:flex;gap:10px;align-items:center;margin-top:20px">
                <input type="number" id="qty" value="1" min="1" max="<?= $product['stock'] ?>" class="form-control" style="width:80px">
                <button class="btn" onclick="addToCart(<?= $product['id'] ?>, document.getElementById('qty').value)"><i class="fa-solid fa-cart-plus"></i> ເພີ່ມໃສ່ຕູ້</button>
                <a href="<?= url('public/cart.php?buy_now=' . $product['id']) ?>" class="btn btn-secondary"><i class="fa-solid fa-bolt"></i> ຊື້ດ່ຽວນີ້</a>
            </div>
            <?php endif; ?>
        </div></div>
    </div>

    <h2 class="section-title"><i class="fa-solid fa-comments"></i> Review ແລະ Rating</h2>
    <?php if (is_logged_in()): ?>
    <div class="card"><div class="card-body">
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="review" value="1">
            <div class="form-group">
                <label class="form-label">ໃຫ້ຄະແນນ</label>
                <select name="rating" class="form-control" style="max-width:200px">
                    <?php for($i=5;$i>=1;$i--): ?><option value="<?= $i ?>"><?= str_repeat('⭐', $i) ?> (<?= $i ?>)</option><?php endfor; ?>
                </select>
            </div>
            <div class="form-group"><label class="form-label">ຄຳຄິດເຫັນ</label><textarea name="comment" class="form-control" required></textarea></div>
            <button class="btn"><i class="fa-solid fa-paper-plane"></i> ສົ່ງ Review</button>
        </form>
    </div></div>
    <?php else: ?>
        <div class="alert alert-info">ກະລຸນາ <a href="<?= url('auth/login.php') ?>">ເຂົ້າສູ່ລະບົບ</a> ເພື່ອຂຽນ Review</div>
    <?php endif; ?>

    <div style="margin-top:20px">
        <?php foreach ($reviews as $r): ?>
            <div class="card" style="margin-bottom:10px"><div class="card-body">
                <div style="display:flex;justify-content:space-between">
                    <strong><?= e($r['name']) ?></strong>
                    <span style="color:var(--accent)"><?php for($i=1;$i<=5;$i++): ?><i class="fa-<?= $i<=$r['rating']?'solid':'regular' ?> fa-star"></i><?php endfor; ?></span>
                </div>
                <p style="margin:8px 0 0"><?= nl2br(e($r['comment'])) ?></p>
                <small style="color:var(--gray)"><?= e($r['created_at']) ?></small>
            </div></div>
        <?php endforeach; ?>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
