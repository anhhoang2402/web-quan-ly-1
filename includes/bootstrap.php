<?php
/**
 * Khởi tạo session và nạp kết nối PDO dùng chung cho mọi trang.
 */
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/product_image.php';
