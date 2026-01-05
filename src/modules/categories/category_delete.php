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
if (!can_delete('categories')) {
 $_SESSION['error'] = 'Bạn không có quyền xóa danh mục!';
 header('Location: ../../categories.php');
 exit;
}

// Lấy ID từ URL
$id = (int)($_GET['id'] ?? 0);

// Validate
if ($id <= 0) {
 $_SESSION['error'] = 'ID không hợp lệ!';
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

// Xóa khỏi database
$result = fw_categories_delete($pdo, $id);

if ($result['success']) {
 // Ghi log
 log_delete($pdo, 'categories', $id, "Xóa danh mục: {$category['name']}", ['name' => $category['name']]);

 $_SESSION['success'] = 'Xóa danh mục thành công!';
} else {
 $_SESSION['error'] = $result['error'] ?? 'Không thể xóa danh mục';
}

// Redirect về trang danh sách
header('Location: ../../categories.php');
exit;
