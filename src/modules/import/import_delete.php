<?php
session_start();
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../includes/system_logger.php';
require_once __DIR__ . '/model.php';

// Check login
if (!isset($_SESSION['user_id'])) {
 header('Location: ../../login.php');
 exit();
}

// Check POST data
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 header('Location: ../../import.php');
 exit();
}

// Kiểm tra quyền xóa phiếu nhập
if (!can_delete('import')) {
 $_SESSION['error'] = 'Bạn không có quyền xóa phiếu nhập!';
 header('Location: ../../import.php');
 exit();
}

// Get receipt ID
$id = $_POST['id'] ?? 0;

if (!$id) {
 $_SESSION['error'] = 'ID phiếu nhập không hợp lệ!';
 header('Location: ../../import.php');
 exit();
}

// Delete receipt
$result = fw_import_delete($pdo, $id);

if ($result['success']) {
 // Ghi log
 log_system_activity($pdo, 'delete', 'import', $id, "Xóa phiếu nhập ID: $id");

 $_SESSION['success'] = 'Xóa phiếu nhập thành công! Số lượng tồn kho đã được cập nhật.';
} else {
 $_SESSION['error'] = $result['error'] ?? 'Có lỗi xảy ra khi xóa phiếu nhập!';
}

header('Location: ../../import.php');
exit();
