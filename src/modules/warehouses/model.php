<?php

/**
 * Model cho quản lý kho hàng (warehouses)
 */

/**
 * Lấy tất cả kho hàng
 */
function fw_warehouses_get_all($pdo)
{
 try {
  $stmt = $pdo->query("SELECT * FROM warehouses ORDER BY id DESC");
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log("Error fetching warehouses: " . $e->getMessage());
  return [];
 }
}

/**
 * Lấy kho hàng theo ID
 */
function fw_warehouses_get_by_id($pdo, $id)
{
 try {
  $stmt = $pdo->prepare("SELECT * FROM warehouses WHERE id = ?");
  $stmt->execute([$id]);
  return $stmt->fetch(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log("Error fetching warehouse by ID: " . $e->getMessage());
  return null;
 }
}

/**
 * Thêm kho hàng mới
 */
function fw_warehouses_create($pdo, $data)
{
 try {
  $stmt = $pdo->prepare("
   INSERT INTO warehouses (name, address, note) 
   VALUES (:name, :address, :note)
  ");

  $stmt->execute([
   ':name' => $data['name'],
   ':address' => $data['address'],
   ':note' => $data['note']
  ]);

  return ['success' => true];
 } catch (PDOException $e) {
  error_log("Error creating warehouse: " . $e->getMessage());
  return ['success' => false, 'error' => $e->getMessage()];
 }
}

/**
 * Cập nhật kho hàng
 */
function fw_warehouses_update($pdo, $id, $data)
{
 try {
  $stmt = $pdo->prepare("
   UPDATE warehouses 
   SET name = :name, address = :address, note = :note 
   WHERE id = :id
  ");

  $stmt->execute([
   ':id' => $id,
   ':name' => $data['name'],
   ':address' => $data['address'],
   ':note' => $data['note']
  ]);

  return ['success' => true];
 } catch (PDOException $e) {
  error_log("Error updating warehouse: " . $e->getMessage());
  return ['success' => false, 'error' => $e->getMessage()];
 }
}

/**
 * Xóa kho hàng
 */
function fw_warehouses_delete($pdo, $id)
{
 try {
  // Kiểm tra xem có tồn kho không
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM stock WHERE warehouse_id = ?");
  $stmt->execute([$id]);
  $stock_count = $stmt->fetchColumn();

  if ($stock_count > 0) {
   return ['success' => false, 'error' => 'Không thể xóa kho hàng vì còn ' . $stock_count . ' sản phẩm tồn kho'];
  }

  // Kiểm tra xem có phiếu nhập không
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM import_receipts WHERE warehouse_id = ?");
  $stmt->execute([$id]);
  $import_count = $stmt->fetchColumn();

  if ($import_count > 0) {
   return ['success' => false, 'error' => 'Không thể xóa kho hàng vì có ' . $import_count . ' phiếu nhập đang sử dụng'];
  }

  // Kiểm tra xem có phiếu xuất không
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM export_receipts WHERE warehouse_from = ? OR warehouse_to = ?");
  $stmt->execute([$id, $id]);
  $export_count = $stmt->fetchColumn();

  if ($export_count > 0) {
   return ['success' => false, 'error' => 'Không thể xóa kho hàng vì có ' . $export_count . ' phiếu xuất đang sử dụng'];
  }

  $stmt = $pdo->prepare("DELETE FROM warehouses WHERE id = ?");
  $stmt->execute([$id]);
  return ['success' => true];
 } catch (PDOException $e) {
  error_log("Error deleting warehouse: " . $e->getMessage());
  return ['success' => false, 'error' => $e->getMessage()];
 }
}
