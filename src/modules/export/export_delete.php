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
 header('Location: ../../export.php');
 exit();
}

// Kiểm tra quyền xóa phiếu xuất
if (!can_delete('export')) {
 $_SESSION['error'] = 'Bạn không có quyền xóa phiếu xuất!';
 header('Location: ../../export.php');
 exit();
}

// Get receipt ID
$id = $_POST['id'] ?? 0;

if (!$id) {
 $_SESSION['error'] = 'ID phiếu xuất không hợp lệ!';
 header('Location: ../../export.php');
 exit();
}

// Delete receipt
$result = fw_export_delete($pdo, $id);

if ($result['success']) {
 // Ghi log
 log_system_activity($pdo, 'delete', 'export', $id, "Xóa phiếu xuất ID: $id");

 $_SESSION['success'] = 'Xóa phiếu xuất thành công! Số lượng tồn kho đã được cập nhật.';
} else {
 $_SESSION['error'] = $result['error'] ?? 'Có lỗi xảy ra khi xóa phiếu xuất!';
}

header('Location: ../../export.php');
exit();
