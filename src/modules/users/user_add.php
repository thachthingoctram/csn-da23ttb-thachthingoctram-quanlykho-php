<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
 header('Location: ../../login.php');
 exit;
}

// Kiểm tra method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 header('Location: ../../users.php');
 exit;
}

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../includes/system_logger.php';
require_once __DIR__ . '/model.php';

// Kiểm tra quyền truy cập quản lý users
if (!can_access('users')) {
 $_SESSION['error'] = 'Bạn không có quyền quản lý người dùng!';
 header('Location: ../../users.php');
 exit;
}

// Lấy dữ liệu từ form
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$role = trim($_POST['role'] ?? '');

// Validate
if (empty($username)) {
 $_SESSION['error'] = 'Username không được để trống!';
 header('Location: ../../users.php');
 exit;
}

if (empty($password)) {
 $_SESSION['error'] = 'Password không được để trống!';
 header('Location: ../../users.php');
 exit;
}

if (strlen($password) < 6) {
 $_SESSION['error'] = 'Password phải có ít nhất 6 ký tự!';
 header('Location: ../../users.php');
 exit;
}

if (!in_array($role, ['admin', 'staff'])) {
 $_SESSION['error'] = 'Vai trò không hợp lệ!';
 header('Location: ../../users.php');
 exit;
}

// Thêm vào database
$result = fw_users_create($pdo, $username, $password, $role);

if ($result['success']) {
 // Ghi log
 log_create($pdo, 'users', $result['id'], "Thêm người dùng: $username", ['username' => $username, 'role' => $role]);

 $_SESSION['success'] = 'Thêm người dùng thành công!';
} else {
 $_SESSION['error'] = 'Lỗi: ' . ($result['error'] ?? 'Không thể thêm người dùng');
}

// Redirect về trang danh sách
header('Location: ../../users.php');
exit;
