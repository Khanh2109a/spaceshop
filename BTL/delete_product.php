<?php
session_start();
require_once 'config/database.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$id = $_GET['id'] ?? null;
if ($id) {
    try {
        // Bắt đầu transaction
        $pdo->beginTransaction();

        // Xóa hàng tồn kho liên quan đến sản phẩm
        $stmt = $pdo->prepare("DELETE FROM product_inventory WHERE product_id = ?");
        $stmt->execute([$id]);

        // Xóa sản phẩm
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);

        // Commit transaction
        $pdo->commit();
    } catch (PDOException $e) {
        // Rollback nếu có lỗi
        $pdo->rollBack();
        die('Lỗi: ' . $e->getMessage());
    }
}

header('Location: manage_products.php');
exit();
?>