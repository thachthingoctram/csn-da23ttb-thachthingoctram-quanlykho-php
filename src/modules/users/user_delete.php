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

// Kiểm tra quyền truy cập quản lý users
if (!can_access('users')) {
 $_SESSION['error'] = 'Bạn không có quyền quản lý người dùng!';
 header('Location: ../../users.php');
 exit;
}

// Lấy ID từ URL
$id = (int)($_GET['id'] ?? 0);

// Validate
if ($id <= 0) {
 $_SESSION['error'] = 'ID không hợp lệ!';
 header('Location: ../../users.php');
 exit;
}

// Không cho xóa chính mình
if ($id == $_SESSION['user_id']) {
 $_SESSION['error'] = 'Không thể xóa tài khoản của chính bạn!';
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

// Xóa khỏi database
$result = fw_users_delete($pdo, $id);

if ($result['success']) {
 // Ghi log
 log_delete($pdo, 'users', $id, "Xóa người dùng: {$user['username']}", ['username' => $user['username'], 'role' => $user['role']]);

 $_SESSION['success'] = 'Xóa người dùng thành công!';
} else {
 $_SESSION['error'] = $result['error'] ?? 'Không thể xóa người dùng';
}

// Redirect về trang danh sách
header('Location: ../../users.php');
exit;
