# 🏪 Fashion Warehouse - Hệ thống Quản lý Kho Thời trang

Hệ thống quản lý kho hàng thời trang với đầy đủ chức năng nhập, xuất, tồn kho, báo cáo và phân quyền người dùng.

![PHP](https://img.shields.io/badge/PHP-7.4%2B-blue)
![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-orange)
![Bootstrap](https://img.shields.io/badge/Bootstrap-4-purple)
![License](https://img.shields.io/badge/License-MIT-green)

## 📋 Mục lục

-   [Tính năng chính](#-tính-năng-chính)
-   [Công nghệ sử dụng](#-công-nghệ-sử-dụng)
-   [Yêu cầu hệ thống](#-yêu-cầu-hệ-thống)
-   [Cài đặt](#-cài-đặt)
-   [Cấu trúc thư mục](#-cấu-trúc-thư-mục)
-   [Hướng dẫn sử dụng](#-hướng-dẫn-sử-dụng)
-   [Phân quyền](#-phân-quyền)
-   [Database Schema](#-database-schema)
-   [API Functions](#-api-functions)
-   [Screenshots](#-screenshots)

## ✨ Tính năng chính

### 🗂️ Quản lý danh mục

-   **Sản phẩm**: Thêm/Sửa/Xóa sản phẩm với thông tin đầy đủ (mã, tên, giá, size, màu, ảnh, danh mục)
-   **Danh mục**: Phân loại sản phẩm theo ngành hàng
-   **Nhà cung cấp**: Quản lý thông tin nhà cung cấp
-   **Kho hàng**: Quản lý nhiều kho, chi nhánh

### 📦 Quản lý nhập/xuất kho

-   **Phiếu nhập kho**: Nhập hàng từ nhà cung cấp
-   **Phiếu xuất kho**: Xuất bán hoặc chuyển kho
-   **Tự động cập nhật tồn kho**: Real-time inventory tracking
-   **Lịch sử biến động**: Inventory log chi tiết mọi thao tác

### 📊 Báo cáo & Thống kê

-   **Dashboard**: Tổng quan doanh số, tồn kho, thống kê
-   **Báo cáo tồn kho**: Theo từng kho, cảnh báo hàng sắp hết
-   **Lịch sử giao dịch**: Audit trail đầy đủ
-   **System logs**: Ghi lại mọi hành động trong hệ thống

### 👥 Phân quyền người dùng

-   **Admin**: Toàn quyền CRUD tất cả modules
-   **Staff**: Quyền hạn giới hạn (không xóa, view-only một số module)
-   **UI disabled buttons**: Nút bị disable rõ ràng khi không có quyền
-   **Backend validation**: Bảo mật 3 lớp (navigation, UI, backend)

## 🛠️ Công nghệ sử dụng

### Backend

-   **PHP 7.4+**: Core language
-   **PDO**: Database abstraction layer
-   **MVC Pattern**: Tổ chức code rõ ràng
-   **Session-based Auth**: Quản lý phiên đăng nhập

### Frontend

-   **Bootstrap 4**: Responsive UI framework
-   **jQuery**: DOM manipulation
-   **DataTables**: Bảng dữ liệu với phân trang, tìm kiếm
-   **FontAwesome**: Icon library
-   **SB Admin 2**: Admin template

### Database

-   **MySQL 8.0+**: Relational database
-   **Foreign Keys**: Ràng buộc toàn vẹn dữ liệu
-   **JSON fields**: Lưu trữ old/new values trong logs

### Security

-   **Password Hashing**: bcrypt algorithm
-   **Prepared Statements**: Chống SQL Injection
-   **CSRF Protection**: Form validation
-   **Role-based Access Control (RBAC)**: Phân quyền chi tiết

## 💻 Yêu cầu hệ thống

-   **Web Server**: Apache 2.4+ / Nginx
-   **PHP**: 7.4 hoặc cao hơn
    -   Extensions: PDO, PDO_MySQL, GD/Imagick (cho xử lý ảnh)
-   **MySQL**: 8.0 hoặc cao hơn
-   **Composer** (optional): Quản lý dependencies

**Khuyến nghị**: Sử dụng **Laragon** (Windows) hoặc **XAMPP** để cài đặt nhanh môi trường.

## 📥 Cài đặt

### 1. Clone hoặc tải project

```bash
git clone https://github.com/your-repo/fashion_warehouse.git
cd fashion_warehouse
```

### 2. Cấu hình database

**Tạo database:**

```bash
mysql -u root -p
```

```sql
CREATE DATABASE fashion_warehouse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

**Import database:**

```bash
mysql -u root -p fashion_warehouse < fashion_warehouse.sql
```

Hoặc dùng **phpMyAdmin** / **MySQL Workbench**:

-   Chọn database `fashion_warehouse`
-   Import file `fashion_warehouse.sql`

### 3. Cấu hình kết nối

Chỉnh sửa `includes/db.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'fashion_warehouse');
define('DB_USER', 'root');
define('DB_PASS', ''); // Mật khẩu MySQL của bạn
```

### 4. Tạo thư mục upload

```bash
mkdir -p assets/upload
chmod 755 assets/upload
```

### 5. Chạy ứng dụng

Truy cập: `http://localhost/fashion_warehouse/`

**Tài khoản mặc định:**

| Username    | Password | Role  |
| ----------- | -------- | ----- |
| admin       | admin123 | Admin |
| nv-ngoctram | 123456   | Staff |

## 📁 Cấu trúc thư mục

```
fashion_warehouse/
├── api/                      # API endpoints
│   ├── category_api.php
│   ├── product_api.php
│   ├── import_api.php
│   └── export_api.php
├── assets/                   # Static resources
│   ├── css/
│   ├── js/
│   ├── img/
│   ├── upload/              # User uploads
│   └── theme_bootstrap/     # SB Admin 2 theme
├── includes/                # Core includes
│   ├── db.php              # Database connection
│   ├── auth_check.php      # Authorization functions
│   ├── system_logger.php   # Logging functions
│   ├── header.php
│   ├── footer.php
│   └── sidebar.php
├── modules/                 # Feature modules (MVC)
│   ├── categories/
│   │   ├── list.php
│   │   ├── add.php
│   │   ├── edit.php
│   │   └── delete.php
│   ├── products/
│   │   ├── list.php
│   │   ├── add.php
│   │   ├── edit.php
│   │   ├── delete.php
│   │   └── model.php
│   ├── import/
│   │   ├── create.php
│   │   ├── list.php
│   │   └── view.php
│   ├── export/
│   │   ├── create.php
│   │   ├── list.php
│   │   └── view.php
│   ├── stock/
│   ├── suppliers/
│   ├── warehouses/
│   ├── users/
│   └── dashboard/
├── index.php               # Dashboard
├── login.php              # Login page
├── logout.php             # Logout handler
├── products.php           # Products management
├── categories.php         # Categories management
├── suppliers.php          # Suppliers management
├── warehouses.php         # Warehouses management
├── users.php             # Users management
├── import.php            # Import receipts
├── export.php            # Export receipts
├── stock.php             # Stock overview
├── fashion_warehouse.sql  # Database dump
└── README.md             # Documentation
```

## 📖 Hướng dẫn sử dụng

### Đăng nhập

1. Truy cập `http://localhost/fashion_warehouse/login.php`
2. Nhập username và password
3. Click **Đăng nhập**

### Quản lý sản phẩm

**Thêm sản phẩm:**

1. Vào menu **Sản phẩm**
2. Click **Thêm sản phẩm**
3. Điền thông tin: Mã, Tên, Danh mục, Giá, Size, Màu
4. Upload ảnh (optional)
5. Click **Thêm**

**Thêm nhiều sản phẩm:**

1. Click **Thêm nhiều sản phẩm**
2. Nhập thông tin từng dòng
3. Click **+** để thêm dòng mới
4. Click **Lưu tất cả**

**Sửa/Xóa sản phẩm:**

-   Click nút **Sửa** hoặc **Xóa** trong bảng danh sách

### Quản lý nhập kho

1. Vào menu **Phiếu nhập**
2. Click **Tạo phiếu nhập**
3. Chọn **Nhà cung cấp** và **Kho nhập**
4. Thêm sản phẩm: Chọn sản phẩm, nhập số lượng, giá nhập
5. Click **Lưu phiếu nhập**

→ Tồn kho tự động cập nhật

### Quản lý xuất kho

**Xuất bán:**

1. Vào menu **Phiếu xuất**
2. Click **Tạo phiếu xuất**
3. Chọn **Loại: Xuất bán**
4. Chọn **Kho xuất**
5. Thêm sản phẩm và số lượng
6. Click **Lưu phiếu xuất**

**Chuyển kho:**

1. Chọn **Loại: Chuyển kho**
2. Chọn **Kho nguồn** và **Kho đích**
3. Thêm sản phẩm và số lượng
4. Click **Lưu phiếu chuyển**

### Xem báo cáo

**Dashboard:**

-   Trang chủ hiển thị tổng quan doanh số, tồn kho, thống kê

**Tồn kho:**

-   Menu **Tồn kho** → Xem số lượng tồn theo từng kho
-   Tab **Hàng sắp hết** → Danh sách sản phẩm < 10 (cảnh báo)

**Lịch sử:**

-   Menu **Lịch sử biến động** → Xem mọi thao tác nhập/xuất

## 🔐 Phân quyền

### Admin (Toàn quyền)

| Module       | Create | Read | Update | Delete |
| ------------ | :----: | :--: | :----: | :----: |
| Sản phẩm     |   ✅   |  ✅  |   ✅   |   ✅   |
| Danh mục     |   ✅   |  ✅  |   ✅   |   ✅   |
| Nhà cung cấp |   ✅   |  ✅  |   ✅   |   ✅   |
| Kho hàng     |   ✅   |  ✅  |   ✅   |   ✅   |
| Người dùng   |   ✅   |  ✅  |   ✅   |   ✅   |
| Phiếu nhập   |   ✅   |  ✅  |   -    |   ✅   |
| Phiếu xuất   |   ✅   |  ✅  |   -    |   ✅   |
| Tồn kho      |   -    |  ✅  |   -    |   -    |

### Staff (Hạn chế)

| Module       | Create | Read | Update | Delete |
| ------------ | :----: | :--: | :----: | :----: |
| Sản phẩm     |   ✅   |  ✅  |   ✅   |   ❌   |
| Danh mục     |   ✅   |  ✅  |   ✅   |   ❌   |
| Nhà cung cấp |   ❌   |  ✅  |   ❌   |   ❌   |
| Kho hàng     |   ❌   |  ✅  |   ❌   |   ❌   |
| Người dùng   |   ❌   |  ❌  |   ❌   |   ❌   |
| Phiếu nhập   |   ✅   |  ✅  |   -    |   ❌   |
| Phiếu xuất   |   ✅   |  ✅  |   -    |   ❌   |
| Tồn kho      |   -    |  ✅  |   -    |   -    |

**Ghi chú:**

-   ❌ Staff: Nút bị **disabled** (xám + icon 🔒)
-   👁️ Nhà cung cấp/Kho hàng: Staff chỉ xem (hiển thị "Chỉ xem")
-   🚫 Menu "Người dùng" bị **ẩn hoàn toàn** với Staff

## 🗄️ Database Schema

### Bảng chính

**users** - Người dùng

-   `id`, `username`, `password`, `role` (admin/staff)

**categories** - Danh mục

-   `id`, `name`

**products** - Sản phẩm

-   `id`, `code`, `name`, `category_id`, `price`, `size`, `color`, `description`, `image`

**suppliers** - Nhà cung cấp

-   `id`, `name`, `phone`, `email`, `address`, `note`

**warehouses** - Kho hàng

-   `id`, `name`, `address`, `note`

**stock** - Tồn kho

-   `id`, `product_id`, `warehouse_id`, `quantity`

**import_receipts** - Phiếu nhập

-   `id`, `code`, `supplier_id`, `warehouse_id`, `created_by`, `created_at`

**import_details** - Chi tiết phiếu nhập

-   `id`, `receipt_id`, `product_id`, `quantity`, `price`

**export_receipts** - Phiếu xuất

-   `id`, `code`, `type` (sale/transfer), `warehouse_from`, `warehouse_to`, `created_by`, `created_at`

**export_details** - Chi tiết phiếu xuất

-   `id`, `receipt_id`, `product_id`, `quantity`, `price`

**inventory_log** - Lịch sử biến động

-   `id`, `product_id`, `warehouse_id`, `change_type`, `quantity`, `receipt_code`, `created_by`, `created_at`

**system_logs** - Logs hệ thống

-   `id`, `user_id`, `action_type`, `module`, `record_id`, `description`, `old_values`, `new_values`, `created_at`

## 🔧 API Functions

### Authorization (auth_check.php)

```php
is_admin(): bool                    // Kiểm tra admin
is_staff(): bool                    // Kiểm tra staff
can_create($module): bool           // Quyền tạo
can_update($module): bool           // Quyền sửa
can_delete($module): bool           // Quyền xóa
can_access($module): bool           // Quyền truy cập
can_manage($module): bool           // Quyền quản lý toàn bộ
require_admin(): void               // Bắt buộc admin
get_role_badge(): string            // Badge HTML vai trò
```

### System Logger (system_logger.php)

```php
log_login($pdo, $username)                                    // Ghi log đăng nhập
log_logout($pdo, $username)                                   // Ghi log đăng xuất
log_create($pdo, $module, $record_id, $desc, $new_values)   // Ghi log tạo
log_update($pdo, $module, $record_id, $desc, $old, $new)    // Ghi log sửa
log_delete($pdo, $module, $record_id, $desc, $old_values)   // Ghi log xóa
```

### Products Model (modules/products/model.php)

```php
fw_products_get_all($pdo): array           // Lấy tất cả sản phẩm
fw_categories_get_all($pdo): array         // Lấy tất cả danh mục
fw_product_upload_image($file): string     // Upload ảnh sản phẩm
```

## 📸 Screenshots

_(Thêm screenshots của các trang chính)_

### Dashboard

![Dashboard](docs/screenshots/dashboard.png)

### Quản lý sản phẩm

![Products](docs/screenshots/products.png)

### Phiếu nhập kho

![Import](docs/screenshots/import.png)

### Phiếu xuất kho

![Export](docs/screenshots/export.png)

## 🐛 Troubleshooting

### Lỗi kết nối database

```
Error: SQLSTATE[HY000] [2002] No connection could be made
```

**Giải pháp:**

-   Kiểm tra MySQL service đã chạy chưa
-   Kiểm tra lại thông tin trong `includes/db.php`

### Lỗi upload ảnh

```
Error: Failed to upload image
```

**Giải pháp:**

-   Kiểm tra quyền folder `assets/upload` (chmod 755)
-   Kiểm tra `php.ini`: `upload_max_filesize` và `post_max_size`

### Session bị mất khi reload

```
Bị đá về trang login
```

**Giải pháp:**

-   Kiểm tra `session.save_path` trong php.ini
-   Đảm bảo `session_start()` ở đầu mỗi file

## 🚀 Roadmap

### Version 2.0 (Q2 2026)

-   [ ] API RESTful cho mobile app
-   [ ] Export Excel/PDF báo cáo
-   [ ] Barcode/QR scanner
-   [ ] Email notifications

### Version 3.0 (Q4 2026)

-   [ ] AI dự đoán nhu cầu nhập hàng
-   [ ] Tích hợp POS system
-   [ ] Multi-warehouse sync realtime
-   [ ] Cloud deployment (AWS/Azure)

## 📄 License

MIT License - Xem file [LICENSE](LICENSE) để biết thêm chi tiết.

## 👥 Contributors

-   **Your Name** - Initial work - [GitHub](https://github.com/yourusername)

## 📞 Liên hệ

-   Email: your.email@example.com
-   Website: https://your-website.com
-   GitHub: https://github.com/yourusername/fashion_warehouse

---

**⭐ Nếu project này hữu ích, hãy star repo nhé!**
