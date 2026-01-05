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
$id = (int)($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$address = trim($_POST['address'] ?? '');
$note = trim($_POST['note'] ?? '');

// Validate
if ($id <= 0) {
 $_SESSION['error'] = 'ID không hợp lệ!';
 header('Location: ../../warehouses.php');
 exit;
}

if (empty($name)) {
 $_SESSION['error'] = 'Tên kho hàng không được để trống!';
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

// Chuẩn bị dữ liệu
$data = [
 'name' => $name,
 'address' => !empty($address) ? $address : null,
 'note' => !empty($note) ? $note : null,
];

// Cập nhật database
$result = fw_warehouses_update($pdo, $id, $data);

if ($result['success']) {
 // Ghi log
 log_update(
  $pdo,
  'warehouses',
  $id,
  "Cập nhật kho hàng: $name",
  ['name' => $warehouse['name'], 'address' => $warehouse['address']],
  ['name' => $name, 'address' => $address]
 );

 $_SESSION['success'] = 'Cập nhật kho hàng thành công!';
} else {
 $_SESSION['error'] = 'Lỗi: ' . ($result['error'] ?? 'Không thể cập nhật kho hàng');
}

// Redirect về trang danh sách
header('Location: ../../warehouses.php');
exit;
