<?php
/**
 * Trang chủ: hero + sản phẩm nổi bật (thẻ ảnh lớn)
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Trang chủ — LumiStore';

$stmt = $pdo->query(
    'SELECT p.id, p.name, p.price, p.stock, p.image, p.category_id, c.name AS category_name
     FROM products p
     INNER JOIN categories c ON c.id = p.category_id
     ORDER BY p.id DESC
     LIMIT 8'
);
$featured = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<div class="row g-4 align-items-stretch mb-5">
    <div class="col-lg-7">
        <div class="hero-panel p-4 p-md-5 h-100">
            <div class="hero-inner">
                <span class="hero-badge mb-3"><i class="bi bi-stars"></i> Mua sắm thông minh</span>
                <h1 class="hero-title display-5 mb-3">Cửa hàng trực tuyến <br class="d-none d-md-block">giao diện hiện đại</h1>
                <p class="lead text-white-50 mb-4 pe-lg-4">
                    Sản phẩm rõ ràng, giỏ hàng nhanh, thanh toán an toàn với transaction MySQL.
                    Quản trị đăng nhập để cập nhật kho và xem thống kê doanh thu.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="products.php" class="btn btn-light btn-lg px-4 shadow hero-glow"><i class="bi bi-grid-3x3-gap me-2"></i>Xem sản phẩm</a>
                    <a href="cart.php" class="btn btn-outline-light btn-lg px-4"><i class="bi bi-bag-heart me-2"></i>Giỏ hàng</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card app-card h-100 border-0 overflow-hidden">
            <div class="card-body p-4 d-flex flex-column justify-content-center">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-patch-check-fill text-primary me-2"></i>Cam kết trải nghiệm</h2>
                <ul class="list-unstyled mb-0 text-muted small lh-lg">
                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Ảnh sản phẩm tỉ lệ 4:3, hover mượt</li>
                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Responsive mobile / tablet / desktop</li>
                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>PDO prepared statements</li>
                    <li><i class="bi bi-check2-circle text-success me-2"></i>Trừ tồn kho đồng bộ khi thanh toán</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<h2 class="section-title h3 mb-4">Sản phẩm <span>nổi bật</span></h2>
<div class="row g-4">
    <?php foreach ($featured as $row): ?>
        <?php
        $imgUrl = product_image_url($row['image'] ?? null, (int) $row['id'], (int) $row['category_id']);
        $imgEsc = htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8');
        $outOf = (int) $row['stock'] < 1;
        ?>
        <div class="col-6 col-lg-3">
            <article class="card product-card h-100">
                <div class="product-img-wrap">
                    <img src="<?= $imgEsc ?>" alt="<?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                    <span class="product-badge-stock"><?= $outOf ? 'Hết hàng' : 'Còn ' . (int) $row['stock'] ?></span>
                    <span class="product-badge-cat"><?= htmlspecialchars($row['category_name'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="card-body d-flex flex-column">
                    <h3 class="h6 card-title fw-bold mb-1"><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="price-tag mb-3"><?= number_format((float) $row['price'], 0, ',', '.') ?> đ</p>
                    <form class="mt-auto" method="post" action="cart_add.php">
                        <input type="hidden" name="product_id" value="<?= (int) $row['id'] ?>">
                        <input type="hidden" name="qty" value="1">
                        <button type="submit" class="btn btn-primary btn-add-cart w-100 py-2" <?= $outOf ? 'disabled' : '' ?>>
                            <i class="bi bi-cart-plus me-1"></i> Thêm vào giỏ
                        </button>
                    </form>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
