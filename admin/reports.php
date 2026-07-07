<?php
require_once __DIR__ . '/../config/config.php';
require_permission('reports.view');

$dailySales = $pdo->query("SELECT DATE(created_at) as d, SUM(total) as t FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) GROUP BY DATE(created_at) ORDER BY d")->fetchAll();
$topProducts = $pdo->query("SELECT p.name, SUM(oi.quantity) as qty, SUM(oi.subtotal) as revenue FROM order_items oi JOIN products p ON p.id=oi.product_id GROUP BY p.id ORDER BY qty DESC LIMIT 10")->fetchAll();
$statusStats = $pdo->query("SELECT status, COUNT(*) as c, SUM(total) as t FROM orders GROUP BY status")->fetchAll();
$pageTitle = 'ລາຍງານ';
require __DIR__ . '/../includes/dash_header.php';
?>
<h1><i class="fa-solid fa-chart-line"></i> ລາຍງານ ແລະ Analytics</h1>

<h2 class="section-title">ຍອດຂາຍ 30 ວັນທີ່ຜ່ານມາ</h2>
<div class="card"><div class="card-body">
    <canvas id="salesChart" height="80"></canvas>
</div></div>

<div class="grid grid-2" style="margin-top:20px">
    <div class="card"><div class="card-body">
        <h3>ສິນຄ້າຂາຍດີ Top 10</h3>
        <table class="table"><thead><tr><th>ສິນຄ້າ</th><th>ຈຳນວນ</th><th>ຍອດ</th></tr></thead><tbody>
            <?php foreach ($topProducts as $t): ?>
                <tr><td><?= e($t['name']) ?></td><td><?= $t['qty'] ?></td><td><?= money($t['revenue']) ?></td></tr>
            <?php endforeach; ?>
        </tbody></table>
    </div></div>
    <div class="card"><div class="card-body">
        <h3>ອໍເດີແຍກຕາມສະຖານະ</h3>
        <table class="table"><thead><tr><th>ສະຖານະ</th><th>ຈຳນວນ</th><th>ຍອດ</th></tr></thead><tbody>
            <?php foreach ($statusStats as $s): ?>
                <tr><td><span class="status-badge status-<?= e($s['status']) ?>"><?= e($s['status']) ?></span></td><td><?= $s['c'] ?></td><td><?= money($s['t']) ?></td></tr>
            <?php endforeach; ?>
        </tbody></table>
    </div></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode(array_column($dailySales, 'd')) ?>,
        datasets: [{
            label: 'ຍອດຂາຍ (₭)',
            data: <?= json_encode(array_column($dailySales, 't')) ?>,
            borderColor: '#E23744',
            backgroundColor: 'rgba(226,55,68,0.1)',
            fill: true,
            tension: 0.3
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});
</script>
<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
