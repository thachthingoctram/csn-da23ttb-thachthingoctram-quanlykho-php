<?php

/**
 * System Logger - Ghi log toàn bộ hoạt động của hệ thống
 * Sử dụng bảng system_logs để lưu trữ
 */

/**
 * Hàm chính để ghi log
 * 
 * @param PDO $pdo Kết nối database
 * @param string $action_type Loại hành động: create, update, delete, login, logout, import, export, adjust
 * @param string $module Module thực hiện: products, categories, suppliers, warehouses, users, import, export, stock
 * @param int|null $record_id ID của bản ghi bị ảnh hưởng (null cho login/logout)
 * @param string $description Mô tả chi tiết hành động
 * @param array|null $old_values Giá trị cũ (cho update/delete)
 * @param array|null $new_values Giá trị mới (cho create/update)
 * @return bool
 */
function log_system_activity(
 PDO $pdo,
 string $action_type,
 string $module,
 ?int $record_id,
 string $description,
 ?array $old_values = null,
 ?array $new_values = null
): bool {
 try {
  $user_id = $_SESSION['user_id'] ?? null;
  $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
  $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? null;

  $stmt = $pdo->prepare("
            INSERT INTO system_logs 
            (user_id, action_type, module, record_id, description, old_values, new_values, ip_address, user_agent, created_at)
            VALUES 
            (:user_id, :action_type, :module, :record_id, :description, :old_values, :new_values, :ip_address, :user_agent, NOW())
        ");

  $stmt->execute([
   ':user_id' => $user_id,
   ':action_type' => $action_type,
   ':module' => $module,
   ':record_id' => $record_id,
   ':description' => $description,
   ':old_values' => $old_values ? json_encode($old_values, JSON_UNESCAPED_UNICODE) : null,
   ':new_values' => $new_values ? json_encode($new_values, JSON_UNESCAPED_UNICODE) : null,
   ':ip_address' => $ip_address,
   ':user_agent' => $user_agent
  ]);

  return true;
 } catch (PDOException $e) {
  error_log('log_system_activity error: ' . $e->getMessage());
  return false;
 }
}

/**
 * Ghi log tạo mới
 */
function log_create(PDO $pdo, string $module, int $record_id, string $description, array $new_values = []): bool
{
 return log_system_activity($pdo, 'create', $module, $record_id, $description, null, $new_values);
}

/**
 * Ghi log cập nhật
 */
function log_update(PDO $pdo, string $module, int $record_id, string $description, array $old_values = [], array $new_values = []): bool
{
 return log_system_activity($pdo, 'update', $module, $record_id, $description, $old_values, $new_values);
}

/**
 * Ghi log xóa
 */
function log_delete(PDO $pdo, string $module, int $record_id, string $description, array $old_values = []): bool
{
 return log_system_activity($pdo, 'delete', $module, $record_id, $description, $old_values, null);
}

/**
 * Ghi log đăng nhập
 */
function log_login(PDO $pdo, string $username): bool
{
 return log_system_activity($pdo, 'login', 'auth', null, "Người dùng $username đăng nhập hệ thống");
}

/**
 * Ghi log đăng xuất
 */
function log_logout(PDO $pdo, string $username): bool
{
 return log_system_activity($pdo, 'logout', 'auth', null, "Người dùng $username đăng xuất hệ thống");
}

/**
 * Ghi log nhập kho
 */
function log_import(PDO $pdo, int $receipt_id, string $description, array $details = []): bool
{
 return log_system_activity($pdo, 'import', 'import', $receipt_id, $description, null, $details);
}

/**
 * Ghi log xuất kho
 */
function log_export(PDO $pdo, int $receipt_id, string $description, array $details = []): bool
{
 return log_system_activity($pdo, 'export', 'export', $receipt_id, $description, null, $details);
}

/**
 * Ghi log điều chỉnh tồn kho
 */
function log_adjust(PDO $pdo, int $product_id, string $description, array $old_values = [], array $new_values = []): bool
{
 return log_system_activity($pdo, 'adjust', 'stock', $product_id, $description, $old_values, $new_values);
}
