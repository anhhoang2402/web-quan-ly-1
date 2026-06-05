<?php
/**
 * Ảnh sản phẩm: ưu tiên file upload / URL trong CSDL; nếu trống hoặc file thiếu thì dùng ảnh minh họa đẹp (Unsplash).
 */
declare(strict_types=1);

/**
 * @param string|null $stored Giá trị cột image (đường dẫn tương đối hoặc URL)
 * @param int $productId   Dùng để chọn ảnh mẫu khác nhau giữa các SP
 * @param int $categoryId  Gợi ý tone ảnh theo danh mục
 */
function product_image_url(?string $stored, int $productId, int $categoryId = 0): string
{
    $stored = $stored !== null ? trim($stored) : '';

    if ($stored !== '') {
        if (preg_match('#^https?://#i', $stored)) {
            return $stored;
        }
        $safe = str_replace(['..', '\\'], ['', '/'], $stored);
        $local = dirname(__DIR__) . '/' . ltrim($safe, '/');
        if (is_file($local)) {
            return $safe;
        }
    }

    // Bộ ảnh minh họa chất lượng cao (Unsplash — chỉ dùng khi chưa có ảnh upload)
    $byCategory = [
        1 => [
            'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&w=900&q=80',
        ],
        2 => [
            'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=900&q=80',
        ],
        3 => [
            'https://images.unsplash.com/photo-1517842645767-c961b42f5e51?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=900&q=80',
        ],
    ];

    $pool = $byCategory[$categoryId] ?? [
        'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1560393464-5c69a73c5770?auto=format&fit=crop&w=900&q=80',
    ];

    $i = abs(($productId * 7 + $categoryId * 3) % count($pool));
    return $pool[$i];
}
