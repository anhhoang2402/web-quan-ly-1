<?php
/**
 * Bước 5: Thống kê cơ bản — tổng doanh thu & số đơn thành công
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

$pageTitle = 'Thống kê — LumiStore';

$revStmt = $pdo->query(
    "SELECT COALESCE(SUM(total_amount), 0) AS total_revenue
     FROM orders WHERE status = 'completed'"
);
$totalRevenue = (float) $revStmt->fetchColumn();

$cntStmt = $pdo->query(
    "SELECT COUNT(*) FROM orders WHERE status = 'completed'"
);
$orderCount = (int) $cntStmt->fetchColumn();

require __DIR__ . '/includes/header.php';
?>

<h1 class="section-title h2 mb-4">Dashboard <span>thống kê</span></h1>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 text-white overflow-hidden rounded-4 shadow" style="background: linear-gradient(135deg, #5b21b6, #7c3aed);">
            <div class="card-body p-4">
                <p class="mb-1 opacity-75 small text-uppercase"><i class="bi bi-currency-exchange me-1"></i> Tổng doanh thu</p>
                <p class="display-6 fw-bold mb-0"><?= number_format($totalRevenue, 0, ',', '.') ?> <span class="fs-4 fw-normal">đ</span></p>
                <p class="small mt-2 mb-0 opacity-75">Các đơn trạng thái <code class="text-white">completed</code></p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 text-white overflow-hidden rounded-4 shadow" style="background: linear-gradient(135deg, #047857, #10b981);">
            <div class="card-body p-4">
                <p class="mb-1 opacity-75 small text-uppercase"><i class="bi bi-bag-check me-1"></i> Đơn thành công</p>
                <p class="display-6 fw-bold mb-0"><?= $orderCount ?></p>
                <p class="small mt-2 mb-0 opacity-75">Số lượng đơn đã hoàn tất</p>
            </div>
        </div>
    </div>
</div>

<div class="mt-4 d-flex flex-wrap gap-2">
    <a href="products.php" class="btn btn-primary rounded-pill px-4"><i class="bi bi-box-seam me-1"></i>Quản lý sản phẩm</a>
    <a href="orders.php" class="btn btn-outline-secondary rounded-pill px-4"><i class="bi bi-receipt me-1"></i>Xem đơn hàng</a>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
