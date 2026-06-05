<?php
/**
 * Danh sách sản phẩm: admin xem bảng; khách xem lưới thẻ ảnh đẹp
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Sản phẩm — LumiStore';

$stmt = $pdo->query(
    'SELECT p.id, p.name, p.price, p.stock, p.image, p.category_id, c.name AS category_name
     FROM products p
     INNER JOIN categories c ON c.id = p.category_id
     ORDER BY p.id DESC'
);
$products = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';

$flashErr = $_GET['err'] ?? '';
?>

<?php if ($flashErr === 'ordered'): ?>
    <div class="alert alert-warning rounded-4 border-0 shadow-sm">Không thể xóa sản phẩm đã có trong đơn hàng.</div>
<?php endif; ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="section-title h2 mb-1">Sản phẩm</h1>
        <p class="text-muted small mb-0"><?= is_admin_logged_in() ? 'Chế độ quản trị: bảng + thao tác CRUD.' : 'Chọn sản phẩm yêu thích và thêm vào giỏ.' ?></p>
    </div>
    <?php if (is_admin_logged_in()): ?>
        <a href="product_form.php" class="btn btn-success rounded-pill px-4 shadow-sm"><i class="bi bi-plus-lg me-1"></i>Thêm sản phẩm</a>
    <?php endif; ?>
</div>

<?php if (!is_admin_logged_in()): ?>
    <div class="alert app-alert-info rounded-4 mb-4">
        <i class="bi bi-info-circle me-1"></i> Đăng nhập quản trị để thêm / sửa / xóa sản phẩm và upload ảnh riêng.
    </div>
<?php endif; ?>

<?php if (is_admin_logged_in()): ?>
    <div class="table-responsive bg-white shadow-sm rounded-4 table-products mb-5">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th>Ảnh</th>
                <th>Tên</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Tồn kho</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <?php
                $imgUrl = product_image_url($p['image'] ?? null, (int) $p['id'], (int) $p['category_id']);
                $imgEsc = htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8');
                ?>
                <tr>
                    <td style="width: 100px;">
                        <img src="<?= $imgEsc ?>" alt="" class="thumb-product" loading="lazy">
                    </td>
                    <td class="fw-semibold"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="badge rounded-pill text-bg-light border"><?= htmlspecialchars($p['category_name'], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td class="text-nowrap"><?= number_format((float) $p['price'], 0, ',', '.') ?> đ</td>
                    <td><?= (int) $p['stock'] ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-primary rounded-pill" href="product_form.php?id=<?= (int) $p['id'] ?>"><i class="bi bi-pencil"></i></a>
                        <form class="d-inline" method="post" action="product_delete.php" onsubmit="return confirm('Xóa sản phẩm này?');">
                            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<h2 class="section-title h4 mb-3"><?= is_admin_logged_in() ? 'Xem trước cửa hàng' : 'Bộ sưu tập' ?> <span>cho khách</span></h2>
<div class="row g-4">
    <?php foreach ($products as $p): ?>
        <?php
        $imgUrl = product_image_url($p['image'] ?? null, (int) $p['id'], (int) $p['category_id']);
        $imgEsc = htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8');
        $outOf = (int) $p['stock'] < 1;
        ?>
        <div class="col-6 col-lg-4 col-xl-3">
            <article class="card product-card h-100">
                <div class="product-img-wrap">
                    <img src="<?= $imgEsc ?>" alt="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                    <span class="product-badge-stock"><?= $outOf ? 'Hết hàng' : 'Còn ' . (int) $p['stock'] ?></span>
                    <span class="product-badge-cat"><?= htmlspecialchars($p['category_name'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="card-body d-flex flex-column">
                    <h3 class="h6 card-title fw-bold mb-1"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="price-tag mb-3"><?= number_format((float) $p['price'], 0, ',', '.') ?> đ</p>
                    <form class="mt-auto d-flex gap-2 align-items-center" method="post" action="cart_add.php">
                        <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                        <input type="number" name="qty" value="1" min="1" max="<?= max(1, (int) $p['stock']) ?>" class="form-control form-control-sm rounded-3" style="max-width:4.5rem" <?= $outOf ? 'disabled' : '' ?>>
                        <button type="submit" class="btn btn-primary btn-add-cart flex-grow-1 py-2 rounded-3" <?= $outOf ? 'disabled' : '' ?>>
                            <i class="bi bi-cart-plus"></i>
                        </button>
                    </form>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
