<?php
// Suppliers Model - Database operations

// Lấy tất cả nhà cung cấp
function fw_suppliers_get_all(PDO $pdo): array
{
    try {
        $stmt = $pdo->query("SELECT * FROM suppliers ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log('fw_suppliers_get_all error: ' . $e->getMessage());
        return [];
    }
}

// Lấy một nhà cung cấp theo ID
function fw_suppliers_get_by_id(PDO $pdo, int $id): ?array
{
    try {
        $stmt = $pdo->prepare("SELECT * FROM suppliers WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    } catch (PDOException $e) {
        error_log('fw_suppliers_get_by_id error: ' . $e->getMessage());
        return null;
    }
}

// Tạo nhà cung cấp mới
function fw_suppliers_create(PDO $pdo, array $data): array
{
    try {
        $stmt = $pdo->prepare("
   INSERT INTO suppliers (name, phone, email, address, note, created_at) 
   VALUES (:name, :phone, :email, :address, :note, NOW())
  ");
        $stmt->execute([
            ':name' => $data['name'] ?? '',
            ':phone' => $data['phone'] ?? null,
            ':email' => $data['email'] ?? null,
            ':address' => $data['address'] ?? null,
            ':note' => $data['note'] ?? null,
        ]);
        return ['success' => true, 'id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        error_log('fw_suppliers_create error: ' . $e->getMessage());
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Cập nhật nhà cung cấp
function fw_suppliers_update(PDO $pdo, int $id, array $data): array
{
    try {
        $stmt = $pdo->prepare("
   UPDATE suppliers 
   SET name = :name, phone = :phone, email = :email, 
       address = :address, note = :note
   WHERE id = :id
  ");
        $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'] ?? '',
            ':phone' => $data['phone'] ?? null,
            ':email' => $data['email'] ?? null,
            ':address' => $data['address'] ?? null,
            ':note' => $data['note'] ?? null,
        ]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log('fw_suppliers_update error: ' . $e->getMessage());
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Xóa nhà cung cấp
function fw_suppliers_delete(PDO $pdo, int $id): array
{
    try {
        // Kiểm tra xem có phiếu nhập nào đang dùng nhà cung cấp này không
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM import_receipts WHERE supplier_id = :id");
        $stmt->execute([':id' => $id]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            return ['success' => false, 'error' => 'Không thể xóa nhà cung cấp vì còn ' . $count . ' phiếu nhập đang sử dụng'];
        }

        $stmt = $pdo->prepare("DELETE FROM suppliers WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log('fw_suppliers_delete error: ' . $e->getMessage());
        return ['success' => false, 'error' => $e->getMessage()];
    }
}
