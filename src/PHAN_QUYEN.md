# HỆ THỐNG PHÂN QUYỀN - FASHION WAREHOUSE

## 📋 Tổng quan

Hệ thống phân quyền đơn giản với **2 vai trò**:

-   **👑 Admin**: Toàn quyền tất cả chức năng
-   **👤 Staff**: Quyền hạn bị giới hạn theo chức năng

## 🎯 Phân quyền chi tiết

### 1. Sản phẩm (Products)

| Chức năng     | Admin | Staff | Ghi chú UI                  |
| ------------- | :---: | :---: | --------------------------- |
| Xem danh sách |  ✅   |  ✅   | -                           |
| Thêm sản phẩm |  ✅   |  ✅   | Nút enabled                 |
| Thêm nhiều SP |  ✅   |  ✅   | Nút enabled                 |
| Sửa sản phẩm  |  ✅   |  ✅   | Nút xanh                    |
| Xóa sản phẩm  |  ✅   |  ❌   | **Nút xám + disabled + 🔒** |

### 2. Danh mục (Categories)

| Chức năng     | Admin | Staff | Ghi chú UI                  |
| ------------- | :---: | :---: | --------------------------- |
| Xem danh sách |  ✅   |  ✅   | -                           |
| Thêm danh mục |  ✅   |  ✅   | Nút enabled                 |
| Sửa danh mục  |  ✅   |  ✅   | Nút xanh                    |
| Xóa danh mục  |  ✅   |  ❌   | **Nút xám + disabled + 🔒** |

### 3. Nhà cung cấp (Suppliers)

| Chức năng     | Admin | Staff | Ghi chú UI                  |
| ------------- | :---: | :---: | --------------------------- |
| Xem danh sách |  ✅   |  ✅   | -                           |
| Thêm NCC      |  ✅   |  ❌   | **Nút xám + disabled + 🔒** |
| Sửa NCC       |  ✅   |  ❌   | Không hiển thị nút          |
| Xóa NCC       |  ✅   |  ❌   | Không hiển thị nút          |
|               |       |       | **Staff: "👁️ Chỉ xem"**     |

### 4. Kho hàng (Warehouses)

| Chức năng     | Admin | Staff | Ghi chú UI                  |
| ------------- | :---: | :---: | --------------------------- |
| Xem danh sách |  ✅   |  ✅   | -                           |
| Thêm kho      |  ✅   |  ❌   | **Nút xám + disabled + 🔒** |
| Sửa kho       |  ✅   |  ❌   | Không hiển thị nút          |
| Xóa kho       |  ✅   |  ❌   | Không hiển thị nút          |
|               |       |       | **Staff: "👁️ Chỉ xem"**     |

### 5. Phiếu nhập kho (Import)

| Chức năng      | Admin | Staff | Ghi chú UI                  |
| -------------- | :---: | :---: | --------------------------- |
| Xem danh sách  |  ✅   |  ✅   | -                           |
| Tạo phiếu nhập |  ✅   |  ✅   | Nút enabled                 |
| Xem chi tiết   |  ✅   |  ✅   | Nút "Xem"                   |
| Xóa phiếu      |  ✅   |  ❌   | **Nút xám + disabled + 🔒** |

### 6. Phiếu xuất kho (Export)

| Chức năng      | Admin | Staff | Ghi chú UI                  |
| -------------- | :---: | :---: | --------------------------- |
| Xem danh sách  |  ✅   |  ✅   | -                           |
| Tạo phiếu xuất |  ✅   |  ✅   | Nút enabled                 |
| Xem chi tiết   |  ✅   |  ✅   | Nút "Xem"                   |
| Xóa phiếu      |  ✅   |  ❌   | **Nút xám + disabled + 🔒** |

### 7. Tồn kho (Stock)

| Chức năng   | Admin | Staff |
| ----------- | :---: | :---: |
| Xem tồn kho |  ✅   |  ✅   |

### 8. Người dùng (Users) - QUAN TRỌNG ⚠️

| Chức năng     | Admin | Staff | Ghi chú UI                   |
| ------------- | :---: | :---: | ---------------------------- |
| Xem menu      |  ✅   |  ❌   | **Menu bị ẩn hoàn toàn**     |
| Xem danh sách |  ✅   |  ❌   | Staff: Redirect về dashboard |
| Thêm/Sửa/Xóa  |  ✅   |  ❌   | Staff: Không truy cập được   |

### 9. Lịch sử (Inventory Log)

| Chức năng   | Admin | Staff |
| ----------- | :---: | :---: |
| Xem lịch sử |  ✅   |  ✅   |

