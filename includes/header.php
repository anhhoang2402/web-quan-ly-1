<?php
/**
 * Phần đầu trang + Navbar Bootstrap 5 (giao diện tùy chỉnh theme.css)
 * Biến $pageTitle (tuỳ chọn) để đặt tiêu đề tab trình duyệt.
 */
declare(strict_types=1);
$pageTitle = $pageTitle ?? 'Quản lý bán hàng';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/theme.css" rel="stylesheet">
</head>
<body class="app-body d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark app-navbar mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <i class="bi bi-shop-window fs-4"></i>
            <span>Lumi<span class="fw-normal opacity-75">Store</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house-heart me-1"></i>Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link" href="products.php"><i class="bi bi-grid-3x3-gap me-1"></i>Sản phẩm</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php"><i class="bi bi-bag-check me-1"></i>Giỏ hàng</a></li>
                <li class="nav-item"><a class="nav-link" href="orders.php"><i class="bi bi-receipt me-1"></i>Đơn hàng</a></li>
                <?php if (!empty($_SESSION['admin_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="bi bi-graph-up-arrow me-1"></i>Thống kê</a></li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <?php if (!empty($_SESSION['admin_id'])): ?>
                    <li class="nav-item d-flex align-items-center">
                        <span class="navbar-text text-white me-3 small d-none d-md-inline">
                            <i class="bi bi-person-badge me-1"></i><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right me-1"></i>Đăng xuất</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php"><i class="bi bi-shield-lock me-1"></i>Quản trị</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container pb-5 flex-grow-1">
