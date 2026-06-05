<?php
/**
 * Danh sách đơn hàng (xem theo dõi sau khi mua)
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Đơn hàng — LumiStore';

$stmt = $pdo->query(
    'SELECT o.*, u.username
     FROM orders o
     LEFT JOIN users u ON u.id = o.user_id
     ORDER BY o.id DESC
     LIMIT 100'
);
$orders = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<?php if (!empty($_GET['success'])): ?>
    <div class="alert alert-success rounded-4 border-0 shadow-sm"><i class="bi bi-check-circle me-2"></i>Đặt hàng thành công! Cảm ơn bạn đã mua sắm.</div>
<?php endif; ?>

<h1 class="section-title h2 mb-2">Đơn hàng <span>gần đây</span></h1>
<p class="text-muted small mb-4">Tối đa 100 đơn mới nhất.</p>

<div class="table-responsive bg-white shadow-sm rounded-4 table-products">
    <table class="table table-striped align-middle mb-0">
        <thead class="table-light">
        <tr>
            <th>Mã</th>
            <th>Khách</th>
            <th>SĐT</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Thời gian</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td>#<?= (int) $o['id'] ?></td>
                <td><?= htmlspecialchars($o['customer_name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($o['customer_phone'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= number_format((float) $o['total_amount'], 0, ',', '.') ?> đ</td>
                <td><span class="badge bg-success"><?= htmlspecialchars($o['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                <td class="small"><?= htmlspecialchars($o['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-primary rounded-pill" href="order_view.php?id=<?= (int) $o['id'] ?>"><i class="bi bi-eye me-1"></i>Chi tiết</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