## 🎨 Giao diện người dùng (UI)

### Topbar - Hiển thị vai trò

```
Quản lý sản phẩm [Admin]     <- Badge màu đỏ cho Admin
Quản lý sản phẩm [Staff]     <- Badge màu xanh cho Staff
```

### View-only badge cho Suppliers/Warehouses

```
Quản lý nhà cung cấp [Staff] [Chỉ xem]  <- Badge màu vàng cảnh báo
```

### Buttons states

**✅ Enabled (có quyền)**:

```html
<button class="btn btn-primary">
    <i class="fas fa-plus"></i> Thêm sản phẩm
</button>
```

**❌ Disabled (không có quyền)**:

```html
<button class="btn btn-secondary" disabled title="Bạn không có quyền thêm">
    <i class="fas fa-lock"></i> Thêm sản phẩm
</button>
```

**👁️ View-only (chỉ xem)**:

```html
<td>
    <span class="text-muted"><i class="fas fa-eye"></i> Chỉ xem</span>
</td>
```

## 🔐 Cơ chế bảo mật

### 1. Backend Validation (Server-side)

**Tất cả handler files đều kiểm tra quyền:**

```php
require_once __DIR__ . '/../../includes/auth_check.php';

if (!can_create('products')) {
    $_SESSION['error'] = 'Bạn không có quyền tạo sản phẩm!';
    header('Location: ../../products.php');
    exit;
}
```

**Danh sách handler đã được bảo vệ** (30+ files):

-   ✅ category_add.php, category_edit.php, category_delete.php
-   ✅ product_add.php, product_edit.php, product_delete.php
-   ✅ supplier_add.php, supplier_edit.php, supplier_delete.php
-   ✅ warehouse_add.php, warehouse_edit.php, warehouse_delete.php
-   ✅ user_add.php, user_edit.php, user_delete.php
-   ✅ import_add.php, import_delete.php
-   ✅ export_add.php, export_delete.php
-   ✅ product_add_multiple.php, category_add_multiple.php

### 2. Frontend UI Control

**Buttons được disable/ẩn dựa trên quyền:**

```php
<?php if (can_delete('products')): ?>
  <button class="btn btn-danger">Xóa</button>
<?php else: ?>
  <button class="btn btn-secondary" disabled title="Không có quyền xóa">
    <i class="fas fa-lock"></i> Xóa
  </button>
<?php endif; ?>
```

### 3. Navigation Control

**Menu tự động ẩn:**

```php
<?php if (can_access('users')): ?>
  <li class="nav-item">
    <a href="users.php">Người dùng</a>
  </li>
<?php endif; ?>
```

## 📚 API Functions - auth_check.php

### `is_admin(): bool`

Kiểm tra có phải admin không.

### `is_staff(): bool`

Kiểm tra có phải staff không.

### `can_create(string $module): bool`

Kiểm tra quyền tạo mới.

-   **Admin**: ✅ Tất cả
-   **Staff**: ✅ products, categories, import, export

```php
if (can_create('products')) {
    // Hiển thị nút Thêm sản phẩm
}
```

### `can_update(string $module): bool`

Kiểm tra quyền cập nhật.

-   **Admin**: ✅ Tất cả
-   **Staff**: ✅ products, categories

### `can_delete(string $module): bool`

Kiểm tra quyền xóa.

-   **Admin**: ✅ Tất cả
-   **Staff**: ❌ Không có quyền xóa bất kỳ

### `can_access(string $module): bool`

Kiểm tra quyền truy cập module.

-   **Admin**: ✅ Tất cả
-   **Staff**: ❌ Trừ 'users'

```php
if (can_access('users')) {
    // Hiển thị menu Users
}
```

### `can_manage(string $module): bool`

Kiểm tra quyền quản lý hoàn toàn (CRUD).

-   **Admin**: ✅ suppliers, warehouses, users
-   **Staff**: ❌ Chỉ xem

```php
if (can_manage('suppliers')) {
    // Hiển thị nút Thêm/Sửa/Xóa
} else {
    // Hiển thị "Chỉ xem"
}
```

### `require_admin(): void`

Bắt buộc phải là admin, nếu không redirect về dashboard.

**Sử dụng trong**: users.php

```php
require_admin(); // Chỉ admin mới vào được
```

### `get_role_badge(): string`

Trả về HTML badge hiển thị vai trò.

```php
echo get_role_badge();
// Admin: <span class="badge badge-danger ml-2">Admin</span>
// Staff: <span class="badge badge-primary ml-2">Staff</span>
```

