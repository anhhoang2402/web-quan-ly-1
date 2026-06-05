<?php
/**
 * Xóa sản phẩm (POST) — chỉ admin
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: products.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
if ($id < 1) {
    header('Location: products.php');
    exit;
}

// Không cho xóa nếu sản phẩm đã xuất hiện trong đơn (giữ toàn vẹn lịch sử bán hàng)
$chk = $pdo->prepare('SELECT COUNT(*) FROM order_details WHERE product_id = ?');
$chk->execute([$id]);
if ((int) $chk->fetchColumn() > 0) {
    header('Location: products.php?err=ordered');
    exit;
}

$stmt = $pdo->prepare('SELECT image FROM products WHERE id = ?');
$stmt->execute([$id]);
$row = $stmt->fetch();
if ($row && !empty($row['image'])) {
    $fs = __DIR__ . '/' . $row['image'];
    if (is_file($fs)) {
        @unlink($fs);
    }
}

$del = $pdo->prepare('DELETE FROM products WHERE id = ?');
$del->execute([$id]);

header('Location: products.php');
exit;
