<?php
// Export Receipts Model - Database operations

// Lấy tất cả phiếu xuất (kèm thông tin warehouse, user)
function fw_export_get_all(PDO $pdo): array
{
 try {
  $stmt = $pdo->query("
            SELECT er.*, 
                   wf.name as warehouse_from_name, 
                   wt.name as warehouse_to_name,
                   u.username as created_by_name
            FROM export_receipts er
            LEFT JOIN warehouses wf ON er.warehouse_from = wf.id
            LEFT JOIN warehouses wt ON er.warehouse_to = wt.id
            LEFT JOIN users u ON er.created_by = u.id
            ORDER BY er.created_at DESC
        ");
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log('fw_export_get_all error: ' . $e->getMessage());
  return [];
 }
}

// Lấy một phiếu xuất theo ID
function fw_export_get_by_id(PDO $pdo, int $id): ?array
{
 try {
  $stmt = $pdo->prepare("
            SELECT er.*, 
                   wf.name as warehouse_from_name, wf.address as warehouse_from_address,
                   wt.name as warehouse_to_name, wt.address as warehouse_to_address,
                   u.username as created_by_name
            FROM export_receipts er
            LEFT JOIN warehouses wf ON er.warehouse_from = wf.id
            LEFT JOIN warehouses wt ON er.warehouse_to = wt.id
            LEFT JOIN users u ON er.created_by = u.id
            WHERE er.id = :id
            LIMIT 1
        ");
  $stmt->execute([':id' => $id]);
  $result = $stmt->fetch(PDO::FETCH_ASSOC);
  return $result ?: null;
 } catch (PDOException $e) {
  error_log('fw_export_get_by_id error: ' . $e->getMessage());
  return null;
 }
}

// Lấy chi tiết sản phẩm trong phiếu xuất
function fw_export_get_details(PDO $pdo, int $receipt_id): array
{
 try {
  $stmt = $pdo->prepare("
            SELECT ed.*, 
                   p.code as product_code, p.name as product_name, 
                   p.size, p.color,
                   c.name as category_name
            FROM export_details ed
            LEFT JOIN products p ON ed.product_id = p.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE ed.receipt_id = :receipt_id
            ORDER BY ed.id
        ");
  $stmt->execute([':receipt_id' => $receipt_id]);
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log('fw_export_get_details error: ' . $e->getMessage());
  return [];
 }
}

// Tạo phiếu xuất mới
function fw_export_create(PDO $pdo, string $code, string $type, int $warehouse_from, ?int $warehouse_to, int $created_by, array $details): array
{
 try {
  $pdo->beginTransaction();

  // 1. Kiểm tra tồn kho trước khi xuất
  foreach ($details as $detail) {
   $stock = fw_export_get_stock($pdo, $detail['product_id'], $warehouse_from);
   if ($stock < $detail['quantity']) {
    $pdo->rollBack();
    return ['success' => false, 'error' => 'Số lượng tồn kho không đủ cho sản phẩm ID: ' . $detail['product_id']];
   }
  }

  // 2. Thêm phiếu xuất
  $stmt = $pdo->prepare("
            INSERT INTO export_receipts (code, type, warehouse_from, warehouse_to, created_by, created_at)
            VALUES (:code, :type, :warehouse_from, :warehouse_to, :created_by, NOW())
        ");
  $stmt->execute([
   ':code' => $code,
   ':type' => $type,
   ':warehouse_from' => $warehouse_from,
   ':warehouse_to' => $warehouse_to,
   ':created_by' => $created_by
  ]);
  $receipt_id = $pdo->lastInsertId();

  // 3. Thêm chi tiết và cập nhật tồn kho
  $stmt_detail = $pdo->prepare("
            INSERT INTO export_details (receipt_id, product_id, quantity, price)
            VALUES (:receipt_id, :product_id, :quantity, :price)
        ");

  $stmt_stock_decrease = $pdo->prepare("
            UPDATE stock 
            SET quantity = quantity - :quantity
            WHERE product_id = :product_id AND warehouse_id = :warehouse_id
        ");

  $stmt_stock_increase = $pdo->prepare("
            INSERT INTO stock (product_id, warehouse_id, quantity)
            VALUES (:product_id, :warehouse_id, :quantity)
            ON DUPLICATE KEY UPDATE quantity = quantity + :quantity
        ");

  $stmt_log = $pdo->prepare("
            INSERT INTO inventory_log (product_id, warehouse_id, change_type, quantity, receipt_code, created_by, created_at)
            VALUES (:product_id, :warehouse_id, :change_type, :quantity, :receipt_code, :created_by, NOW())
        ");

  foreach ($details as $detail) {
   // Thêm chi tiết
   $stmt_detail->execute([
    ':receipt_id' => $receipt_id,
    ':product_id' => $detail['product_id'],
    ':quantity' => $detail['quantity'],
    ':price' => $detail['price']
   ]);

   // Trừ tồn kho từ kho xuất
   $stmt_stock_decrease->execute([
    ':product_id' => $detail['product_id'],
    ':warehouse_id' => $warehouse_from,
    ':quantity' => $detail['quantity']
   ]);

   // Ghi log xuất kho
   $stmt_log->execute([
    ':product_id' => $detail['product_id'],
    ':warehouse_id' => $warehouse_from,
    ':change_type' => 'export',
    ':quantity' => -$detail['quantity'],
    ':receipt_code' => $code,
    ':created_by' => $created_by
   ]);

   // Nếu là chuyển kho, cộng vào kho nhận
   if ($type === 'transfer' && $warehouse_to) {
    $stmt_stock_increase->execute([
     ':product_id' => $detail['product_id'],
     ':warehouse_id' => $warehouse_to,
     ':quantity' => $detail['quantity']
    ]);

    // Ghi log nhập kho đích
    $stmt_log->execute([
     ':product_id' => $detail['product_id'],
     ':warehouse_id' => $warehouse_to,
     ':change_type' => 'import',
     ':quantity' => $detail['quantity'],
     ':receipt_code' => $code,
     ':created_by' => $created_by
    ]);
   }
  }

  $pdo->commit();
  return ['success' => true, 'receipt_id' => $receipt_id];
 } catch (PDOException $e) {
  $pdo->rollBack();
  error_log('fw_export_create error: ' . $e->getMessage());
  return ['success' => false, 'error' => $e->getMessage()];
 }
}

// Xóa phiếu xuất (hoàn trả số lượng tồn kho)
function fw_export_delete(PDO $pdo, int $id): array
{
 try {
  $pdo->beginTransaction();

  // Lấy thông tin phiếu xuất
  $receipt = fw_export_get_by_id($pdo, $id);
  if (!$receipt) {
   $pdo->rollBack();
   return ['success' => false, 'error' => 'Không tìm thấy phiếu xuất'];
  }

  // Lấy chi tiết để hoàn trả tồn kho
  $details = fw_export_get_details($pdo, $id);

  $stmt_stock_increase = $pdo->prepare("
            INSERT INTO stock (product_id, warehouse_id, quantity)
            VALUES (:product_id, :warehouse_id, :quantity)
            ON DUPLICATE KEY UPDATE quantity = quantity + :quantity
        ");

  $stmt_stock_decrease = $pdo->prepare("
            UPDATE stock 
            SET quantity = quantity - :quantity
            WHERE product_id = :product_id AND warehouse_id = :warehouse_id
        ");

  foreach ($details as $detail) {
   // Hoàn trả vào kho xuất
   $stmt_stock_increase->execute([
    ':product_id' => $detail['product_id'],
    ':warehouse_id' => $receipt['warehouse_from'],
    ':quantity' => $detail['quantity']
   ]);

   // Nếu là chuyển kho, trừ khỏi kho nhận
   if ($receipt['type'] === 'transfer' && $receipt['warehouse_to']) {
    $stmt_stock_decrease->execute([
     ':product_id' => $detail['product_id'],
     ':warehouse_id' => $receipt['warehouse_to'],
     ':quantity' => $detail['quantity']
    ]);
   }
  }

  // Xóa phiếu xuất (CASCADE sẽ xóa chi tiết)
  $stmt = $pdo->prepare("DELETE FROM export_receipts WHERE id = :id");
  $stmt->execute([':id' => $id]);

  $pdo->commit();
  return ['success' => true];
 } catch (PDOException $e) {
  $pdo->rollBack();
  error_log('fw_export_delete error: ' . $e->getMessage());
  return ['success' => false, 'error' => $e->getMessage()];
 }
}

// Tạo mã phiếu xuất tự động
function fw_export_generate_code(PDO $pdo): string
{
 try {
  $prefix = 'XK'; // Xuất Kho
  $date = date('ymd'); // YYMMDD

  // Tìm số thứ tự lớn nhất trong ngày
  $stmt = $pdo->prepare("
            SELECT code FROM export_receipts 
            WHERE code LIKE :pattern 
            ORDER BY code DESC 
            LIMIT 1
        ");
  $stmt->execute([':pattern' => $prefix . $date . '%']);
  $last_code = $stmt->fetchColumn();

  if ($last_code) {
   $last_number = (int)substr($last_code, -3);
   $new_number = $last_number + 1;
  } else {
   $new_number = 1;
  }

  return $prefix . $date . str_pad($new_number, 3, '0', STR_PAD_LEFT);
 } catch (PDOException $e) {
  error_log('fw_export_generate_code error: ' . $e->getMessage());
  return $prefix . $date . '001';
 }
}

// Lấy số lượng tồn kho hiện tại
function fw_export_get_stock(PDO $pdo, int $product_id, int $warehouse_id): int
{
 try {
  $stmt = $pdo->prepare("
            SELECT quantity FROM stock 
            WHERE product_id = :product_id AND warehouse_id = :warehouse_id
            LIMIT 1
        ");
  $stmt->execute([
   ':product_id' => $product_id,
   ':warehouse_id' => $warehouse_id
  ]);
  $result = $stmt->fetchColumn();
  return $result ? (int)$result : 0;
 } catch (PDOException $e) {
  error_log('fw_export_get_stock error: ' . $e->getMessage());
  return 0;
 }
}
