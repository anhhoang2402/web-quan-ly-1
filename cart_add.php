<?php
/**
 * Bước 4: Thêm sản phẩm vào giỏ hàng (session)
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: products.php');
    exit;
}

$productId = (int) ($_POST['product_id'] ?? 0);
$qty = (int) ($_POST['qty'] ?? 1);

if ($productId < 1 || $qty < 1) {
    header('Location: products.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, stock FROM products WHERE id = ? LIMIT 1');
$stmt->execute([$productId]);
$p = $stmt->fetch();
if (!$p) {
    header('Location: products.php');
    exit;
}

$stock = (int) $p['stock'];
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$current = (int) ($_SESSION['cart'][$productId] ?? 0);
$newQty = $current + $qty;
if ($newQty > $stock) {
    $newQty = $stock;
}
if ($stock < 1) {
    header('Location: products.php');
    exit;
}

$_SESSION['cart'][$productId] = $newQty;

header('Location: cart.php');
exit;
