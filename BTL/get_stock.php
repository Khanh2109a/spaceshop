<?php
require_once 'config/database.php';

$product_id = $_GET['product_id'] ?? 0;
$color_id = $_GET['color_id'] ?? 0;
$storage_id = $_GET['storage_id'] ?? 0;

header('Content-Type: application/json');

if ($product_id && $color_id && $storage_id) {
    $stmt = $pdo->prepare("
        SELECT stock 
        FROM product_inventory 
        WHERE product_id = ? AND color_id = ? AND storage_id = ?
    ");
    $stmt->execute([$product_id, $color_id, $storage_id]);
    $inventory = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode(['stock' => $inventory['stock'] ?? 0]);
} else {
    echo json_encode(['stock' => 0]);
}