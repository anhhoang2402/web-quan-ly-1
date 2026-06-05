<?php
/**
 * Bước 2: Kết nối CSDL bằng PDO (chống SQL Injection khi dùng prepared statements)
 * Sửa thông tin host/user/pass cho khớp môi trường của bạn.
 */

declare(strict_types=1);

$DB_HOST = '127.0.0.1';
$DB_NAME = 'quan_ly_ban_hang';
$DB_USER = 'root';
$DB_PASS = '';
$DB_CHARSET = 'utf8mb4';

$dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset={$DB_CHARSET}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    // Hiển thị lỗi đơn giản (production nên ghi log, không in chi tiết)
    exit('Không kết nối được CSDL. Kiểm tra config/db.php và MySQL.');
}
