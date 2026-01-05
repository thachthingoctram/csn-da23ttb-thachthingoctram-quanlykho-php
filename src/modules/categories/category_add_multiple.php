<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
 header('Location: ../../login.php');
 exit;
}

// Kiểm tra method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 header('Location: ../../categories.php');
 exit;
}

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../includes/system_logger.php';
require_once __DIR__ . '/model.php';

// Kiểm tra quyền tạo danh mục
if (!can_create('categories')) {
 $_SESSION['error'] = 'Bạn không có quyền tạo danh mục!';
 header('Location: ../../categories.php');
 exit;
}

// Lấy dữ liệu từ form
$categories = $_POST['categories'] ?? [];

// Validate có dữ liệu
if (empty($categories) || !is_array($categories)) {
 $_SESSION['error'] = 'Không có dữ liệu danh mục để thêm!';
 header('Location: ../../categories.php');
 exit;
}

// Khởi tạo biến đếm
$success_count = 0;
$error_count = 0;
$errors = [];

// Xử lý từng danh mục
foreach ($categories as $index => $category) {
 $row_number = $index + 1;
 $name = trim($category['name'] ?? '');

 // Validate name
 if (empty($name)) {
  $error_count++;
  $errors[] = "Dòng {$row_number}: Tên danh mục không được để trống";
  continue;
 }

 // Thêm vào database
 $result = fw_categories_create($pdo, $name);

 if ($result['success']) {
  // Ghi log
  log_create($pdo, 'categories', $result['id'], "Thêm danh mục: $name (từ import nhiều)", ['name' => $name]);

  $success_count++;
 } else {
  $error_count++;
  $error_msg = $result['error'] ?? 'Không thể thêm danh mục';

  // Kiểm tra lỗi trùng tên
  if (strpos($error_msg, 'Duplicate') !== false || strpos($error_msg, 'unique') !== false) {
   $errors[] = "Dòng {$row_number} (Tên: {$name}): Tên danh mục đã tồn tại";
  } else {
   $errors[] = "Dòng {$row_number} (Tên: {$name}): {$error_msg}";
  }
 }
}

// Tạo thông báo kết quả
if ($success_count > 0 && $error_count === 0) {
 $_SESSION['success'] = "Thêm thành công {$success_count} danh mục!";
} elseif ($success_count > 0 && $error_count > 0) {
 $error_preview = array_slice($errors, 0, 3);
 $error_text = implode('; ', $error_preview);
 if (count($errors) > 3) {
  $error_text .= '...';
 }
 $_SESSION['success'] = "Thêm thành công {$success_count} danh mục. Có {$error_count} lỗi: {$error_text}";
} else {
 $error_preview = array_slice($errors, 0, 3);
 $error_text = implode('; ', $error_preview);
 if (count($errors) > 3) {
  $error_text .= '...';
 }
 $_SESSION['error'] = "Không thể thêm danh mục. Lỗi: {$error_text}";
}

// Redirect về trang danh sách
header('Location: ../../categories.php');
exit;
