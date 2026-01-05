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
 header('Location: ../../import_create.php');
 exit();
}

// Kiểm tra quyền tạo phiếu nhập
if (!can_create('import')) {
 $_SESSION['error'] = 'Bạn không có quyền tạo phiếu nhập!';
 header('Location: ../../import_create.php');
 exit();
}

// Get form data
$code = $_POST['code'] ?? '';
$supplier_id = $_POST['supplier_id'] ?? 0;
$warehouse_id = $_POST['warehouse_id'] ?? 0;
$details = $_POST['details'] ?? [];
$created_by = $_SESSION['user_id'];

// Validate
if (empty($code) || empty($supplier_id) || empty($warehouse_id) || empty($details)) {
 $_SESSION['error'] = 'Vui lòng điền đầy đủ thông tin!';
 header('Location: ../../import_create.php');
 exit();
}

// Validate details
foreach ($details as $detail) {
 if (empty($detail['product_id']) || empty($detail['quantity']) || !isset($detail['price'])) {
  $_SESSION['error'] = 'Thông tin sản phẩm không hợp lệ!';
  header('Location: ../../import_create.php');
  exit();
 }

 if ($detail['quantity'] <= 0 || $detail['price'] < 0) {
  $_SESSION['error'] = 'Số lượng và giá nhập phải lớn hơn 0!';
  header('Location: ../../import_create.php');
  exit();
 }
}

// Create import receipt
$result = fw_import_create($pdo, $code, $supplier_id, $warehouse_id, $created_by, $details);

if ($result['success']) {
 // Ghi log
 $total_quantity = array_sum(array_column($details, 'quantity'));
 log_import($pdo, $result['receipt_id'], "Tạo phiếu nhập: $code (Tổng: $total_quantity sản phẩm)", [
  'code' => $code,
  'supplier_id' => $supplier_id,
  'warehouse_id' => $warehouse_id,
  'total_items' => count($details),
  'total_quantity' => $total_quantity
 ]);

 $_SESSION['success'] = 'Tạo phiếu nhập thành công!';
 header('Location: ../../import_view.php?id=' . $result['receipt_id']);
} else {
 $_SESSION['error'] = $result['error'] ?? 'Có lỗi xảy ra khi tạo phiếu nhập!';
 header('Location: ../../import_create.php');
}
exit();
