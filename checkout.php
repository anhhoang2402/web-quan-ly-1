<?php
/**
 * Bước 4: Thanh toán — transaction MySQL, ghi orders + order_details, trừ tồn kho
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$cart = $_SESSION['cart'] ?? [];
$lines = [];
$total = 0.0;

foreach ($cart as $pid => $qty) {
    $pid = (int) $pid;
    $qty = (int) $qty;
    if ($pid < 1 || $qty < 1) {
        continue;
    }
    // Đọc tồn kho hiện tại (khóa FOR UPDATE được dùng lại bên trong transaction khi thanh toán)
    $stmt = $pdo->prepare('SELECT id, name, price, stock, image, category_id FROM products WHERE id = ? LIMIT 1');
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
        'image' => $p['image'] ?? null,
        'category_id' => (int) ($p['category_id'] ?? 0),
    ];
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($lines)) {
        $error = 'Giỏ hàng trống hoặc không còn hàng.';
    } else {
        $customerName = trim((string) ($_POST['customer_name'] ?? ''));
        $customerPhone = trim((string) ($_POST['customer_phone'] ?? ''));
        $customerAddress = trim((string) ($_POST['customer_address'] ?? ''));

        if ($customerName === '' || $customerPhone === '' || $customerAddress === '') {
            $error = 'Vui lòng nhập đủ họ tên, SĐT và địa chỉ.';
        } else {
            // Khách mua không đăng nhập: không gán user_id (có thể mở rộng sau)
            $userId = null;

            try {
                $pdo->beginTransaction();

                // Khóa dòng sản phẩm để tránh bán quá tồn kho khi nhiều request đồng thời
                foreach ($lines as $row) {
                    $stmt = $pdo->prepare('SELECT stock FROM products WHERE id = ? FOR UPDATE');
                    $stmt->execute([$row['id']]);
                    $st = $stmt->fetchColumn();
                    if ($st === false || (int) $st < $row['qty']) {
                        throw new RuntimeException('Sản phẩm "' . $row['name'] . '" không đủ tồn kho.');
                    }
                }

                $stmt = $pdo->prepare(
                    'INSERT INTO orders (user_id, customer_name, customer_phone, customer_address, total_amount, status)
                     VALUES (?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $userId,
                    $customerName,
                    $customerPhone,
                    $customerAddress,
                    $total,
                    'completed',
                ]);
                $orderId = (int) $pdo->lastInsertId();

                $insDetail = $pdo->prepare(
                    'INSERT INTO order_details (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)'
                );
                $updStock = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');

                foreach ($lines as $row) {
                    $insDetail->execute([$orderId, $row['id'], $row['qty'], $row['price']]);
                    $updStock->execute([$row['qty'], $row['id']]);
                }

                $pdo->commit();
                $_SESSION['cart'] = [];
                header('Location: orders.php?success=1');
                exit;
            } catch (Throwable $e) {
                $pdo->rollBack();
                $error = 'Thanh toán thất bại: ' . $e->getMessage();
            }
        }
    }
}

$pageTitle = 'Thanh toán';
require __DIR__ . '/includes/header.php';
?>

<h1 class="section-title h2 mb-4">Thanh <span>toán</span></h1>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger rounded-4 border-0 shadow-sm"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<?php if (empty($lines)): ?>
    <div class="alert alert-warning rounded-4 border-0 shadow-sm">Không có sản phẩm để thanh toán. <a href="cart.php" class="alert-link">Về giỏ hàng</a></div>
<?php else: ?>
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card app-card border-0">
                <div class="card-header rounded-top-4">Thông tin giao hàng</div>
                <div class="card-body">
                    <form method="post" novalidate>
                        <div class="mb-3">
                            <label class="form-label">Họ tên người nhận</label>
                            <input type="text" name="customer_name" class="form-control rounded-3" required maxlength="100"
                                   value="<?= htmlspecialchars($_POST['customer_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Số điện thoại</label>
                            <input type="text" name="customer_phone" class="form-control rounded-3" required maxlength="20"
                                   value="<?= htmlspecialchars($_POST['customer_phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Địa chỉ</label>
                            <textarea name="customer_address" class="form-control rounded-3" rows="3" required maxlength="255"><?= htmlspecialchars($_POST['customer_address'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 mt-2"><i class="bi bi-check2-circle me-2"></i>Xác nhận thanh toán</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card app-card border-0">
                <div class="card-header rounded-top-4">Đơn hàng của bạn</div>
                <ul class="list-group list-group-flush">
                    <?php foreach ($lines as $row): ?>
                        <?php
                        $iu = product_image_url($row['image'] ?? null, (int) $row['id'], (int) ($row['category_id'] ?? 0));
                        $iuEsc = htmlspecialchars($iu, ENT_QUOTES, 'UTF-8');
                        ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center gap-2 flex-wrap">
                            <div class="checkout-line">
                                <img src="<?= $iuEsc ?>" alt="" loading="lazy">
                                <span><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?> <span class="text-muted">× <?= (int) $row['qty'] ?></span></span>
                            </div>
                            <span class="fw-semibold"><?= number_format($row['qty'] * $row['price'], 0, ',', '.') ?> đ</span>
                        </li>
                    <?php endforeach; ?>
                    <li class="list-group-item d-flex justify-content-between fw-bold fs-5 text-primary">
                        <span>Tổng cộng</span>
                        <span><?= number_format($total, 0, ',', '.') ?> đ</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
