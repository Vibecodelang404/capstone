<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

$payload = getJsonPayload();
$mode = $payload['mode'] ?? 'adjust';
$productId = (int) ($payload['product_id'] ?? 0);
$quantity = (int) ($payload['quantity'] ?? 0);
$name = trim((string) ($payload['name'] ?? ''));
$sku = trim((string) ($payload['sku'] ?? ''));
$costPrice = (float) ($payload['cost_price'] ?? 0);
$retailPrice = (float) ($payload['retail_price'] ?? 0);
$wholesalePrice = (float) ($payload['wholesale_price'] ?? 0);
$packsPerBox = (int) ($payload['packs_per_box'] ?? 12);
$threshold = (int) ($payload['low_stock_threshold'] ?? 10);

try {
    if ($mode === 'create') {
        if ($name === '' || $sku === '' || $costPrice <= 0 || $retailPrice <= 0 || $wholesalePrice <= 0 || $packsPerBox <= 0) {
            jsonResponse(['status' => 'error', 'message' => 'Please complete the new product form.'], 422);
        }

        $statement = $pdo->prepare("
            INSERT INTO products (sku, name, cost_price, retail_price, wholesale_price, packs_per_box, stock_qty, low_stock_threshold)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $statement->execute([$sku, $name, $costPrice, $retailPrice, $wholesalePrice, $packsPerBox, max(0, $quantity), max(1, $threshold)]);

        jsonResponse([
            'status' => 'success',
            'message' => 'Product added successfully.',
            'product_id' => (int) $pdo->lastInsertId(),
        ]);
    }

    if ($productId <= 0 || $quantity <= 0) {
        jsonResponse(['status' => 'error', 'message' => 'Product and quantity are required.'], 422);
    }

    $pdo->beginTransaction();

    $productStatement = $pdo->prepare("SELECT id, stock_qty FROM products WHERE id = ? FOR UPDATE");
    $productStatement->execute([$productId]);
    $product = $productStatement->fetch();

    if (!$product) {
        throw new RuntimeException('Product not found.');
    }

    if ($mode === 'deduct' && (int) $product['stock_qty'] < $quantity) {
        throw new RuntimeException('Not enough stock to deduct that quantity.');
    }

    $operator = $mode === 'deduct' ? '-' : '+';
    $updateStatement = $pdo->prepare("UPDATE products SET stock_qty = stock_qty {$operator} ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $updateStatement->execute([$quantity, $productId]);

    $movementType = $mode === 'deduct' ? 'deduct' : 'restock';
    $movementStatement = $pdo->prepare("
        INSERT INTO stock_movements (product_id, movement_type, quantity, notes)
        VALUES (?, ?, ?, ?)
    ");
    $movementStatement->execute([
        $productId,
        $movementType,
        $quantity,
        trim((string) ($payload['notes'] ?? 'Manual stock update')),
    ]);

    $pdo->commit();

    jsonResponse([
        'status' => 'success',
        'message' => $mode === 'deduct' ? 'Stock deducted successfully.' : 'Stock updated successfully.',
    ]);
} catch (Throwable $throwable) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    jsonResponse([
        'status' => 'error',
        'message' => 'Unable to update stock.',
        'details' => $throwable->getMessage(),
    ], 500);
}
