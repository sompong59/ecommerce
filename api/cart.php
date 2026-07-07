<?php
require_once __DIR__ . '/../config/config.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$uid = $_SESSION['user_id'] ?? null;
$sid = session_id();

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid = (int)($_POST['product_id'] ?? 0);
    $qty = max(1, (int)($_POST['quantity'] ?? 1));

    $st = $pdo->prepare("SELECT stock FROM products WHERE id=? AND status='published'");
    $st->execute([$pid]);
    $p = $st->fetch();
    if (!$p) { echo json_encode(['success'=>false,'message'=>'ບໍ່ພົບສິນຄ້າ']); exit; }
    if ($p['stock'] < $qty) { echo json_encode(['success'=>false,'message'=>'ສະຕັອກບໍ່ພຽງພໍ']); exit; }

    if ($uid) {
        $st = $pdo->prepare("SELECT id FROM carts WHERE user_id=? AND product_id=?");
        $st->execute([$uid, $pid]);
        if ($ex = $st->fetch()) {
            $pdo->prepare("UPDATE carts SET quantity=quantity+? WHERE id=?")->execute([$qty, $ex['id']]);
        } else {
            $pdo->prepare("INSERT INTO carts (user_id, product_id, quantity) VALUES (?,?,?)")->execute([$uid, $pid, $qty]);
        }
    } else {
        $st = $pdo->prepare("SELECT id FROM carts WHERE session_id=? AND product_id=? AND user_id IS NULL");
        $st->execute([$sid, $pid]);
        if ($ex = $st->fetch()) {
            $pdo->prepare("UPDATE carts SET quantity=quantity+? WHERE id=?")->execute([$qty, $ex['id']]);
        } else {
            $pdo->prepare("INSERT INTO carts (session_id, product_id, quantity) VALUES (?,?,?)")->execute([$sid, $pid, $qty]);
        }
    }
    echo json_encode(['success'=>true, 'count'=>cart_count()]);
    exit;
}
echo json_encode(['success'=>false, 'message'=>'Invalid action']);
