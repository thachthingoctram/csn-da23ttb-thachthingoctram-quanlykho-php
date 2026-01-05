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

// Kiểm tra quyền
if (!can_update('products')) {
 $_SESSION['error'] = 'Bạn không có quyền cập nhật sản phẩm!';
 header('Location: ../../products.php');
 exit;
}

// Lấy dữ liệu từ form
$id = (int)($_POST['id'] ?? 0);
$code = trim($_POST['code'] ?? '');
$name = trim($_POST['name'] ?? '');
$category_id = (int)($_POST['category_id'] ?? 0);
$price = (float)($_POST['price'] ?? 0);
$size = mb_strtoupper(trim($_POST['size'] ?? ''), 'UTF-8'); // Chuyển in hoa (hỗ trợ tiếng Việt)
$color = mb_strtoupper(trim($_POST['color'] ?? ''), 'UTF-8'); // Chuyển in hoa (hỗ trợ tiếng Việt)
$description = trim($_POST['description'] ?? '');
$current_image = trim($_POST['current_image'] ?? ''); // Ảnh hiện tại

// Validate
if ($id <= 0) {
 $_SESSION['error'] = 'ID không hợp lệ!';
 header('Location: ../../products.php');
 exit;
}

if (empty($code)) {
 $_SESSION['error'] = 'Mã sản phẩm không được để trống!';
 header('Location: ../../products.php');
 exit;
}

if (empty($name)) {
 $_SESSION['error'] = 'Tên sản phẩm không được để trống!';
 header('Location: ../../products.php');
 exit;
}

if ($category_id <= 0) {
 $_SESSION['error'] = 'Vui lòng chọn danh mục!';
 header('Location: ../../products.php');
 exit;
}

if ($price <= 0) {
 $_SESSION['error'] = 'Giá sản phẩm phải lớn hơn 0!';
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

// Xử lý upload ảnh mới (nếu có)
$image_path = $current_image; // Giữ ảnh cũ mặc định
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
 $file = $_FILES['image'];
 $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
 $max_size = 2 * 1024 * 1024; // 2MB

 // Kiểm tra loại file
 if (!in_array($file['type'], $allowed_types)) {
  $_SESSION['error'] = 'Chỉ chấp nhận file JPG, PNG, WEBP!';
  header('Location: ../../products.php');
  exit;
 }

 // Kiểm tra kích thước
 if ($file['size'] > $max_size) {
  $_SESSION['error'] = 'Kích thước file không được vượt quá 2MB!';
  header('Location: ../../products.php');
  exit;
 }

 // Tạo tên file mới
 $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
 $new_filename = 'product_' . time() . '_' . uniqid() . '.' . $ext;
 $upload_dir = __DIR__ . '/../../assets/upload/';
 $upload_path = $upload_dir . $new_filename;

 // Upload file
 if (move_uploaded_file($file['tmp_name'], $upload_path)) {
  // Xóa ảnh cũ nếu có
  if ($current_image && file_exists(__DIR__ . '/../../' . $current_image)) {
   unlink(__DIR__ . '/../../' . $current_image);
  }
  $image_path = 'assets/upload/' . $new_filename;
 } else {
  $_SESSION['error'] = 'Lỗi khi upload ảnh!';
  header('Location: ../../products.php');
  exit;
 }
}

// Cập nhật database
$data = [
 'code' => $code,
 'name' => $name,
 'category_id' => $category_id,
 'price' => $price,
 'size' => $size,
 'color' => $color,
 'description' => $description,
 'image' => $image_path
];

$result = fw_products_update($pdo, $id, $data);

if ($result['success']) {
 // Ghi log
 log_update($pdo, 'products', $id, "Cập nhật sản phẩm: $code - $name", [
  'code' => $product['code'],
  'name' => $product['name'],
  'price' => $product['price'],
  'size' => $product['size'],
  'color' => $product['color']
 ], [
  'code' => $code,
  'name' => $name,
  'price' => $price,
  'size' => $size,
  'color' => $color
 ]);

 $_SESSION['success'] = 'Cập nhật sản phẩm thành công!';
} else {
 $_SESSION['error'] = 'Lỗi: ' . ($result['error'] ?? 'Không thể cập nhật sản phẩm');
}

// Redirect về trang danh sách
header('Location: ../../products.php');
exit;
