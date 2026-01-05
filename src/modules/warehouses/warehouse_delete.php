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

// Kiểm tra quyền quản lý kho hàng
if (!can_manage('warehouses')) {
 $_SESSION['error'] = 'Bạn không có quyền quản lý kho hàng!';
 header('Location: ../../warehouses.php');
 exit;
}

// Lấy ID từ URL
$id = (int)($_GET['id'] ?? 0);

// Validate
if ($id <= 0) {
 $_SESSION['error'] = 'ID không hợp lệ!';
 header('Location: ../../warehouses.php');
 exit;
}

// Kiểm tra kho hàng có tồn tại không
$warehouse = fw_warehouses_get_by_id($pdo, $id);
if (!$warehouse) {
 $_SESSION['error'] = 'Không tìm thấy kho hàng!';
 header('Location: ../../warehouses.php');
 exit;
}

// Xóa khỏi database
$result = fw_warehouses_delete($pdo, $id);

if ($result['success']) {
 // Ghi log
 log_delete($pdo, 'warehouses', $id, "Xóa kho hàng: {$warehouse['name']}", ['name' => $warehouse['name']]);

 $_SESSION['success'] = 'Xóa kho hàng thành công!';
} else {
 $_SESSION['error'] = $result['error'] ?? 'Không thể xóa kho hàng';
}

// Redirect về trang danh sách
header('Location: ../../warehouses.php');
exit;
