<?php
// Trả về mảng thống kê dashboard
function fw_get_dashboard_stats(PDO $pdo): array
{
    $stats = [
        'totalProducts' => 0,
        'todayImports'  => 0,
        'todayExports'  => 0,
        'lowStockCount' => 0,
    ];

    try {
        // Tổng sản phẩm
        $stmt = $pdo->query('SELECT COUNT(*) FROM products');
        $stats['totalProducts'] = (int)$stmt->fetchColumn();

        // Phiếu nhập hôm nay
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM import_receipts WHERE DATE(created_at) = CURDATE()");
        $stmt->execute();
        $stats['todayImports'] = (int)$stmt->fetchColumn();

        // Phiếu xuất hôm nay
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM export_receipts WHERE DATE(created_at) = CURDATE()");
        $stmt->execute();
        $stats['todayExports'] = (int)$stmt->fetchColumn();

        // Sản phẩm sắp hết (ví dụ quantity < 10)
        $stmt = $pdo->query("SELECT COUNT(DISTINCT product_id) FROM stock WHERE quantity < 10");
        $stats['lowStockCount'] = (int)$stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log('fw_get_dashboard_stats error: ' . $e->getMessage());
        // trả về 0 như mặc định
    }

    return $stats;
}

// Lấy dữ liệu nhập/xuất 7 ngày gần đây cho biểu đồ
function fw_get_chart_import_export_7days(PDO $pdo): array
{
    $data = [
        'labels' => [],
        'imports' => [],
        'exports' => []
    ];

    try {
        // Lấy 7 ngày gần đây
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $data['labels'][] = date('d/m', strtotime($date));

            // Đếm số phiếu nhập
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM import_receipts WHERE DATE(created_at) = ?");
            $stmt->execute([$date]);
            $data['imports'][] = (int)$stmt->fetchColumn();

            // Đếm số phiếu xuất
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM export_receipts WHERE DATE(created_at) = ?");
            $stmt->execute([$date]);
            $data['exports'][] = (int)$stmt->fetchColumn();
        }
    } catch (PDOException $e) {
        error_log('fw_get_chart_import_export_7days error: ' . $e->getMessage());
    }

    return $data;
}

// Lấy dữ liệu sản phẩm theo danh mục cho biểu đồ tròn
function fw_get_chart_products_by_category(PDO $pdo): array
{
    $data = [
        'labels' => [],
        'values' => []
    ];

    try {
        $stmt = $pdo->query("
            SELECT c.name, COUNT(p.id) as count
            FROM categories c
            LEFT JOIN products p ON c.id = p.category_id
            GROUP BY c.id, c.name
            ORDER BY count DESC
            LIMIT 6
        ");
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($results as $row) {
            $data['labels'][] = $row['name'];
            $data['values'][] = (int)$row['count'];
        }
    } catch (PDOException $e) {
        error_log('fw_get_chart_products_by_category error: ' . $e->getMessage());
    }

    return $data;
}
