<?php
// Xử lý đăng xuất
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/system_logger.php';

$username = $_SESSION['username'] ?? 'Unknown';

// Ghi log đăng xuất
if (isset($_SESSION['user_id'])) {
 log_logout($pdo, $username);
}

session_unset();
session_destroy();
header('Location: login.php');
exit;
