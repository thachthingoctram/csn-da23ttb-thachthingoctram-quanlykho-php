<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
 header('Location: ../../login.php');
 exit;
}

// Kiểm tra method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 header('Location: ../../warehouses.php');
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

// Lấy dữ liệu từ form
$name = trim($_POST['name'] ?? '');
$address = trim($_POST['address'] ?? '');
$note = trim($_POST['note'] ?? '');

// Validate
if (empty($name)) {
 $_SESSION['error'] = 'Tên kho hàng không được để trống!';
 header('Location: ../../warehouses.php');
 exit;
}

// Chuẩn bị dữ liệu
$data = [
 'name' => $name,
 'address' => !empty($address) ? $address : null,
 'note' => !empty($note) ? $note : null,
];

// Thêm vào database
$result = fw_warehouses_create($pdo, $data);

if ($result['success']) {
 // Ghi log
 log_create($pdo, 'warehouses', $result['id'], "Thêm kho hàng: $name", ['name' => $name, 'address' => $address]);

 $_SESSION['success'] = 'Thêm kho hàng thành công!';
} else {
 $_SESSION['error'] = 'Lỗi: ' . ($result['error'] ?? 'Không thể thêm kho hàng');
}

// Redirect về trang danh sách
header('Location: ../../warehouses.php');
exit;
