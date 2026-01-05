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
$id = (int)($_POST['id'] ?? 0);
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? ''); // Có thể để trống
$role = trim($_POST['role'] ?? '');

// Validate
if ($id <= 0) {
 $_SESSION['error'] = 'ID không hợp lệ!';
 header('Location: ../../users.php');
 exit;
}

if (empty($username)) {
 $_SESSION['error'] = 'Username không được để trống!';
 header('Location: ../../users.php');
 exit;
}

if (!empty($password) && strlen($password) < 6) {
 $_SESSION['error'] = 'Password phải có ít nhất 6 ký tự!';
 header('Location: ../../users.php');
 exit;
}

if (!in_array($role, ['admin', 'staff'])) {
 $_SESSION['error'] = 'Vai trò không hợp lệ!';
 header('Location: ../../users.php');
 exit;
}

// Kiểm tra user có tồn tại không
$user = fw_users_get_by_id($pdo, $id);
if (!$user) {
 $_SESSION['error'] = 'Không tìm thấy người dùng!';
 header('Location: ../../users.php');
 exit;
}

// Cập nhật database
$result = fw_users_update($pdo, $id, $username, $role, $password);

if ($result['success']) {
 // Ghi log
 $changes = ['username' => $username, 'role' => $role];
 if (!empty($password)) {
  $changes['password'] = '***đã thay đổi***';
 }
 log_update(
  $pdo,
  'users',
  $id,
  "Cập nhật người dùng: $username",
  ['username' => $user['username'], 'role' => $user['role']],
  $changes
 );

 $_SESSION['success'] = 'Cập nhật người dùng thành công!';
} else {
 $_SESSION['error'] = 'Lỗi: ' . ($result['error'] ?? 'Không thể cập nhật người dùng');
}

// Redirect về trang danh sách
header('Location: ../../users.php');
exit;
