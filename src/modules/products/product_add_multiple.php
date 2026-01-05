<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
 header('Location: ../../login.php');
 exit;
}

// Kiểm tra method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 header('Location: ../../products.php');
 exit;
}

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../includes/system_logger.php';
require_once __DIR__ . '/model.php';

// Kiểm tra quyền tạo sản phẩm
if (!can_create('products')) {
 $_SESSION['error'] = 'Bạn không có quyền tạo sản phẩm!';
 header('Location: ../../products.php');
 exit;
}

// Kiểm tra có dữ liệu products không
if (!isset($_POST['products']) || !is_array($_POST['products']) || count($_POST['products']) === 0) {
 $_SESSION['error'] = 'Không có dữ liệu sản phẩm!';
 header('Location: ../../products.php');
 exit;
}

$products = $_POST['products'];
$success_count = 0;
$error_count = 0;
$errors = [];

// Xử lý từng sản phẩm
foreach ($products as $index => $product) {
 // Lấy dữ liệu
 $code = trim($product['code'] ?? '');
 $name = trim($product['name'] ?? '');
 $category_id = (int)($product['category_id'] ?? 0);
 $price = (float)($product['price'] ?? 0);
 $size = mb_strtoupper(trim($product['size'] ?? ''), 'UTF-8');
 $color = mb_strtoupper(trim($product['color'] ?? ''), 'UTF-8');
 $description = trim($product['description'] ?? '');

 // Validate
 if (empty($code)) {
  $errors[] = "Dòng " . ($index + 1) . ": Mã sản phẩm không được để trống";
  $error_count++;
  continue;
 }

 if (empty($name)) {
  $errors[] = "Dòng " . ($index + 1) . ": Tên sản phẩm không được để trống";
  $error_count++;
  continue;
 }

 if ($category_id <= 0) {
  $errors[] = "Dòng " . ($index + 1) . ": Vui lòng chọn danh mục";
  $error_count++;
  continue;
 }

 if ($price <= 0) {
  $errors[] = "Dòng " . ($index + 1) . ": Giá sản phẩm phải lớn hơn 0";
  $error_count++;
  continue;
 }

 // Thêm vào database
 $data = [
  'code' => $code,
  'name' => $name,
  'category_id' => $category_id,
  'price' => $price,
  'size' => $size,
  'color' => $color,
  'description' => $description,
  'image' => null // Không hỗ trợ upload ảnh khi thêm nhiều
 ];

 $result = fw_products_create($pdo, $data);

 if ($result['success']) {
  // Ghi log
  log_create($pdo, 'products', $result['id'], "Thêm sản phẩm: $code - $name (từ import nhiều)", [
   'code' => $code,
   'name' => $name,
   'category_id' => $category_id,
   'price' => $price
  ]);

  $success_count++;
 } else {
  $error_msg = $result['error'] ?? 'Không thể thêm';
  // Kiểm tra nếu là lỗi trùng mã
  if (strpos($error_msg, 'Duplicate') !== false || strpos($error_msg, 'trùng') !== false) {
   $errors[] = "Dòng " . ($index + 1) . " (Mã: $code): Mã sản phẩm đã tồn tại";
  } else {
   $errors[] = "Dòng " . ($index + 1) . " (Mã: $code): " . $error_msg;
  }
  $error_count++;
 }
}

// Hiển thị kết quả
if ($success_count > 0 && $error_count === 0) {
 $_SESSION['success'] = "Thêm thành công $success_count sản phẩm!";
} elseif ($success_count > 0 && $error_count > 0) {
 $_SESSION['success'] = "Thêm thành công $success_count sản phẩm.";
 $_SESSION['error'] = "Có $error_count lỗi: " . implode('; ', array_slice($errors, 0, 3)) . ($error_count > 3 ? '...' : '');
} else {
 $_SESSION['error'] = "Không thể thêm sản phẩm. Lỗi: " . implode('; ', array_slice($errors, 0, 3)) . ($error_count > 3 ? '...' : '');
}

// Redirect về trang danh sách
header('Location: ../../products.php');
exit;
