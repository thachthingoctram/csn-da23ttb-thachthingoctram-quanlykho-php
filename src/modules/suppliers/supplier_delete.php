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

// Kiểm tra quyền quản lý nhà cung cấp
if (!can_manage('suppliers')) {
 $_SESSION['error'] = 'Bạn không có quyền quản lý nhà cung cấp!';
 header('Location: ../../suppliers.php');
 exit;
}

// Lấy ID từ URL
$id = (int)($_GET['id'] ?? 0);

// Validate
if ($id <= 0) {
 $_SESSION['error'] = 'ID không hợp lệ!';
 header('Location: ../../suppliers.php');
 exit;
}

// Kiểm tra nhà cung cấp có tồn tại không
$supplier = fw_suppliers_get_by_id($pdo, $id);
if (!$supplier) {
 $_SESSION['error'] = 'Không tìm thấy nhà cung cấp!';
 header('Location: ../../suppliers.php');
 exit;
}

// Xóa khỏi database
$result = fw_suppliers_delete($pdo, $id);

if ($result['success']) {
 // Ghi log
 log_delete($pdo, 'suppliers', $id, "Xóa nhà cung cấp: {$supplier['name']}", ['name' => $supplier['name']]);

 $_SESSION['success'] = 'Xóa nhà cung cấp thành công!';
} else {
 $_SESSION['error'] = $result['error'] ?? 'Không thể xóa nhà cung cấp';
}

// Redirect về trang danh sách
header('Location: ../../suppliers.php');
exit;
