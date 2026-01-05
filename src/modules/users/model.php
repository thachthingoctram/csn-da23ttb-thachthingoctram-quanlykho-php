<?php
// Users Model - Database operations

// Lấy tất cả user
function fw_users_get_all(PDO $pdo): array
{
 try {
  $stmt = $pdo->query("SELECT id, username, role, created_at FROM users ORDER BY id DESC");
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log('fw_users_get_all error: ' . $e->getMessage());
  return [];
 }
}

// Lấy một user theo ID
function fw_users_get_by_id(PDO $pdo, int $id): ?array
{
 try {
  $stmt = $pdo->prepare("SELECT id, username, role, created_at FROM users WHERE id = :id LIMIT 1");
  $stmt->execute([':id' => $id]);
  $result = $stmt->fetch(PDO::FETCH_ASSOC);
  return $result ?: null;
 } catch (PDOException $e) {
  error_log('fw_users_get_by_id error: ' . $e->getMessage());
  return null;
 }
}

// Tạo user mới
function fw_users_create(PDO $pdo, string $username, string $password, string $role): array
{
 try {
  // Kiểm tra username đã tồn tại chưa
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :username");
  $stmt->execute([':username' => $username]);
  if ($stmt->fetchColumn() > 0) {
   return ['success' => false, 'error' => 'Username đã tồn tại!'];
  }

  // Hash password
  $hashed_password = password_hash($password, PASSWORD_DEFAULT);

  $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (:username, :password, :role)");
  $stmt->execute([
   ':username' => $username,
   ':password' => $hashed_password,
   ':role' => $role
  ]);
  return ['success' => true, 'id' => $pdo->lastInsertId()];
 } catch (PDOException $e) {
  error_log('fw_users_create error: ' . $e->getMessage());
  return ['success' => false, 'error' => $e->getMessage()];
 }
}

// Cập nhật user
function fw_users_update(PDO $pdo, int $id, string $username, string $role, ?string $password = null): array
{
 try {
  // Kiểm tra username đã tồn tại chưa (trừ chính user đang sửa)
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :username AND id != :id");
  $stmt->execute([':username' => $username, ':id' => $id]);
  if ($stmt->fetchColumn() > 0) {
   return ['success' => false, 'error' => 'Username đã tồn tại!'];
  }

  // Nếu có password mới thì update cả password
  if (!empty($password)) {
   $hashed_password = password_hash($password, PASSWORD_DEFAULT);
   $stmt = $pdo->prepare("UPDATE users SET username = :username, password = :password, role = :role WHERE id = :id");
   $stmt->execute([
    ':id' => $id,
    ':username' => $username,
    ':password' => $hashed_password,
    ':role' => $role
   ]);
  } else {
   // Không đổi password
   $stmt = $pdo->prepare("UPDATE users SET username = :username, role = :role WHERE id = :id");
   $stmt->execute([
    ':id' => $id,
    ':username' => $username,
    ':role' => $role
   ]);
  }
  return ['success' => true];
 } catch (PDOException $e) {
  error_log('fw_users_update error: ' . $e->getMessage());
  return ['success' => false, 'error' => $e->getMessage()];
 }
}

// Xóa user
function fw_users_delete(PDO $pdo, int $id): array
{
 try {
  // Không cho xóa nếu chỉ còn 1 admin
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'admin'");
  $stmt->execute();
  $adminCount = $stmt->fetchColumn();

  $stmt = $pdo->prepare("SELECT role FROM users WHERE id = :id");
  $stmt->execute([':id' => $id]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user && $user['role'] === 'admin' && $adminCount <= 1) {
   return ['success' => false, 'error' => 'Không thể xóa admin cuối cùng!'];
  }

  $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
  $stmt->execute([':id' => $id]);
  return ['success' => true];
 } catch (PDOException $e) {
  error_log('fw_users_delete error: ' . $e->getMessage());
  return ['success' => false, 'error' => $e->getMessage()];
 }
}
