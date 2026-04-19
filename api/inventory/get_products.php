<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

try {
    $products = $pdo->query("
        SELECT id, sku, name, cost_price, retail_price, wholesale_price, packs_per_box, stock_qty, low_stock_threshold, updated_at
        FROM products
        ORDER BY name ASC
    ")->fetchAll();

    $stats = $pdo->query("
        SELECT
            COUNT(*) AS total_products,
            SUM(CASE WHEN stock_qty <= low_stock_threshold THEN 1 ELSE 0 END) AS low_stock_items,
            SUM(stock_qty) AS total_units
        FROM products
    ")->fetch();

    $recentUpdates = $pdo->query("
        SELECT id, sku, name, stock_qty, updated_at
        FROM products
        ORDER BY updated_at DESC, name ASC
        LIMIT 6
    ")->fetchAll();

    jsonResponse([
        'status' => 'success',
        'data' => [
            'products' => $products,
            'stats' => [
                'total_products' => (int) ($stats['total_products'] ?? 0),
                'low_stock_items' => (int) ($stats['low_stock_items'] ?? 0),
                'total_units' => (int) ($stats['total_units'] ?? 0),
            ],
            'recent_updates' => $recentUpdates,
        ],
    ]);
} catch (Throwable $throwable) {
    jsonResponse([
        'status' => 'error',
        'message' => 'Unable to load inventory records.',
        'details' => $throwable->getMessage(),
    ], 500);
}
