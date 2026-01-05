<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
 header('Location: ../../login.php');
 exit;
}

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../includes/system_logger.php';
require_once __DIR__ . '/model.php';

// Kiểm tra quyền
if (!can_delete('products')) {
 $_SESSION['error'] = 'Bạn không có quyền xóa sản phẩm!';
 header('Location: ../../products.php');
 exit;
}

// Lấy ID từ URL
$id = (int)($_GET['id'] ?? 0);

// Validate
if ($id <= 0) {
 $_SESSION['error'] = 'ID không hợp lệ!';
 header('Location: ../../products.php');
 exit;
}

// Kiểm tra sản phẩm có tồn tại không
$product = fw_products_get_by_id($pdo, $id);
if (!$product) {
 $_SESSION['error'] = 'Không tìm thấy sản phẩm!';
 header('Location: ../../products.php');
 exit;
}

// Xóa khỏi database
$result = fw_products_delete($pdo, $id);

if ($result['success']) {
 // Ghi log
 log_delete($pdo, 'products', $id, "Xóa sản phẩm: {$product['code']} - {$product['name']}", [
  'code' => $product['code'],
  'name' => $product['name'],
  'price' => $product['price']
 ]);

 // Xóa file ảnh nếu có
 if (!empty($product['image'])) {
  $image_path = __DIR__ . '/../../' . $product['image'];
  if (file_exists($image_path)) {
   unlink($image_path);
  }
 }
 $_SESSION['success'] = 'Xóa sản phẩm thành công!';
} else {
 $_SESSION['error'] = $result['error'] ?? 'Không thể xóa sản phẩm';
}

// Redirect về trang danh sách
header('Location: ../../products.php');
exit;
