<?php
// Products Model - Database operations
// File này chứa các hàm truy vấn DB; gọi từ modules/products/list.php hoặc API.

// Lấy tất cả sản phẩm (kèm tên danh mục nếu có)
function fw_products_get_all(PDO $pdo): array
{
    try {
        // LEFT JOIN để vẫn lấy sản phẩm dù không có danh mục
        $stmt = $pdo->query("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            ORDER BY p.id DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Ghi log lỗi; trả về mảng rỗng để view không vỡ trang
        error_log('fw_products_get_all error: ' . $e->getMessage());
        return [];
    }
}

// Lấy một sản phẩm theo ID; trả về null nếu không tìm thấy
function fw_products_get_by_id(PDO $pdo, int $id): ?array
{
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    } catch (PDOException $e) {
        error_log('fw_products_get_by_id error: ' . $e->getMessage());
        return null;
    }
}

// Tạo sản phẩm mới; $data là mảng associative từ form
// Trả về ['success'=>true,'id'=>...] hoặc ['success'=>false,'error'=>...]
function fw_products_create(PDO $pdo, array $data): array
{
    try {
        $stmt = $pdo->prepare("
            INSERT INTO products (code, name, category_id, price, size, color, description, image, created_at) 
            VALUES (:code, :name, :category_id, :price, :size, :color, :description, :image, NOW())
        ");
        $stmt->execute([
            ':code' => $data['code'] ?? '',
            ':name' => $data['name'] ?? '',
            ':category_id' => (int)($data['category_id'] ?? 0),
            ':price' => (float)($data['price'] ?? 0),
            ':size' => $data['size'] ?? null,
            ':color' => $data['color'] ?? null,
            ':description' => $data['description'] ?? null,
            ':image' => $data['image'] ?? null,
        ]);
        return ['success' => true, 'id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        // Ghi log và trả lỗi có thể dùng hiển thị cho dev
        error_log('fw_products_create error: ' . $e->getMessage());
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Cập nhật sản phẩm theo id; dữ liệu giống create
function fw_products_update(PDO $pdo, int $id, array $data): array
{
    try {
        $stmt = $pdo->prepare("
            UPDATE products 
            SET code = :code, name = :name, category_id = :category_id, 
                price = :price, size = :size, color = :color, 
                description = :description, image = :image
            WHERE id = :id
        ");
        $stmt->execute([
            ':id' => $id,
            ':code' => $data['code'] ?? '',
            ':name' => $data['name'] ?? '',
            ':category_id' => (int)($data['category_id'] ?? 0),
            ':price' => (float)($data['price'] ?? 0),
            ':size' => $data['size'] ?? null,
            ':color' => $data['color'] ?? null,
            ':description' => $data['description'] ?? null,
            ':image' => $data['image'] ?? null,
        ]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log('fw_products_update error: ' . $e->getMessage());
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Xóa sản phẩm theo id
function fw_products_delete(PDO $pdo, int $id): array
{
    try {
        // Kiểm tra xem có tồn kho không
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM stock WHERE product_id = :id");
        $stmt->execute([':id' => $id]);
        $stock_count = $stmt->fetchColumn();

        if ($stock_count > 0) {
            return ['success' => false, 'error' => 'Không thể xóa sản phẩm vì còn tồn kho tại ' . $stock_count . ' kho hàng'];
        }

        // Kiểm tra xem có trong phiếu nhập không
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM import_details WHERE product_id = :id");
        $stmt->execute([':id' => $id]);
        $import_count = $stmt->fetchColumn();

        if ($import_count > 0) {
            return ['success' => false, 'error' => 'Không thể xóa sản phẩm vì có ' . $import_count . ' phiếu nhập đang sử dụng'];
        }

        // Kiểm tra xem có trong phiếu xuất không
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM export_details WHERE product_id = :id");
        $stmt->execute([':id' => $id]);
        $export_count = $stmt->fetchColumn();

        if ($export_count > 0) {
            return ['success' => false, 'error' => 'Không thể xóa sản phẩm vì có ' . $export_count . ' phiếu xuất đang sử dụng'];
        }

        $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log('fw_products_delete error: ' . $e->getMessage());
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Lấy danh sách danh mục (dùng cho dropdown khi tạo/sửa)
function fw_categories_get_all(PDO $pdo): array
{
    try {
        $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log('fw_categories_get_all error: ' . $e->getMessage());
        return [];
    }
}
