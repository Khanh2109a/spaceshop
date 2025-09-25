<?php
session_start();
require_once 'config/database.php'; // Đảm bảo file này khởi tạo biến $pdo

// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy sản phẩm từ giỏ hàng và giá từ bảng products
$sql_cart = "
    SELECT cart.*, products.price, products.name, colors.name AS color_name, storage.size AS storage_size
    FROM cart 
    JOIN products ON cart.product_id = products.id 
    JOIN colors ON cart.color_id = colors.id
    JOIN storage ON cart.storage_id = storage.id   
    WHERE cart.user_id = ?
";
$stmt = $pdo->prepare($sql_cart);
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_price = 0;
foreach ($cart_items as $row) {
    $total_price += $row['price'] * $row['quantity']; // Tính tổng giá trị đơn hàng
}

// Kiểm tra nếu giỏ hàng trống
if (empty($cart_items)) {
    echo "Giỏ hàng của bạn đang trống!";
    exit();
}

// Xử lý khi người dùng gửi form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = $_POST['customer_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    try {
        // Bắt đầu transaction
        $pdo->beginTransaction();

        // Tạo đơn hàng mới trong bảng `orders`
        $sql_order = "INSERT INTO orders (user_id, total_price, order_date, status, customer_name, phone, address) 
                      VALUES (?, ?, NOW(), 'pending', ?, ?, ?)";
        $stmt = $pdo->prepare($sql_order);
        $stmt->execute([$user_id, $total_price, $customer_name, $phone, $address]);
        $order_id = $pdo->lastInsertId(); // Lấy ID của đơn hàng vừa tạo

        // Thêm chi tiết đơn hàng vào bảng `order_details`
        $sql_order_details = "INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql_order_details);

        foreach ($cart_items as $item) {
            $stmt->execute([$order_id, $item['product_id'], $item['quantity'], $item['price']]);
        }

        // Xóa giỏ hàng sau khi tạo đơn hàng
        //$sql_clear_cart = "DELETE FROM cart WHERE user_id = ?";
        //$stmt = $pdo->prepare($sql_clear_cart);
        //$stmt->execute([$user_id]);

        // Commit transaction
        $pdo->commit();

        // Chuyển hướng đến trang thanh toán
        header("Location: payment.php?order_id=$order_id");
        exit();
    } catch (Exception $e) {
        // Rollback nếu có lỗi
        $pdo->rollBack();
        die("Lỗi: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác nhận đơn hàng</title>
    <style>
        body {
            font-size: 18px; /* Tăng cỡ chữ */
        }
        h1 {
            font-size: 24px; /* Tăng cỡ chữ tiêu đề */
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
        }
        .form-group input {
            width: 80%;
            padding: 8px;
            font-size: 14px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            font-size: 18px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Xác nhận đơn hàng</h1>
    <p>Tổng giá trị: ₫<?php echo number_format($total_price, 0, ',', '.'); ?></p>
    <h2>Chi tiết đơn hàng:</h2>
    <ul>
        <?php foreach ($cart_items as $item): ?>
            <li>
                <strong>Tên sản phẩm:</strong> <?php echo htmlspecialchars($item['name']); ?><br>
                <strong>Số lượng:</strong> <?php echo $item['quantity']; ?><br>
                <strong>Giá:</strong> ₫<?php echo number_format($item['price'], 0, ',', '.'); ?><br>
                <strong>Màu sắc:</strong> <?php echo htmlspecialchars($item['color_name']); ?><br>
                <strong>Dung lượng:</strong> <?php echo htmlspecialchars($item['storage_size']); ?><br>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2>Thông tin khách hàng</h2>
    <form action="order.php" method="POST" onsubmit="return validateForm()">
        <div class="form-group">
            <label for="customer_name">Tên khách hàng:</label>
            <input type="text" id="customer_name" name="customer_name" required>
        </div>
        <div class="form-group">
            <label for="phone">Số điện thoại:</label>
            <input type="text" id="phone" name="phone" required>
        </div>
        <div class="form-group">
            <label for="address">Địa chỉ:</label>
            <input type="text" id="address" name="address" required>
        </div>
        <button type="submit" class="btn">Tiếp tục thanh toán</button>
    </form>

    <script>
        function validateForm() {
            const phone = document.getElementById('phone').value;
            if (phone.length !== 10 || isNaN(phone)) {
                alert('Số điện thoại phải là 10 chữ số.');
                return false;
            }
            return true;
        }
    </script>
</body>
</html>