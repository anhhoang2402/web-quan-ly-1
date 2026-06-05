<?php
/**
 * Bước 4: Giỏ hàng — xem, cập nhật số lượng, xóa dòng (session)
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$cart = $_SESSION['cart'] ?? [];

// Xử lý cập nhật / xóa khi gửi form POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_id'])) {
        $rid = (int) $_POST['remove_id'];
        if ($rid > 0 && isset($cart[$rid])) {
            unset($cart[$rid]);
        }
    } elseif (isset($_POST['update'])) {
        foreach ($_POST['qty'] ?? [] as $pid => $q) {
            $pid = (int) $pid;
            $q = (int) $q;
            if ($pid < 1) {
                continue;
            }
            if ($q < 1) {
                unset($cart[$pid]);
            } else {
                $cart[$pid] = $q;
            }
        }
    }
    $_SESSION['cart'] = $cart;
    header('Location: cart.php');
    exit;
}

// Đồng bộ số lượng với tồn kho thực tế (tránh vượt tồn)
$lines = [];
$total = 0.0;
foreach ($cart as $pid => $qty) {
    $pid = (int) $pid;
    $qty = (int) $qty;
    if ($pid < 1 || $qty < 1) {
        continue;
    }
    $stmt = $pdo->prepare(
        'SELECT p.id, p.name, p.price, p.stock, p.image, p.category_id
         FROM products p WHERE p.id = ? LIMIT 1'
    );
    $stmt->execute([$pid]);
    $p = $stmt->fetch();
    if (!$p) {
        continue;
    }
    if ($qty > (int) $p['stock']) {
        $qty = (int) $p['stock'];
    }
    if ($qty < 1) {
        continue;
    }
    $sub = $qty * (float) $p['price'];
    $total += $sub;
    $lines[] = [
        'id' => $pid,
        'name' => $p['name'],
        'price' => (float) $p['price'],
        'stock' => (int) $p['stock'],
        'qty' => $qty,
        'sub' => $sub,
        'image' => $p['image'],
        'category_id' => (int) $p['category_id'],
    ];
}

$_SESSION['cart'] = array_column($lines, 'qty', 'id');

$pageTitle = 'Giỏ hàng';
require __DIR__ . '/includes/header.php';
?>

<h1 class="section-title h2 mb-4">Giỏ <span>hàng</span></h1>

<?php if (empty($lines)): ?>
    <div class="alert alert-warning rounded-4 border-0 shadow-sm">Giỏ hàng đang trống. <a href="products.php" class="alert-link">Khám phá sản phẩm</a></div>
<?php else: ?>
    <form method="post" class="app-card card border-0 p-3 p-md-4">
        <input type="hidden" name="update" value="1">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="text-muted small text-uppercase">
                <tr>
                    <th>Sản phẩm</th>
                    <th>Đơn giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($lines as $row): ?>
                    <?php
                    $iu = product_image_url($row['image'] ?? null, (int) $row['id'], (int) $row['category_id']);
                    $iuEsc = htmlspecialchars($iu, ENT_QUOTES, 'UTF-8');
                    ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= $iuEsc ?>" alt="" class="cart-thumb" loading="lazy">
                                <span class="fw-semibold"><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        </td>
                        <td><?= number_format($row['price'], 0, ',', '.') ?> đ</td>
                        <td style="max-width:120px">
                            <input type="number" class="form-control form-control-sm rounded-3" name="qty[<?= (int) $row['id'] ?>]"
                                   value="<?= (int) $row['qty'] ?>" min="1" max="<?= (int) $row['stock'] ?>">
                        </td>
                        <td><?= number_format($row['sub'], 0, ',', '.') ?> đ</td>
                        <td>
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" name="remove_id" value="<?= (int) $row['id'] ?>"><i class="bi bi-x-lg"></i></button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-3 border-top">
            <button type="submit" class="btn btn-outline-primary rounded-pill"><i class="bi bi-arrow-repeat me-1"></i>Cập nhật giỏ</button>
            <p class="mb-0 fw-bold fs-5 text-primary">Tạm tính: <?= number_format($total, 0, ',', '.') ?> đ</p>
        </div>
    </form>

    <div class="mt-4">
        <a class="btn btn-primary btn-lg rounded-pill px-5 shadow" href="checkout.php"><i class="bi bi-credit-card me-2"></i>Thanh toán</a>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
