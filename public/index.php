<?php
require_once __DIR__ . '/../config/config.php';

$q = trim($_GET['q'] ?? '');
$cat = (int)($_GET['cat'] ?? 0);
$min = (float)($_GET['min'] ?? 0);
$max = (float)($_GET['max'] ?? 0);
$sort = $_GET['sort'] ?? 'newest';

$where = ["p.status='published'"];
$params = [];
if ($q) { $where[] = "(p.name LIKE ? OR p.description LIKE ?)"; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($cat) { $where[] = "p.category_id = ?"; $params[] = $cat; }
if ($min > 0) { $where[] = "COALESCE(p.sale_price, p.price) >= ?"; $params[] = $min; }
if ($max > 0) { $where[] = "COALESCE(p.sale_price, p.price) <= ?"; $params[] = $max; }

$sortSql = match($sort) {
    'price_asc' => 'COALESCE(p.sale_price, p.price) ASC',
    'price_desc' => 'COALESCE(p.sale_price, p.price) DESC',
    'popular' => 'p.views DESC',
    default => 'p.created_at DESC'
};

$sql = "SELECT p.*, c.name as cat_name FROM products p JOIN categories c ON c.id = p.category_id WHERE " . implode(' AND ', $where) . " ORDER BY $sortSql LIMIT 60";
$st = $pdo->prepare($sql);
$st->execute($params);
$products = $st->fetchAll();

$categories = get_categories();
$featured = $pdo->query("SELECT * FROM products WHERE featured=1 AND status='published' LIMIT 4")->fetchAll();

$pageTitle = $q ? "ຄົ້ນຫາ: $q" : 'ໜ້າຫຼັກ';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <?php if (!$q && !$cat): ?>
    <div class="hero">
        <h1><i class="fa-solid fa-bag-shopping"></i> ຍິນດີຕ້ອນຮັບສູ່ <?= e(get_setting('site_name')) ?></h1>
        <p>ຊອບປິ້ງອອນລາຍ ສະດວກ ວ່ອງໄວ ຮັບຮ້ອຍພັນລາຍການ</p>
    </div>

    <h2 class="section-title"><i class="fa-solid fa-tags"></i> ໝວດໝູ່ສິນຄ້າ</h2>
    <div class="categories-row">
        <?php foreach ($categories as $c): ?>
            <a href="?cat=<?= $c['id'] ?>" class="category-chip">
                <i class="fa-solid <?= e($c['icon'] ?: 'fa-box') ?>"></i>
                <div><?= e($c['name']) ?></div>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if ($featured): ?>
    <h2 class="section-title"><i class="fa-solid fa-star"></i> ສິນຄ້າແນະນຳ</h2>
    <div class="grid grid-4">
        <?php foreach ($featured as $p): ?>
            <div class="product-card-wrap">
                <a href="product.php?slug=<?= e($p['slug']) ?>" class="product-card">
                    <?php if ($p['sale_price']): ?><span class="badge-sale">ຫຼຸດ</span><?php endif; ?>
                    <img src="<?= e($p['image']) ?>" class="product-image" alt="<?= e($p['name']) ?>">
                    <div class="product-info">
                        <div class="product-title"><?= e($p['name']) ?></div>
                        <div class="product-price">
                            <?= money($p['sale_price'] ?: $p['price']) ?>
                            <?php if ($p['sale_price']): ?><span class="product-old-price"><?= money($p['price']) ?></span><?php endif; ?>
                        </div>
                        <button type="button" class="btn btn-sm btn-block" onclick="event.preventDefault();addToCart(<?= $p['id'] ?>)"><i class="fa-solid fa-cart-plus"></i> ເພີ່ມໃສ່ຕູ້</button>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <h2 class="section-title"><i class="fa-solid fa-th"></i> <?= $q ? "ຜົນຄົ້ນຫາ: " . e($q) : ($cat ? 'ສິນຄ້າໃນໝວດ' : 'ສິນຄ້າທັງໝົດ') ?></h2>

    <div class="grid" style="grid-template-columns: 250px 1fr;">
        <aside class="filter-box">
            <form method="get">
                <?php if ($q): ?><input type="hidden" name="q" value="<?= e($q) ?>"><?php endif; ?>
                <h4><i class="fa-solid fa-filter"></i> ກັ່ນຕອງ</h4>
                <div class="form-group">
                    <label class="form-label">ໝວດໝູ່</label>
                    <select name="cat" class="form-control">
                        <option value="0">ທັງໝົດ</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">ລາຄາຕ່ຳສຸດ</label>
                    <input type="number" name="min" class="form-control" value="<?= $min ?: '' ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">ລາຄາສູງສຸດ</label>
                    <input type="number" name="max" class="form-control" value="<?= $max ?: '' ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">ຮຽງຕາມ</label>
                    <select name="sort" class="form-control">
                        <option value="newest" <?= $sort==='newest'?'selected':'' ?>>ໃໝ່ສຸດ</option>
                        <option value="price_asc" <?= $sort==='price_asc'?'selected':'' ?>>ລາຄາ: ຕ່ຳ-ສູງ</option>
                        <option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>ລາຄາ: ສູງ-ຕ່ຳ</option>
                        <option value="popular" <?= $sort==='popular'?'selected':'' ?>>ຍອດນິຍົມ</option>
                    </select>
                </div>
                <button class="btn btn-block"><i class="fa-solid fa-check"></i> ນຳໃຊ້</button>
            </form>
        </aside>
        <div>
            <?php if (empty($products)): ?>
                <div class="alert alert-info"><i class="fa-solid fa-info-circle"></i> ບໍ່ພົບສິນຄ້າຕາມເງື່ອນໄຂ</div>
            <?php else: ?>
                <div class="grid grid-4">
                    <?php foreach ($products as $p): ?>
                        <div class="product-card-wrap">
                            <a href="product.php?slug=<?= e($p['slug']) ?>" class="product-card">
                                <?php if ($p['sale_price']): ?><span class="badge-sale">ຫຼຸດ</span><?php endif; ?>
                                <img src="<?= e($p['image']) ?>" class="product-image" alt="<?= e($p['name']) ?>">
                                <div class="product-info">
                                    <div class="product-title"><?= e($p['name']) ?></div>
                                    <div class="product-price">
                                        <?= money($p['sale_price'] ?: $p['price']) ?>
                                        <?php if ($p['sale_price']): ?><span class="product-old-price"><?= money($p['price']) ?></span><?php endif; ?>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-block" onclick="event.preventDefault();addToCart(<?= $p['id'] ?>)"><i class="fa-solid fa-cart-plus"></i> ເພີ່ມໃສ່ຕູ້</button>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
