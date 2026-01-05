<?php
// Inventory Log Model - Database operations

// Lấy tất cả log với filter
function fw_inventory_log_get_all(PDO $pdo, $filter_product = '', $filter_warehouse = '', $filter_type = '', $filter_date_from = '', $filter_date_to = ''): array
{
 try {
  $sql = "SELECT 
            il.id,
            il.product_id,
            il.warehouse_id,
            il.change_type,
            il.quantity,
            il.receipt_code,
            il.created_at,
            p.code as product_code,
            p.name as product_name,
            w.name as warehouse_name,
            u.username
          FROM inventory_log il
          INNER JOIN products p ON il.product_id = p.id
          INNER JOIN warehouses w ON il.warehouse_id = w.id
          INNER JOIN users u ON il.created_by = u.id
          WHERE 1=1";

  $params = [];

  // Filter theo sản phẩm
  if (!empty($filter_product)) {
   $sql .= " AND il.product_id = :product_id";
   $params[':product_id'] = $filter_product;
  }

  // Filter theo kho
  if (!empty($filter_warehouse)) {
   $sql .= " AND il.warehouse_id = :warehouse_id";
   $params[':warehouse_id'] = $filter_warehouse;
  }

  // Filter theo loại
  if (!empty($filter_type)) {
   $sql .= " AND il.change_type = :change_type";
   $params[':change_type'] = $filter_type;
  }

  // Filter theo ngày từ
  if (!empty($filter_date_from)) {
   $sql .= " AND DATE(il.created_at) >= :date_from";
   $params[':date_from'] = $filter_date_from;
  }

  // Filter theo ngày đến
  if (!empty($filter_date_to)) {
   $sql .= " AND DATE(il.created_at) <= :date_to";
   $params[':date_to'] = $filter_date_to;
  }

  $sql .= " ORDER BY il.created_at DESC, il.id DESC";

  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log('fw_inventory_log_get_all error: ' . $e->getMessage());
  return [];
 }
}

// Thêm log mới (gọi từ import/export/adjust handler)
function fw_inventory_log_create(PDO $pdo, int $product_id, int $warehouse_id, string $change_type, int $quantity, ?string $receipt_code, int $created_by): bool
{
 try {
  $stmt = $pdo->prepare("
   INSERT INTO inventory_log (product_id, warehouse_id, change_type, quantity, receipt_code, created_by)
   VALUES (:product_id, :warehouse_id, :change_type, :quantity, :receipt_code, :created_by)
  ");

  $stmt->execute([
   ':product_id' => $product_id,
   ':warehouse_id' => $warehouse_id,
   ':change_type' => $change_type,
   ':quantity' => $quantity,
   ':receipt_code' => $receipt_code,
   ':created_by' => $created_by
  ]);

  return true;
 } catch (PDOException $e) {
  error_log('fw_inventory_log_create error: ' . $e->getMessage());
  return false;
 }
}

// Lấy log theo sản phẩm và kho
function fw_inventory_log_get_by_product_warehouse(PDO $pdo, int $product_id, int $warehouse_id, int $limit = 10): array
{
 try {
  $stmt = $pdo->prepare("
   SELECT 
    il.*,
    p.code as product_code,
    p.name as product_name,
    w.name as warehouse_name,
    u.username
   FROM inventory_log il
   INNER JOIN products p ON il.product_id = p.id
   INNER JOIN warehouses w ON il.warehouse_id = w.id
   INNER JOIN users u ON il.created_by = u.id
   WHERE il.product_id = :product_id AND il.warehouse_id = :warehouse_id
   ORDER BY il.created_at DESC
   LIMIT :limit
  ");

  $stmt->bindValue(':product_id', $product_id, PDO::PARAM_INT);
  $stmt->bindValue(':warehouse_id', $warehouse_id, PDO::PARAM_INT);
  $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
  $stmt->execute();

  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log('fw_inventory_log_get_by_product_warehouse error: ' . $e->getMessage());
  return [];
 }
}

// Lấy danh sách sản phẩm đơn giản (cho filter)
function fw_products_get_all_simple(PDO $pdo): array
{
 try {
  $stmt = $pdo->query("SELECT id, code, name FROM products ORDER BY code ASC");
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log('fw_products_get_all_simple error: ' . $e->getMessage());
  return [];
 }
}

// Lấy danh sách kho đơn giản (cho filter)
function fw_warehouses_get_all_simple(PDO $pdo): array
{
 try {
  $stmt = $pdo->query("SELECT id, name FROM warehouses ORDER BY name ASC");
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log('fw_warehouses_get_all_simple error: ' . $e->getMessage());
  return [];
 }
}

// Lấy thống kê tổng hợp log
function fw_inventory_log_get_statistics(PDO $pdo, $date_from = '', $date_to = ''): array
{
 try {
  $sql = "SELECT 
            change_type,
            COUNT(*) as total_transactions,
            SUM(ABS(quantity)) as total_quantity
          FROM inventory_log
          WHERE 1=1";

  $params = [];

  if (!empty($date_from)) {
   $sql .= " AND DATE(created_at) >= :date_from";
   $params[':date_from'] = $date_from;
  }

  if (!empty($date_to)) {
   $sql .= " AND DATE(created_at) <= :date_to";
   $params[':date_to'] = $date_to;
  }

  $sql .= " GROUP BY change_type";

  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);

  $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // Format kết quả
  $stats = [
   'import' => ['transactions' => 0, 'quantity' => 0],
   'export' => ['transactions' => 0, 'quantity' => 0],
   'adjust' => ['transactions' => 0, 'quantity' => 0]
  ];

  foreach ($results as $row) {
   $stats[$row['change_type']] = [
    'transactions' => (int)$row['total_transactions'],
    'quantity' => (int)$row['total_quantity']
   ];
  }

  return $stats;
 } catch (PDOException $e) {
  error_log('fw_inventory_log_get_statistics error: ' . $e->getMessage());
  return [];
 }
}
