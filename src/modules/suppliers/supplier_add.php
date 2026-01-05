<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
 header('Location: ../../login.php');
 exit;
}

// Kiểm tra method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 header('Location: ../../suppliers.php');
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

// Lấy dữ liệu từ form
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');
$note = trim($_POST['note'] ?? '');

// Validate
if (empty($name)) {
 $_SESSION['error'] = 'Tên nhà cung cấp không được để trống!';
 header('Location: ../../suppliers.php');
 exit;
}

// Validate email nếu có
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
 $_SESSION['error'] = 'Email không hợp lệ!';
 header('Location: ../../suppliers.php');
 exit;
}

// Chuẩn bị dữ liệu
$data = [
 'name' => $name,
 'phone' => !empty($phone) ? $phone : null,
 'email' => !empty($email) ? $email : null,
 'address' => !empty($address) ? $address : null,
 'note' => !empty($note) ? $note : null,
];

// Thêm vào database
$result = fw_suppliers_create($pdo, $data);

if ($result['success']) {
 // Ghi log
 log_create($pdo, 'suppliers', $result['id'], "Thêm nhà cung cấp: $name", ['name' => $name, 'phone' => $phone, 'email' => $email]);

 $_SESSION['success'] = 'Thêm nhà cung cấp thành công!';
} else {
 $_SESSION['error'] = 'Lỗi: ' . ($result['error'] ?? 'Không thể thêm nhà cung cấp');
}

// Redirect về trang danh sách
header('Location: ../../suppliers.php');
exit;
