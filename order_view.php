<?php
/**
 * Chi tiết một đơn hàng (sản phẩm, số lượng, đơn giá)
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id < 1) {
    http_response_code(400);
    exit('Thiếu mã đơn hàng.');
}

$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$order = $stmt->fetch();
if (!$order) {
    http_response_code(404);
    exit('Không tìm thấy đơn hàng.');
}

$d = $pdo->prepare(
    'SELECT od.*, p.name, p.image, p.id AS product_id, p.category_id
     FROM order_details od
     INNER JOIN products p ON p.id = od.product_id
     WHERE od.order_id = ?'
);
$d->execute([$id]);
$details = $d->fetchAll();

$pageTitle = 'Chi tiết đơn #' . $id;
require __DIR__ . '/includes/header.php';
?>

<p><a href="orders.php" class="btn btn-sm btn-outline-secondary rounded-pill mb-3"><i class="bi bi-arrow-left me-1"></i>Danh sách đơn</a></p>
<h1 class="section-title h2 mb-4">Đơn #<span><?= (int) $order['id'] ?></span></h1>

<div class="card app-card border-0 mb-4">
    <div class="card-body row g-3">
        <div class="col-md-4"><strong><i class="bi bi-person me-1 text-primary"></i>Khách:</strong><br><?= htmlspecialchars($order['customer_name'], ENT_QUOTES, 'UTF-8') ?></div>
        <div class="col-md-4"><strong><i class="bi bi-telephone me-1 text-primary"></i>SĐT:</strong><br><?= htmlspecialchars($order['customer_phone'], ENT_QUOTES, 'UTF-8') ?></div>
        <div class="col-md-12"><strong><i class="bi bi-geo-alt me-1 text-primary"></i>Địa chỉ:</strong><br><?= htmlspecialchars($order['customer_address'], ENT_QUOTES, 'UTF-8') ?></div>
    </div>
</div>

<div class="table-responsive bg-white shadow-sm rounded-4 table-products">
    <table class="table mb-0">
        <thead class="table-light">
        <tr>
            <th>Sản phẩm</th>
            <th>SL</th>
            <th>Đơn giá</th>
            <th>Thành tiền</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($details as $r): ?>
            <?php
            $iu = product_image_url($r['image'] ?? null, (int) $r['product_id'], (int) ($r['category_id'] ?? 0));
            $iuEsc = htmlspecialchars($iu, ENT_QUOTES, 'UTF-8');
            ?>
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <img src="<?= $iuEsc ?>" alt="" class="cart-thumb" loading="lazy">
                        <?= htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </td>
                <td><?= (int) $r['quantity'] ?></td>
                <td><?= number_format((float) $r['unit_price'], 0, ',', '.') ?> đ</td>
                <td><?= number_format((float) $r['unit_price'] * (int) $r['quantity'], 0, ',', '.') ?> đ</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
        <tr class="fw-bold">
            <td colspan="3" class="text-end">Tổng</td>
            <td><?= number_format((float) $order['total_amount'], 0, ',', '.') ?> đ</td>
        </tr>
        </tfoot>
    </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
