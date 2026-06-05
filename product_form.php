<?php
/**
 * Form thêm / sửa sản phẩm (chỉ admin)
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$edit = null;

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $edit = $stmt->fetch();
    if (!$edit) {   
        http_response_code(404);
        exit('Không tìm thấy sản phẩm.');
    }
}

$cats = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

$pageTitle = $edit ? 'Sửa sản phẩm' : 'Thêm sản phẩm';
require __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-3"><?= $edit ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></h1>

<div class="card shadow-sm" style="max-width: 640px;">
    <div class="card-body">
        <form method="post" action="product_save.php" enctype="multipart/form-data">
            <?php if ($edit): ?>
                <input type="hidden" name="id" value="<?= (int) $edit['id'] ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label">Danh mục</label>
                <select name="category_id" class="form-select" required>
                    <?php foreach ($cats as $c): ?>
                        <option value="<?= (int) $c['id'] ?>"
                            <?= $edit && (int) $edit['category_id'] === (int) $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tên sản phẩm</label>
                <input type="text" name="name" class="form-control" required maxlength="150"
                       value="<?= $edit ? htmlspecialchars($edit['name'], ENT_QUOTES, 'UTF-8') : '' ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control" rows="3"><?= $edit ? htmlspecialchars((string) $edit['description'], ENT_QUOTES, 'UTF-8') : '' ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Giá (VNĐ)</label>
                    <input type="number" name="price" class="form-control" min="0" step="1" required
                           value="<?= $edit ? htmlspecialchars((string) $edit['price'], ENT_QUOTES, 'UTF-8') : '0' ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tồn kho</label>
                    <input type="number" name="stock" class="form-control" min="0" required
                           value="<?= $edit ? (int) $edit['stock'] : '0' ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Ảnh sản phẩm (jpg, png, webp, gif)</label>
                <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp,.gif">
                <?php if ($edit && !empty($edit['image'])): ?>
                    <div class="form-text">Ảnh hiện tại: <a href="<?= htmlspecialchars($edit['image'], ENT_QUOTES, 'UTF-8') ?>" target="_blank">xem</a></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="products.php" class="btn btn-link">Quay lại</a>
        </form>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
