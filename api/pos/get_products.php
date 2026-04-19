<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

try {
    $products = $pdo->query("
        SELECT id, sku, name, cost_price, retail_price, wholesale_price, packs_per_box, stock_qty, low_stock_threshold
        FROM products
        WHERE stock_qty > 0
        ORDER BY name ASC
    ")->fetchAll();

    $dashboard = $pdo->query("
        SELECT
            COALESCE(SUM(total_amount), 0) AS sales_today,
            COUNT(*) AS transactions_today
        FROM sales
        WHERE DATE(created_at) = CURDATE()
    ")->fetch();

    $history = $pdo->query("
        SELECT s.id, s.sale_type, s.total_amount, s.total_profit, s.created_at, u.username AS cashier_name
        FROM sales s
        LEFT JOIN users u ON u.id = s.cashier_id
        ORDER BY s.created_at DESC
        LIMIT 10
    ")->fetchAll();

    jsonResponse([
        'status' => 'success',
        'data' => [
            'products' => $products,
            'dashboard' => [
                'sales_today' => (float) ($dashboard['sales_today'] ?? 0),
                'transactions_today' => (int) ($dashboard['transactions_today'] ?? 0),
            ],
            'history' => $history,
        ],
    ]);
} catch (Throwable $throwable) {
    jsonResponse([
        'status' => 'error',
        'message' => 'Unable to load POS data.',
        'details' => $throwable->getMessage(),
    ], 500);
}
