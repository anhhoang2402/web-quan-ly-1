<?php
/**
 * Hàm kiểm tra quản trị đã đăng nhập (dùng cho CRUD sản phẩm & dashboard).
 */
declare(strict_types=1);

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

/**
 * Chặn truy cập nếu chưa đăng nhập admin.
 */
function require_admin(): void
{
    if (!is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
