<?php
session_start();
require_once 'config/database.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Xử lý khi nhấn nút "Hoàn tất"
if (isset($_GET['complete_order_id'])) {
    $order_id = $_GET['complete_order_id'];

    // Cập nhật trạng thái đơn hàng thành "completed"
    $sql = "UPDATE orders SET status = 'completed' WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$order_id]);

    // Chuyển hướng về trang quản lý đơn hàng
    header('Location: manage_orders.php');
    exit();
}

// Xử lý khi nhấn nút "Xem"
if (isset($_GET['view_order_id'])) {
    $order_id = $_GET['view_order_id'];

    // Lấy thông tin đơn hàng
    $sql_order = "
        SELECT orders.*, users.username AS customer_username 
        FROM orders
        JOIN users ON orders.user_id = users.id
        WHERE orders.id = ?
    ";
    $stmt = $pdo->prepare($sql_order);
    $stmt->execute([$order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    // Lấy chi tiết sản phẩm trong đơn hàng
    $sql_order_details = "
        SELECT order_details.*, products.name AS product_name 
        FROM order_details
        JOIN products ON order_details.product_id = products.id
        WHERE order_details.order_id = ?
    ";
    $stmt = $pdo->prepare($sql_order_details);
    $stmt->execute([$order_id]);
    $order_details = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Hiển thị chi tiết đơn hàng
    ?>
    <!DOCTYPE html>
    <html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Chi tiết đơn hàng</title>
    </head>
    <body>
        <h1>Chi tiết đơn hàng</h1>
        <p><strong>Mã đơn hàng:</strong> <?php echo htmlspecialchars($order['id']); ?></p>
        <p><strong>Khách hàng:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
        <p><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
        <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
        <p><strong>Tổng giá trị:</strong> ₫<?php echo number_format($order['total_price'], 0, ',', '.'); ?></p>
        <p><strong>Ngày đặt hàng:</strong> <?php echo htmlspecialchars($order['order_date']); ?></p>
        <h2>Sản phẩm trong đơn hàng</h2>
        <ul>
            <?php foreach ($order_details as $item): ?>
                <li>
                    <strong>Tên sản phẩm:</strong> <?php echo htmlspecialchars($item['product_name']); ?><br>
                    <strong>Số lượng:</strong> <?php echo $item['quantity']; ?><br>
                    <strong>Giá:</strong> ₫<?php echo number_format($item['price'], 0, ',', '.'); ?><br>
                </li>
            <?php endforeach; ?>
        </ul>
        <a href="manage_orders.php">Quay lại</a>
    </body>
    </html>
    <?php
    exit();
}

// Lấy danh sách đơn hàng đang giao
$sql = "
    SELECT 
        orders.id AS order_id, 
        users.username AS customer_name, 
        orders.total_price, 
        orders.order_date 
    FROM orders
    JOIN users ON orders.user_id = users.id
    WHERE orders.status = 'delivered'
    ORDER BY orders.order_date DESC
";
$stmt = $pdo->query($sql);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý đơn hàng đang giao</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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
            padding: 5px 10px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .btn-success {
            background-color: #28a745;
        }
        .btn-success:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Quản lý đơn hàng đang giao</h1>
        <?php if (empty($orders)): ?>
            <p>Không có đơn hàng nào đang giao.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Mã đơn hàng</th>
                        <th>Khách hàng</th>
                        <th>Tổng giá trị</th>
                        <th>Ngày đặt hàng</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                            <td>₫<?php echo number_format($order['total_price'], 0, ',', '.'); ?></td>
                            <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                            <td>
                                <a href="manage_orders.php?view_order_id=<?php echo $order['order_id']; ?>" class="btn">Xem</a>
                                <a href="manage_orders.php?complete_order_id=<?php echo $order['order_id']; ?>" class="btn btn-success">Hoàn tất</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>