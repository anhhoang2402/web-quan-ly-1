<?php
/**
 * Đăng nhập quản trị (bảng users)
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$error = '';

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Vui lòng nhập đủ tên đăng nhập và mật khẩu.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password_hash, full_name FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['admin_id'] = (int) $user['id'];
            $_SESSION['admin_name'] = $user['full_name'];
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Sai tên đăng nhập hoặc mật khẩu.';
    }
}

$pageTitle = 'Đăng nhập quản trị — LumiStore';
require __DIR__ . '/includes/header.php';
?>

<div class="row g-4 align-items-stretch justify-content-center">
    <div class="col-lg-5 d-none d-lg-block">
        <div class="hero-panel h-100 p-5 d-flex flex-column justify-content-center">
            <div class="hero-inner">
                <h2 class="hero-title h3 mb-3">Khu vực quản trị</h2>
                <p class="text-white-50 mb-0">CRUD sản phẩm, upload ảnh và xem thống kê doanh thu — chỉ dành cho tài khoản được cấp.</p>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card app-card border-0 h-100">
            <div class="card-body p-4 p-md-5">
                <h1 class="section-title h3 mb-2">Đăng nhập</h1>
                <p class="small text-muted mb-4">Tài khoản mẫu (sau khi import SQL): <strong>admin</strong> / <strong>password</strong></p>
                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger rounded-4 border-0"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <form method="post" novalidate>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên đăng nhập</label>
                        <input type="text" name="username" class="form-control form-control-lg rounded-3" required autocomplete="username">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Mật khẩu</label>
                        <input type="password" name="password" class="form-control form-control-lg rounded-3" required autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill py-2 shadow">
                        <i class="bi bi-shield-lock me-2"></i>Đăng nhập
                    </button>
                </form>
                <p class="small text-muted mt-4 mb-0"><a href="index.php" class="link-secondary"><i class="bi bi-arrow-left me-1"></i>Về trang chủ</a></p>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
