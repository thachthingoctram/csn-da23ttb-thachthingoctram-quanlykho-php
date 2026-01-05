<?php
// File kết nối database MySQL - placeholder
// Thiết lập kết nối theo môi trường của bạn
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '123456';
$DB_NAME = 'fashion_warehouse';

try {
 $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8", $DB_USER, $DB_PASS);
 $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
 // Trong thực tế bạn sẽ xử lý lỗi an toàn hơn
 die('DB Connection failed: ' . $e->getMessage());
}
