<?php
session_start();
require_once 'config/database.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Lấy danh sách sản phẩm
$stmt = $pdo->query("
    SELECT p.id, p.name, p.price, p.image, 
           GROUP_CONCAT(DISTINCT c.name SEPARATOR ', ') AS colors,
           GROUP_CONCAT(DISTINCT s.size SEPARATOR ', ') AS storages
    FROM products p
    LEFT JOIN product_inventory pi ON p.id = pi.product_id
    LEFT JOIN colors c ON pi.color_id = c.id
    LEFT JOIN storage s ON pi.storage_id = s.id
    GROUP BY p.id
");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 1200px;
        }
        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 8px 12px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-btn:hover {
            background-color: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        .btn {
            padding: 8px 12px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .btn-danger {
            background-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #c82333;
        }
        .product-image {
            width: 100px;
            height: auto;
        }
        .action-buttons {
            display: flex;
            flex-direction: column; /* Sắp xếp các nút theo chiều dọc */
            justify-content: space-between; /* Đẩy nút lên góc trên và góc dưới */
            height: 100px; /* Chiều cao của ô chứa */
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Quay lại Dashboard</a>
        <h1>Quản lý sản phẩm</h1>
        <a href="add_product.php" class="btn">Thêm sản phẩm mới</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Màu sắc</th>
                    <th>Dung lượng</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td>
                            <?php if (!empty($product['image'])): ?>
                                <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="Hình ảnh sản phẩm" class="product-image">
                            <?php else: ?>
                                Không có hình ảnh
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td>₫<?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                        <td><?php echo htmlspecialchars($product['colors']); ?></td>
                        <td><?php echo htmlspecialchars($product['storages']); ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn">Sửa</a>
                                <a href="delete_product.php?id=<?php echo $product['id']; ?>" class="btn btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">Xóa</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>