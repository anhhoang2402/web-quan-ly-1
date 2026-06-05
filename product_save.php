<?php
/**
 * Xử lý lưu sản phẩm (thêm/sửa), upload ảnh vào thư mục uploads/
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: products.php');
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$categoryId = (int) ($_POST['category_id'] ?? 0);
$name = trim((string) ($_POST['name'] ?? ''));
$description = trim((string) ($_POST['description'] ?? ''));
$price = (float) ($_POST['price'] ?? 0);
$stock = (int) ($_POST['stock'] ?? 0);

if ($name === '' || $categoryId < 1 || $price < 0 || $stock < 0) {
    exit('Dữ liệu không hợp lệ.');
}

$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0775, true);
}

$imagePath = null;

// Giữ ảnh cũ khi sửa nếu không upload file mới
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT image FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    $imagePath = $row['image'] ?? null;
}

if (!empty($_FILES['image']['name']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES['image']['tmp_name']);
    $map = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];
    if (!isset($map[$mime])) {
        exit('Định dạng ảnh không được hỗ trợ.');
    }
    $ext = $map[$mime];
    $newName = 'sp_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $destFs = $uploadDir . DIRECTORY_SEPARATOR . $newName;
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $destFs)) {
        exit('Không lưu được file upload.');
    }
    // Đường dẫn tương đối để hiển thị trên web
    $imagePath = 'uploads/' . $newName;
}

if ($id > 0) {
    $sql = 'UPDATE products SET category_id = ?, name = ?, description = ?, price = ?, stock = ?';
    $params = [$categoryId, $name, $description, $price, $stock];
    if ($imagePath !== null) {
        $sql .= ', image = ?';
        $params[] = $imagePath;
    }
    $sql .= ' WHERE id = ?';
    $params[] = $id;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
} else {
    $stmt = $pdo->prepare(
        'INSERT INTO products (category_id, name, description, price, stock, image)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$categoryId, $name, $description, $price, $stock, $imagePath]);
}

header('Location: products.php');
exit;
