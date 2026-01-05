<?php
// Kiểm tra kết nối CSDL đơn giản
try {
    require_once __DIR__ . '/includes/db.php'; // sử dụng cấu hình hiện có
    // Nếu đến được đây thì includes/db.php không die() -> kết nối OK
    echo 'Kết nối thành công';
} catch (Throwable $e) {
    // Nếu includes/db.php dùng die() lỗi sẽ hiển thị trực tiếp; 
    // nếu có exception khác thì bắt ở đây
    echo 'Kết nối thất bại: ' . htmlspecialchars($e->getMessage());
}