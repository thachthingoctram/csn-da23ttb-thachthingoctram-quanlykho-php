<?php
// Categories Model - Database operations

// Lấy tất cả danh mục
function fw_categories_get_all(PDO $pdo): array
{
 try {
  $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log('fw_categories_get_all error: ' . $e->getMessage());
  return [];
 }
}

// Lấy một danh mục theo ID
function fw_categories_get_by_id(PDO $pdo, int $id): ?array
{
 try {
  $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = :id LIMIT 1");
  $stmt->execute([':id' => $id]);
  $result = $stmt->fetch(PDO::FETCH_ASSOC);
  return $result ?: null;
 } catch (PDOException $e) {
  error_log('fw_categories_get_by_id error: ' . $e->getMessage());
  return null;
 }
}

// Tạo danh mục mới
function fw_categories_create(PDO $pdo, string $name): array
{
 try {
  $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (:name)");
  $stmt->execute([':name' => $name]);
  return ['success' => true, 'id' => $pdo->lastInsertId()];
 } catch (PDOException $e) {
  error_log('fw_categories_create error: ' . $e->getMessage());
  return ['success' => false, 'error' => $e->getMessage()];
 }
}

// Cập nhật danh mục
function fw_categories_update(PDO $pdo, int $id, string $name): array
{
 try {
  $stmt = $pdo->prepare("UPDATE categories SET name = :name WHERE id = :id");
  $stmt->execute([':id' => $id, ':name' => $name]);
  return ['success' => true];
 } catch (PDOException $e) {
  error_log('fw_categories_update error: ' . $e->getMessage());
  return ['success' => false, 'error' => $e->getMessage()];
 }
}

// Xóa danh mục
function fw_categories_delete(PDO $pdo, int $id): array
{
 try {
  // Kiểm tra xem có sản phẩm nào đang dùng danh mục này không
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = :id");
  $stmt->execute([':id' => $id]);
  $count = $stmt->fetchColumn();

  if ($count > 0) {
   return ['success' => false, 'error' => 'Không thể xóa danh mục vì còn ' . $count . ' sản phẩm đang sử dụng'];
  }

  $stmt = $pdo->prepare("DELETE FROM categories WHERE id = :id");
  $stmt->execute([':id' => $id]);
  return ['success' => true];
 } catch (PDOException $e) {
  error_log('fw_categories_delete error: ' . $e->getMessage());
  return ['success' => false, 'error' => $e->getMessage()];
 }
}