## 🧪 Hướng dẫn Test

### Test Admin Account

**Login**: `admin` / password của admin

**Kiểm tra**:

1. ✅ Tất cả menu hiển thị (bao gồm "Người dùng")
2. ✅ Badge hiển thị **[Admin]** màu đỏ
3. ✅ Tất cả nút Thêm/Sửa/Xóa đều **enabled** và **xanh/đỏ**
4. ✅ Có thể thực hiện mọi thao tác
5. ✅ Suppliers/Warehouses: Có đầy đủ nút Thêm/Sửa/Xóa

### Test Staff Account

**Login**: `nv-ngoctram` hoặc user có role = 'staff'

**Kiểm tra**:

1. ❌ Menu "Người dùng" **bị ẩn hoàn toàn**
2. ✅ Badge hiển thị **[Staff]** màu xanh
3. ✅ Sản phẩm/Danh mục:
    - Nút Thêm/Sửa: **Enabled** (xanh)
    - Nút Xóa: **Disabled + xám + icon 🔒**
4. ✅ Nhà cung cấp/Kho hàng:
    - Badge hiển thị **[Chỉ xem]** màu vàng
    - Nút Thêm: **Disabled + xám + 🔒**
    - Cột thao tác: Chỉ hiển thị "**👁️ Chỉ xem**"
5. ✅ Phiếu nhập/xuất:
    - Nút Tạo: **Enabled**
    - Nút Xóa: **Disabled + xám + 🔒**
6. ❌ Truy cập trực tiếp `users.php` → **Redirect về dashboard** với lỗi

### Test Backend Security

1. Đăng nhập bằng staff
2. Mở DevTools → Network
3. Thử submit form xóa sản phẩm (via POST)
4. **Kết quả mong đợi**:
    - Bị chặn với message "Bạn không có quyền xóa sản phẩm!"
    - Redirect về trang danh sách

## 📊 Thống kê Implementation

### Files đã cập nhật: **50+ files**

**Backend Handlers (30+ files)**:

-   Categories: 4 files (add, edit, delete, add_multiple)
-   Products: 4 files (add, edit, delete, add_multiple)
-   Suppliers: 3 files (add, edit, delete)
-   Warehouses: 3 files (add, edit, delete)
-   Users: 3 files (add, edit, delete)
-   Import: 2 files (add, delete)
-   Export: 2 files (add, delete)

**Frontend Views (15+ files)**:

-   categories.php, products.php
-   suppliers.php, warehouses.php, users.php
-   import.php, export.php
-   import_create.php, export_create.php
-   import_view.php, export_view.php
-   stock.php, inventory_log.php
-   sidebar.php

**Core Files**:

-   ✅ includes/auth_check.php (10 functions)

## 🎯 Kiến trúc bảo mật 3 lớp

```
┌─────────────────────────────────────┐
│   1. Navigation Control (Sidebar)   │  <- Ẩn menu không có quyền
├─────────────────────────────────────┤
│   2. Frontend UI (View Files)       │  <- Disable/Hide buttons
├─────────────────────────────────────┤
│   3. Backend Validation (Handlers)  │  <- Kiểm tra quyền + Redirect
└─────────────────────────────────────┘
```

## 🚨 Lưu ý quan trọng

### Quy tắc phân quyền Staff:

1. ✅ **Có thể**: Xem tất cả (trừ Users), Thêm/Sửa Products/Categories, Tạo phiếu Import/Export
2. ❌ **Không được**: Xóa bất kỳ, Quản lý Suppliers/Warehouses, Truy cập Users

### UI Guidelines:

-   **Disabled button**: Màu xám (`btn-secondary`) + `disabled` attribute + icon 🔒
-   **View-only**: Text "👁️ Chỉ xem" màu xám (`text-muted`)
-   **Badge cảnh báo**: Màu vàng (`badge-warning`) cho "Chỉ xem"
-   **Role badge**: Admin (đỏ), Staff (xanh)

## 💡 Mở rộng

### Thêm role mới:

1. Cập nhật ENUM trong bảng `users`
2. Thêm hàm `is_<role>()` trong auth_check.php
3. Cập nhật logic trong các hàm `can_*()`

### Thêm module mới:

1. Tạo handler files với auth_check
2. Thêm điều kiện trong `can_*()` functions
3. Cập nhật UI với conditional rendering

---

**Hệ thống phân quyền hoàn tất! ✅**

Bạn có thể bắt đầu test ngay với tài khoản admin và staff để kiểm tra chức năng.
