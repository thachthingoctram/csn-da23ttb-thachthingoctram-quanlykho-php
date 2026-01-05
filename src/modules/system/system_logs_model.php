<?php

/**
 * System Logs Model - Truy vấn logs từ bảng system_logs
 */

/**
 * Lấy tất cả system logs với filter
 * 
 * @param PDO $pdo
 * @param string $filter_user Filter theo user_id
 * @param string $filter_module Filter theo module
 * @param string $filter_action Filter theo action_type
 * @param string $filter_date_from Filter từ ngày
 * @param string $filter_date_to Filter đến ngày
 * @return array
 */
function fw_system_logs_get_all(
 PDO $pdo,
 string $filter_user = '',
 string $filter_module = '',
 string $filter_action = '',
 string $filter_date_from = '',
 string $filter_date_to = ''
): array {
 try {
  $sql = "SELECT 
                    sl.id,
                    sl.user_id,
                    u.username,
                    sl.action_type,
                    sl.module,
                    sl.record_id,
                    sl.description,
                    sl.old_values,
                    sl.new_values,
                    sl.ip_address,
                    sl.user_agent,
                    sl.created_at
                FROM system_logs sl
                LEFT JOIN users u ON sl.user_id = u.id
                WHERE 1=1";

  $params = [];

  // Filter theo user
  if (!empty($filter_user)) {
   $sql .= " AND sl.user_id = :user_id";
   $params[':user_id'] = $filter_user;
  }

  // Filter theo module
  if (!empty($filter_module)) {
   $sql .= " AND sl.module = :module";
   $params[':module'] = $filter_module;
  }

  // Filter theo action type
  if (!empty($filter_action)) {
   $sql .= " AND sl.action_type = :action_type";
   $params[':action_type'] = $filter_action;
  }

  // Filter theo ngày từ
  if (!empty($filter_date_from)) {
   $sql .= " AND DATE(sl.created_at) >= :date_from";
   $params[':date_from'] = $filter_date_from;
  }

  // Filter theo ngày đến
  if (!empty($filter_date_to)) {
   $sql .= " AND DATE(sl.created_at) <= :date_to";
   $params[':date_to'] = $filter_date_to;
  }

  $sql .= " ORDER BY sl.created_at DESC, sl.id DESC";

  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log('fw_system_logs_get_all error: ' . $e->getMessage());
  return [];
 }
}

/**
 * Lấy log theo ID
 */
function fw_system_logs_get_by_id(PDO $pdo, int $id): ?array
{
 try {
  $stmt = $pdo->prepare("
            SELECT 
                sl.*,
                u.username
            FROM system_logs sl
            LEFT JOIN users u ON sl.user_id = u.id
            WHERE sl.id = :id
        ");
  $stmt->execute([':id' => $id]);
  $result = $stmt->fetch(PDO::FETCH_ASSOC);
  return $result ?: null;
 } catch (PDOException $e) {
  error_log('fw_system_logs_get_by_id error: ' . $e->getMessage());
  return null;
 }
}

/**
 * Lấy danh sách users để filter
 */
function fw_system_logs_get_users(PDO $pdo): array
{
 try {
  $stmt = $pdo->query("
            SELECT DISTINCT u.id, u.username 
            FROM users u
            INNER JOIN system_logs sl ON u.id = sl.user_id
            ORDER BY u.username ASC
        ");
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
  error_log('fw_system_logs_get_users error: ' . $e->getMessage());
  return [];
 }
}

/**
 * Lấy danh sách modules để filter
 */
function fw_system_logs_get_modules(PDO $pdo): array
{
 try {
  $stmt = $pdo->query("
            SELECT DISTINCT module 
            FROM system_logs 
            WHERE module IS NOT NULL
            ORDER BY module ASC
        ");
  return $stmt->fetchAll(PDO::FETCH_COLUMN);
 } catch (PDOException $e) {
  error_log('fw_system_logs_get_modules error: ' . $e->getMessage());
  return [];
 }
}

/**
 * Lấy thống kê logs
 */
function fw_system_logs_get_statistics(PDO $pdo, string $date_from = '', string $date_to = ''): array
{
 $stats = [
  'total' => 0,
  'by_action' => [],
  'by_module' => [],
  'by_user' => []
 ];

 try {
  $where = "WHERE 1=1";
  $params = [];

  if (!empty($date_from)) {
   $where .= " AND DATE(created_at) >= :date_from";
   $params[':date_from'] = $date_from;
  }

  if (!empty($date_to)) {
   $where .= " AND DATE(created_at) <= :date_to";
   $params[':date_to'] = $date_to;
  }

  // Tổng số logs
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM system_logs $where");
  $stmt->execute($params);
  $stats['total'] = (int)$stmt->fetchColumn();

  // Theo action type
  $stmt = $pdo->prepare("
            SELECT action_type, COUNT(*) as count 
            FROM system_logs 
            $where 
            GROUP BY action_type 
            ORDER BY count DESC
        ");
  $stmt->execute($params);
  $stats['by_action'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // Theo module
  $stmt = $pdo->prepare("
            SELECT module, COUNT(*) as count 
            FROM system_logs 
            $where AND module IS NOT NULL
            GROUP BY module 
            ORDER BY count DESC
        ");
  $stmt->execute($params);
  $stats['by_module'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // Theo user
  $stmt = $pdo->prepare("
            SELECT u.username, COUNT(*) as count 
            FROM system_logs sl
            LEFT JOIN users u ON sl.user_id = u.id
            $where
            GROUP BY sl.user_id, u.username 
            ORDER BY count DESC
            LIMIT 10
        ");
  $stmt->execute($params);
  $stats['by_user'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

  return $stats;
 } catch (PDOException $e) {
  error_log('fw_system_logs_get_statistics error: ' . $e->getMessage());
  return $stats;
 }
}
