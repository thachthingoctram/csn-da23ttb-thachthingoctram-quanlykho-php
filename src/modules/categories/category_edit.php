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

// Kiểm tra quyền
if (!can_update('categories')) {
 $_SESSION['error'] = 'Bạn không có quyền cập nhật danh mục!';
 header('Location: ../../categories.php');
 exit;
}

// Lấy dữ liệu từ form
$id = (int)($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');

// Validate
if ($id <= 0) {
 $_SESSION['error'] = 'ID không hợp lệ!';
 header('Location: ../../categories.php');
 exit;
}

if (empty($name)) {
 $_SESSION['error'] = 'Tên danh mục không được để trống!';
 header('Location: ../../categories.php');
 exit;
}

// Kiểm tra danh mục có tồn tại không
$category = fw_categories_get_by_id($pdo, $id);
if (!$category) {
 $_SESSION['error'] = 'Không tìm thấy danh mục!';
 header('Location: ../../categories.php');
 exit;
}

// Cập nhật database
$result = fw_categories_update($pdo, $id, $name);

if ($result['success']) {
 // Ghi log
 log_update(
  $pdo,
  'categories',
  $id,
  "Cập nhật danh mục ID $id",
  ['name' => $category['name']],
  ['name' => $name]
 );

 $_SESSION['success'] = 'Cập nhật danh mục thành công!';
} else {
 $_SESSION['error'] = 'Lỗi: ' . ($result['error'] ?? 'Không thể cập nhật danh mục');
}

// Redirect về trang danh sách
header('Location: ../../categories.php');
exit;
