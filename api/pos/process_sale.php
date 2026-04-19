<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

$payload = getJsonPayload();
$cashierId = (int) ($payload['cashier_id'] ?? 2);
$saleType = ($payload['sale_type'] ?? 'retail') === 'wholesale' ? 'wholesale' : 'retail';
$items = $payload['items'] ?? [];

if (!is_array($items) || count($items) === 0) {
    jsonResponse(['status' => 'error', 'message' => 'Add at least one product before confirming the sale.'], 422);
}

try {
    $pdo->beginTransaction();

    $saleStatement = $pdo->prepare("
        INSERT INTO sales (cashier_id, sale_type, total_amount, total_profit)
        VALUES (?, ?, 0, 0)
    ");
    $saleStatement->execute([$cashierId, $saleType]);
    $saleId = (int) $pdo->lastInsertId();

    $totalAmount = 0.0;
    $totalProfit = 0.0;

    foreach ($items as $item) {
        $productId = (int) ($item['product_id'] ?? 0);
        $quantity = (int) ($item['qty'] ?? 0);

        if ($productId <= 0 || $quantity <= 0) {
            throw new RuntimeException('Each cart item must have a valid product and quantity.');
        }

        $productStatement = $pdo->prepare("
            SELECT id, name, cost_price, retail_price, wholesale_price, packs_per_box, stock_qty
            FROM products
            WHERE id = ?
            FOR UPDATE
        ");
        $productStatement->execute([$productId]);
        $product = $productStatement->fetch();

        if (!$product) {
            throw new RuntimeException('A selected product no longer exists.');
        }

        $packsPerBoxValue = max(1, (int) $product['packs_per_box']);
        $stockToDeduct = $saleType === 'wholesale'
            ? $quantity * $packsPerBoxValue
            : $quantity;

        if ((int) $product['stock_qty'] < $stockToDeduct) {
            $unitLabel = $saleType === 'wholesale' ? 'box' : 'pack';
            throw new RuntimeException('Insufficient stock for ' . $product['name'] . ' in ' . $unitLabel . ' quantity.');
        }

        $sellingPrice = $saleType === 'wholesale'
            ? (float) $product['wholesale_price']
            : (float) $product['retail_price'];

        $costBasis = $saleType === 'wholesale'
            ? (float) $product['cost_price'] * $packsPerBoxValue
            : (float) $product['cost_price'];

        $subtotal = $sellingPrice * $quantity;
        $profit = ($sellingPrice - $costBasis) * $quantity;

        $itemStatement = $pdo->prepare("
            INSERT INTO sale_items (sale_id, product_id, qty, unit_price, subtotal, profit)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $itemStatement->execute([$saleId, $productId, $quantity, $sellingPrice, $subtotal, $profit]);

        $updateProduct = $pdo->prepare("
            UPDATE products
            SET stock_qty = stock_qty - ?, updated_at = CURRENT_TIMESTAMP
            WHERE id = ?
        ");
        $updateProduct->execute([$stockToDeduct, $productId]);

        $movementStatement = $pdo->prepare("
            INSERT INTO stock_movements (product_id, movement_type, quantity, notes)
            VALUES (?, 'sale', ?, ?)
        ");
        $movementStatement->execute([$productId, $quantity, 'Auto-deducted from POS sale #' . $saleId]);

        $totalAmount += $subtotal;
        $totalProfit += $profit;
    }

    $finalizeStatement = $pdo->prepare("
        UPDATE sales
        SET total_amount = ?, total_profit = ?
        WHERE id = ?
    ");
    $finalizeStatement->execute([$totalAmount, $totalProfit, $saleId]);

    $pdo->commit();

    jsonResponse([
        'status' => 'success',
        'message' => 'Sale recorded successfully.',
        'data' => [
            'sale_id' => $saleId,
            'total_amount' => $totalAmount,
            'total_profit' => $totalProfit,
        ],
    ]);
} catch (Throwable $throwable) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    jsonResponse([
        'status' => 'error',
        'message' => 'Unable to complete the sale.',
        'details' => $throwable->getMessage(),
    ], 500);
}
