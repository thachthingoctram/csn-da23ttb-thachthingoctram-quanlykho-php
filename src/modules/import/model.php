<?php
// Import Receipts Model - Database operations

// Lấy tất cả phiếu nhập (kèm thông tin supplier, warehouse, user)
function fw_import_get_all(PDO $pdo): array
{
 try {
  $stmt = $pdo->query("
            SELECT ir.*, 
                   s.name as supplier_name, 
                   w.name as warehouse_name,
                   u.username as created_by_name
            FROM import_receipts ir
            LEFT JOIN suppliers s ON ir.supplier_id = s.id
            LEFT JOIN warehouses w ON ir.warehouse_id = w.id
            LEFT JOIN users u ON ir.created_by = u.id
            ORDER BY ir.created_at DESC
        ");
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log('fw_import_get_all error: ' . $e->getMessage());
  return [];
 }
}

// Lấy một phiếu nhập theo ID
function fw_import_get_by_id(PDO $pdo, int $id): ?array
{
 try {
  $stmt = $pdo->prepare("
            SELECT ir.*, 
                   s.name as supplier_name, s.phone as supplier_phone, s.address as supplier_address,
                   w.name as warehouse_name,
                   u.username as created_by_name
            FROM import_receipts ir
            LEFT JOIN suppliers s ON ir.supplier_id = s.id
            LEFT JOIN warehouses w ON ir.warehouse_id = w.id
            LEFT JOIN users u ON ir.created_by = u.id
            WHERE ir.id = :id
            LIMIT 1
        ");
  $stmt->execute([':id' => $id]);
  $result = $stmt->fetch(PDO::FETCH_ASSOC);
  return $result ?: null;
 } catch (PDOException $e) {
  error_log('fw_import_get_by_id error: ' . $e->getMessage());
  return null;
 }
}

// Lấy chi tiết sản phẩm trong phiếu nhập
function fw_import_get_details(PDO $pdo, int $receipt_id): array
{
 try {
  $stmt = $pdo->prepare("
            SELECT id.*, 
                   p.code as product_code, p.name as product_name, 
                   p.size, p.color,
                   c.name as category_name
            FROM import_details id
            LEFT JOIN products p ON id.product_id = p.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE id.receipt_id = :receipt_id
            ORDER BY id.id
        ");
  $stmt->execute([':receipt_id' => $receipt_id]);
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log('fw_import_get_details error: ' . $e->getMessage());
  return [];
 }
}

// Tạo phiếu nhập mới
function fw_import_create(PDO $pdo, string $code, int $supplier_id, int $warehouse_id, int $created_by, array $details): array
{
 try {
  $pdo->beginTransaction();

  // 1. Thêm phiếu nhập
  $stmt = $pdo->prepare("
            INSERT INTO import_receipts (code, supplier_id, warehouse_id, created_by, created_at)
            VALUES (:code, :supplier_id, :warehouse_id, :created_by, NOW())
        ");
  $stmt->execute([
   ':code' => $code,
   ':supplier_id' => $supplier_id,
   ':warehouse_id' => $warehouse_id,
   ':created_by' => $created_by
  ]);
  $receipt_id = $pdo->lastInsertId();

  // 2. Thêm chi tiết và cập nhật tồn kho
  $stmt_detail = $pdo->prepare("
            INSERT INTO import_details (receipt_id, product_id, quantity, price)
            VALUES (:receipt_id, :product_id, :quantity, :price)
        ");

  $stmt_stock = $pdo->prepare("
            INSERT INTO stock (product_id, warehouse_id, quantity)
            VALUES (:product_id, :warehouse_id, :quantity)
            ON DUPLICATE KEY UPDATE quantity = quantity + :quantity
        ");

  $stmt_log = $pdo->prepare("
            INSERT INTO inventory_log (product_id, warehouse_id, change_type, quantity, receipt_code, created_by, created_at)
            VALUES (:product_id, :warehouse_id, 'import', :quantity, :receipt_code, :created_by, NOW())
        ");

  foreach ($details as $detail) {
   // Thêm chi tiết
   $stmt_detail->execute([
    ':receipt_id' => $receipt_id,
    ':product_id' => $detail['product_id'],
    ':quantity' => $detail['quantity'],
    ':price' => $detail['price']
   ]);

   // Cập nhật tồn kho
   $stmt_stock->execute([
    ':product_id' => $detail['product_id'],
    ':warehouse_id' => $warehouse_id,
    ':quantity' => $detail['quantity']
   ]);

   // Ghi log
   $stmt_log->execute([
    ':product_id' => $detail['product_id'],
    ':warehouse_id' => $warehouse_id,
    ':quantity' => $detail['quantity'],
    ':receipt_code' => $code,
    ':created_by' => $created_by
   ]);
  }

  $pdo->commit();
  return ['success' => true, 'receipt_id' => $receipt_id];
 } catch (PDOException $e) {
  $pdo->rollBack();
  error_log('fw_import_create error: ' . $e->getMessage());
  return ['success' => false, 'error' => $e->getMessage()];
 }
}

// Xóa phiếu nhập (trừ lại số lượng tồn kho)
function fw_import_delete(PDO $pdo, int $id): array
{
 try {
  $pdo->beginTransaction();

  // Lấy thông tin phiếu nhập
  $receipt = fw_import_get_by_id($pdo, $id);
  if (!$receipt) {
   $pdo->rollBack();
   return ['success' => false, 'error' => 'Không tìm thấy phiếu nhập'];
  }

  // Lấy chi tiết để trừ tồn kho
  $details = fw_import_get_details($pdo, $id);

  $stmt_stock = $pdo->prepare("
            UPDATE stock 
            SET quantity = quantity - :quantity
            WHERE product_id = :product_id AND warehouse_id = :warehouse_id
        ");

  foreach ($details as $detail) {
   $stmt_stock->execute([
    ':quantity' => $detail['quantity'],
    ':product_id' => $detail['product_id'],
    ':warehouse_id' => $receipt['warehouse_id']
   ]);
  }

  // Xóa phiếu nhập (CASCADE sẽ xóa chi tiết)
  $stmt = $pdo->prepare("DELETE FROM import_receipts WHERE id = :id");
  $stmt->execute([':id' => $id]);

  $pdo->commit();
  return ['success' => true];
 } catch (PDOException $e) {
  $pdo->rollBack();
  error_log('fw_import_delete error: ' . $e->getMessage());
  return ['success' => false, 'error' => $e->getMessage()];
 }
}

// Tạo mã phiếu nhập tự động
function fw_import_generate_code(PDO $pdo): string
{
 try {
  $prefix = 'NK'; // Nhập Kho
  $date = date('ymd'); // YYMMDD

  // Tìm số thứ tự lớn nhất trong ngày
  $stmt = $pdo->prepare("
            SELECT code FROM import_receipts 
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
  error_log('fw_import_generate_code error: ' . $e->getMessage());
  return $prefix . $date . '001';
 }
}
