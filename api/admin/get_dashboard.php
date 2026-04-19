<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

try {
    $todaySales = $pdo->query("
        SELECT COALESCE(SUM(total_amount), 0) AS total_sales,
               COALESCE(SUM(total_profit), 0) AS total_profit,
               COUNT(*) AS transaction_count
        FROM sales
        WHERE DATE(created_at) = CURDATE()
    ")->fetch();

    $monthlySummary = $pdo->query("
        SELECT DATE_FORMAT(created_at, '%b') AS month_label,
               MONTH(created_at) AS month_number,
               YEAR(created_at) AS year_number,
               COALESCE(SUM(total_amount), 0) AS total_sales,
               COALESCE(SUM(total_profit), 0) AS total_profit
        FROM sales
        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH)
        GROUP BY YEAR(created_at), MONTH(created_at)
        ORDER BY YEAR(created_at), MONTH(created_at)
    ")->fetchAll();

    $dailySales = $pdo->query("
        SELECT DATE_FORMAT(created_at, '%a') AS label,
               DATE(created_at) AS sale_date,
               COALESCE(SUM(total_amount), 0) AS sales_total,
               COALESCE(SUM(total_profit), 0) AS profit_total
        FROM sales
        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
        GROUP BY DATE(created_at)
        ORDER BY sale_date
    ")->fetchAll();

    $lowStocks = $pdo->query("
        SELECT id, sku, name, stock_qty, low_stock_threshold
        FROM products
        WHERE stock_qty <= low_stock_threshold
        ORDER BY stock_qty ASC, name ASC
        LIMIT 8
    ")->fetchAll();

    $topSelling = $pdo->query("
        SELECT p.name,
               p.sku,
               SUM(si.qty) AS total_qty,
               SUM(si.subtotal) AS total_sales
        FROM sale_items si
        INNER JOIN products p ON p.id = si.product_id
        GROUP BY si.product_id, p.name, p.sku
        ORDER BY total_qty DESC, total_sales DESC
        LIMIT 5
    ")->fetchAll();

    $recentTransactions = $pdo->query("
        SELECT s.id,
               s.sale_type,
               s.total_amount,
               s.total_profit,
               s.created_at,
               u.username AS cashier_name
        FROM sales s
        LEFT JOIN users u ON u.id = s.cashier_id
        ORDER BY s.created_at DESC
        LIMIT 8
    ")->fetchAll();

    $inventoryStatus = $pdo->query("
        SELECT
            COUNT(*) AS total_products,
            SUM(CASE WHEN stock_qty <= low_stock_threshold THEN 1 ELSE 0 END) AS low_stock_count,
            SUM(stock_qty) AS total_stocks
        FROM products
    ")->fetch();

    jsonResponse([
        'status' => 'success',
        'data' => [
            'today' => [
                'sales' => (float) $todaySales['total_sales'],
                'profit' => (float) $todaySales['total_profit'],
                'transactions' => (int) $todaySales['transaction_count'],
            ],
            'monthly_summary' => $monthlySummary,
            'daily_overview' => $dailySales,
            'low_stocks' => $lowStocks,
            'top_selling' => $topSelling,
            'recent_transactions' => $recentTransactions,
            'inventory_status' => [
                'total_products' => (int) ($inventoryStatus['total_products'] ?? 0),
                'low_stock_count' => (int) ($inventoryStatus['low_stock_count'] ?? 0),
                'total_stocks' => (int) ($inventoryStatus['total_stocks'] ?? 0),
            ],
        ],
    ]);
} catch (Throwable $throwable) {
    jsonResponse([
        'status' => 'error',
        'message' => 'Unable to load admin dashboard data.',
        'details' => $throwable->getMessage(),
    ], 500);
}
