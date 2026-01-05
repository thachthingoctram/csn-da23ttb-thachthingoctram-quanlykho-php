<?php
session_start();
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/model.php';

// Check login
if (!isset($_SESSION['user_id'])) {
 echo json_encode(['stock' => 0, 'import_price' => 0]);
 exit();
}

$product_id = $_POST['product_id'] ?? 0;
$warehouse_id = $_POST['warehouse_id'] ?? 0;

$stock = fw_export_get_stock($pdo, $product_id, $warehouse_id);

// Lấy giá nhập gần nhất từ import_details
$import_price = 0;
try {
 $stmt = $pdo->prepare("
  SELECT id.price
  FROM import_details id
  INNER JOIN import_receipts ir ON id.receipt_id = ir.id
  WHERE id.product_id = :product_id 
    AND ir.warehouse_id = :warehouse_id
  ORDER BY ir.created_at DESC, id.id DESC
  LIMIT 1
 ");
 $stmt->execute([
  ':product_id' => $product_id,
  ':warehouse_id' => $warehouse_id
 ]);
 $result = $stmt->fetchColumn();
 if ($result !== false) {
  $import_price = (float)$result;
 }
} catch (PDOException $e) {
 error_log('Get import_price error: ' . $e->getMessage());
}

echo json_encode(['stock' => $stock, 'import_price' => $import_price]);
