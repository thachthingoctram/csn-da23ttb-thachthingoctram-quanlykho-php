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
 header('Location: ../../export_create.php');
 exit();
}

// Kiểm tra quyền tạo phiếu xuất
if (!can_create('export')) {
 $_SESSION['error'] = 'Bạn không có quyền tạo phiếu xuất!';
 header('Location: ../../export_create.php');
 exit();
}

// Get form data
$code = $_POST['code'] ?? '';
$type = $_POST['type'] ?? '';
$warehouse_from = $_POST['warehouse_from'] ?? 0;
$warehouse_to = !empty($_POST['warehouse_to']) ? (int)$_POST['warehouse_to'] : null;
$details = $_POST['details'] ?? [];
$created_by = $_SESSION['user_id'];

// Validate
if (empty($code) || empty($type) || empty($warehouse_from) || empty($details)) {
 $_SESSION['error'] = 'Vui lòng điền đầy đủ thông tin!';
 header('Location: ../../export_create.php');
 exit();
}

// Convert warehouse_from to int
$warehouse_from = (int)$warehouse_from;

// Validate type
if (!in_array($type, ['sale', 'transfer'])) {
 $_SESSION['error'] = 'Loại xuất không hợp lệ!';
 header('Location: ../../export_create.php');
 exit();
}

// Validate warehouse_to for transfer
if ($type === 'transfer') {
 if (!$warehouse_to || $warehouse_to <= 0) {
  $_SESSION['error'] = 'Vui lòng chọn kho nhận khi chuyển kho!';
  header('Location: ../../export_create.php');
  exit();
 }

 if ($warehouse_from == $warehouse_to) {
  $_SESSION['error'] = 'Kho xuất và kho nhận phải khác nhau!';
  header('Location: ../../export_create.php');
  exit();
 }
} else {
 // Đảm bảo warehouse_to là NULL cho sale
 $warehouse_to = null;
}

// Validate details
foreach ($details as $detail) {
 if (empty($detail['product_id']) || empty($detail['quantity']) || !isset($detail['price'])) {
  $_SESSION['error'] = 'Thông tin sản phẩm không hợp lệ!';
  header('Location: ../../export_create.php');
  exit();
 }

 if ($detail['quantity'] <= 0 || $detail['price'] < 0) {
  $_SESSION['error'] = 'Số lượng và giá xuất phải lớn hơn 0!';
  header('Location: ../../export_create.php');
  exit();
 }
}

// Create export receipt
$result = fw_export_create($pdo, $code, $type, $warehouse_from, $warehouse_to, $created_by, $details);

if ($result['success']) {
 // Ghi log
 $total_quantity = array_sum(array_column($details, 'quantity'));
 $type_text = $type === 'sale' ? 'Bán hàng' : 'Chuyển kho';
 log_export($pdo, $result['receipt_id'], "Tạo phiếu xuất: $code - $type_text (Tổng: $total_quantity sản phẩm)", [
  'code' => $code,
  'type' => $type,
  'warehouse_from' => $warehouse_from,
  'warehouse_to' => $warehouse_to,
  'total_items' => count($details),
  'total_quantity' => $total_quantity
 ]);

 $_SESSION['success'] = 'Tạo phiếu xuất thành công!';
 header('Location: ../../export_view.php?id=' . $result['receipt_id']);
} else {
 $_SESSION['error'] = $result['error'] ?? 'Có lỗi xảy ra khi tạo phiếu xuất!';
 header('Location: ../../export_create.php');
}
exit();
