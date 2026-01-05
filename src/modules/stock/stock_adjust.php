<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
 header('Location: ../../login.php');
 exit;
}

// Kiểm tra method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 header('Location: ../../stock.php');
 exit;
}

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/model.php';

// Lấy dữ liệu từ form
$stock_id = (int)($_POST['stock_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 0);

// Validate
if ($stock_id <= 0) {
 $_SESSION['error'] = 'ID tồn kho không hợp lệ!';
 header('Location: ../../stock.php');
 exit;
}

if ($quantity < 0) {
 $_SESSION['error'] = 'Số lượng không được âm!';
 header('Location: ../../stock.php');
 exit;
}

// Kiểm tra tồn kho có tồn tại không
$stock = fw_stock_get_by_id($pdo, $stock_id);
if (!$stock) {
 $_SESSION['error'] = 'Không tìm thấy tồn kho!';
 header('Location: ../../stock.php');
 exit;
}

// Cập nhật số lượng
$result = fw_stock_update_quantity($pdo, $stock_id, $quantity);

if ($result['success']) {
 $_SESSION['success'] = 'Cập nhật tồn kho thành công!';
} else {
 $_SESSION['error'] = 'Lỗi: ' . ($result['error'] ?? 'Không thể cập nhật tồn kho');
}

// Redirect về trang danh sách
header('Location: ../../stock.php');
exit;
