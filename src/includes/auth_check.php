<?php

/**
 * Authorization Helper - Kiểm tra quyền truy cập
 */

// Đảm bảo session đã được khởi tạo
if (session_status() === PHP_SESSION_NONE) {
 session_start();
}

/**
 * Kiểm tra đăng nhập
 */
function require_login(): void
{
 if (!isset($_SESSION['user_id'])) {
  header('Location: ' . get_base_url() . '/login.php');
  exit;
 }
}

/**
 * Kiểm tra quyền admin
 */
function require_admin(): void
{
 require_login();
 if (!is_admin()) {
  $_SESSION['error'] = 'Bạn không có quyền truy cập chức năng này!';
  header('Location: ' . get_base_url() . '/dashboard.php');
  exit;
 }
}

/**
 * Kiểm tra có phải admin không
 */
function is_admin(): bool
{
 return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Kiểm tra có phải staff không
 */
function is_staff(): bool
{
 return isset($_SESSION['role']) && $_SESSION['role'] === 'staff';
}

/**
 * Kiểm tra quyền tạo mới
 * Admin: Tất cả các module
 * Staff: products, categories, import, export
 */
function can_create(string $module): bool
{
 if (is_admin()) {
  return true;
 }

 if (is_staff()) {
  return in_array($module, ['products', 'categories', 'import', 'export']);
 }

 return false;
}

/**
 * Kiểm tra quyền cập nhật
 * Admin: Tất cả các module
 * Staff: products, categories
 */
function can_update(string $module): bool
{
 if (is_admin()) {
  return true;
 }

 if (is_staff()) {
  return in_array($module, ['products', 'categories']);
 }

 return false;
}

/**
 * Kiểm tra quyền xóa
 * Admin: Tất cả các module
 * Staff: Không có quyền xóa
 */
function can_delete(string $module): bool
{
 return is_admin();
}

/**
 * Kiểm tra quyền truy cập module
 * Admin: Tất cả
 * Staff: Tất cả trừ users
 */
function can_access(string $module): bool
{
 if (is_admin()) {
  return true;
 }

 if (is_staff()) {
  return $module !== 'users';
 }

 return false;
}

/**
 * Kiểm tra quyền quản lý (tạo/sửa/xóa)
 * Admin: suppliers, warehouses, users
 * Staff: Chỉ xem (view-only)
 */
function can_manage(string $module): bool
{
 if (is_admin()) {
  return true;
 }

 // Staff không có quyền quản lý suppliers, warehouses, users
 return false;
}

/**
 * Lấy base URL
 */
function get_base_url(): string
{
 // Nếu đang ở trong thư mục modules, cần đi lên 2 cấp
 $script_path = $_SERVER['SCRIPT_NAME'];
 if (strpos($script_path, '/modules/') !== false) {
  return '../..';
 }
 return '.';
}

/**
 * Lấy badge HTML theo role
 */
function get_role_badge(): string
{
 if (is_admin()) {
  return '<span class="badge badge-danger ml-2">Admin</span>';
 }
 if (is_staff()) {
  return '<span class="badge badge-primary ml-2">Staff</span>';
 }
 return '<span class="badge badge-secondary ml-2">Unknown</span>';
}
