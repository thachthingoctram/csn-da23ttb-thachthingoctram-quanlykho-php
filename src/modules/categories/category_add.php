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
if (!can_create('categories')) {
 $_SESSION['error'] = 'Bạn không có quyền tạo danh mục!';
 header('Location: ../../categories.php');
 exit;
}

// Lấy dữ liệu từ form
$name = trim($_POST['name'] ?? '');

// Validate
if (empty($name)) {
 $_SESSION['error'] = 'Tên danh mục không được để trống!';
 header('Location: ../../categories.php');
 exit;
}

// Thêm vào database
$result = fw_categories_create($pdo, $name);

if ($result['success']) {
 // Ghi log
 log_create($pdo, 'categories', $result['id'], "Thêm danh mục: $name", ['name' => $name]);

 $_SESSION['success'] = 'Thêm danh mục thành công!';
} else {
 $_SESSION['error'] = 'Lỗi: ' . ($result['error'] ?? 'Không thể thêm danh mục');
}

// Redirect về trang danh sách
header('Location: ../../categories.php');
exit;
