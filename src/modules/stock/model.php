<?php

/**
 * Model cho quản lý tồn kho (stock)
 */

/**
 * Lấy tất cả tồn kho với thông tin sản phẩm và kho
 */
function fw_stock_get_all($pdo)
{
 try {
  $stmt = $pdo->query("
   SELECT 
    s.id,
    s.quantity,
    p.id as product_id,
    p.code as product_code,
    p.name as product_name,
    p.size,
    p.color,
    c.name as category_name,
    w.id as warehouse_id,
    w.name as warehouse_name
   FROM stock s
   INNER JOIN products p ON s.product_id = p.id
   INNER JOIN warehouses w ON s.warehouse_id = w.id
   INNER JOIN categories c ON p.category_id = c.id
   ORDER BY w.name ASC, p.name ASC
  ");
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log("Error fetching stock: " . $e->getMessage());
  return [];
 }
}

/**
 * Lấy tồn kho theo sản phẩm
 */
function fw_stock_get_by_product($pdo, $product_id)
{
 try {
  $stmt = $pdo->prepare("
   SELECT 
    s.id,
    s.quantity,
    w.id as warehouse_id,
    w.name as warehouse_name
   FROM stock s
   INNER JOIN warehouses w ON s.warehouse_id = w.id
   WHERE s.product_id = ?
   ORDER BY w.name ASC
  ");
  $stmt->execute([$product_id]);
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log("Error fetching stock by product: " . $e->getMessage());
  return [];
 }
}

/**
 * Lấy tồn kho theo kho
 */
function fw_stock_get_by_warehouse($pdo, $warehouse_id)
{
 try {
  $stmt = $pdo->prepare("
   SELECT 
    s.id,
    s.quantity,
    p.id as product_id,
    p.code as product_code,
    p.name as product_name,
    p.size,
    p.color,
    c.name as category_name
   FROM stock s
   INNER JOIN products p ON s.product_id = p.id
   INNER JOIN categories c ON p.category_id = c.id
   WHERE s.warehouse_id = ?
   ORDER BY p.name ASC
  ");
  $stmt->execute([$warehouse_id]);
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log("Error fetching stock by warehouse: " . $e->getMessage());
  return [];
 }
}

/**
 * Lấy tồn kho theo ID
 */
function fw_stock_get_by_id($pdo, $id)
{
 try {
  $stmt = $pdo->prepare("
   SELECT 
    s.*,
    p.code as product_code,
    p.name as product_name,
    w.name as warehouse_name
   FROM stock s
   INNER JOIN products p ON s.product_id = p.id
   INNER JOIN warehouses w ON s.warehouse_id = w.id
   WHERE s.id = ?
  ");
  $stmt->execute([$id]);
  return $stmt->fetch(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log("Error fetching stock by ID: " . $e->getMessage());
  return null;
 }
}

/**
 * Cập nhật số lượng tồn kho
 */
function fw_stock_update_quantity($pdo, $id, $quantity)
{
 try {
  $stmt = $pdo->prepare("
   UPDATE stock 
   SET quantity = :quantity
   WHERE id = :id
  ");

  $stmt->execute([
   ':id' => $id,
   ':quantity' => $quantity
  ]);

  return ['success' => true];
 } catch (PDOException $e) {
  error_log("Error updating stock quantity: " . $e->getMessage());
  return ['success' => false, 'error' => $e->getMessage()];
 }
}

/**
 * Lấy tồn kho sắp hết (dưới ngưỡng)
 */
function fw_stock_get_low_stock($pdo, $threshold = 10)
{
 try {
  $stmt = $pdo->prepare("
   SELECT 
    s.id,
    s.quantity,
    p.id as product_id,
    p.code as product_code,
    p.name as product_name,
    p.size,
    p.color,
    c.name as category_name,
    w.id as warehouse_id,
    w.name as warehouse_name
   FROM stock s
   INNER JOIN products p ON s.product_id = p.id
   INNER JOIN warehouses w ON s.warehouse_id = w.id
   INNER JOIN categories c ON p.category_id = c.id
   WHERE s.quantity <= ?
   ORDER BY s.quantity ASC, p.name ASC
  ");
  $stmt->execute([$threshold]);
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log("Error fetching low stock: " . $e->getMessage());
  return [];
 }
}

/**
 * Tạo hoặc cập nhật tồn kho
 */
function fw_stock_upsert($pdo, $product_id, $warehouse_id, $quantity)
{
 try {
  $stmt = $pdo->prepare("
   INSERT INTO stock (product_id, warehouse_id, quantity)
   VALUES (:product_id, :warehouse_id, :quantity)
   ON DUPLICATE KEY UPDATE quantity = :quantity
  ");

  $stmt->execute([
   ':product_id' => $product_id,
   ':warehouse_id' => $warehouse_id,
   ':quantity' => $quantity
  ]);

  return ['success' => true];
 } catch (PDOException $e) {
  error_log("Error upserting stock: " . $e->getMessage());
  return ['success' => false, 'error' => $e->getMessage()];
 }
}
