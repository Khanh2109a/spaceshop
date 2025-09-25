<?php
session_start();
require_once 'config/database.php';

// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['order_id'] ?? null;

if (!$order_id) {
    echo "Không tìm thấy đơn hàng!";
    exit();
}

// Lấy thông tin từ bảng `order_details`
$sql = "
    SELECT 
        order_details.*, 
        cart.color_id, 
        cart.storage_id, 
        colors.name AS color_name, 
        storage.size AS storage_size, 
        products.name AS product_name, 
        (order_details.price * order_details.quantity) AS total_price
    FROM order_details
    JOIN products ON order_details.product_id = products.id
    LEFT JOIN cart ON cart.product_id = order_details.product_id AND cart.user_id = ?
    LEFT JOIN colors ON cart.color_id = colors.id
    LEFT JOIN storage ON cart.storage_id = storage.id
    WHERE order_details.order_id = ?
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id, $order_id]);
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($order_items)) {
    echo "Không tìm thấy sản phẩm trong đơn hàng.";
    exit();
}

// Tính tổng giá trị đơn hàng
$total_price = array_sum(array_map(function ($item) {
    return $item['price'] * $item['quantity'];
}, $order_items));

// Xử lý thanh toán
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'] ?? null;

    try {
        // Bắt đầu transaction
        $pdo->beginTransaction();

        // Kiểm tra và trừ hàng tồn kho
        foreach ($order_items as $item) {
            $product_id = $item['product_id'];
            $color_id = $item['color_id'];
            $storage_id = $item['storage_id'];
            $quantity = $item['quantity'];

            // Lấy số lượng hàng tồn kho hiện tại
            $inventory_sql = "
                SELECT stock 
                FROM product_inventory 
                WHERE product_id = ? AND color_id = ? AND storage_id = ?
            ";
            $inventory_stmt = $pdo->prepare($inventory_sql);
            $inventory_stmt->execute([$product_id, $color_id, $storage_id]);
            $inventory = $inventory_stmt->fetch(PDO::FETCH_ASSOC);

            if (!$inventory || $inventory['stock'] < $quantity) {
                // Nếu không đủ hàng tồn kho, rollback và hiển thị lỗi
                $pdo->rollBack();
                echo "Không đủ hàng tồn kho cho sản phẩm: " . htmlspecialchars($item['product_name']);
                exit();
            }

            // Trừ số lượng hàng tồn kho
            $update_inventory_sql = "
                UPDATE product_inventory 
                SET stock = stock - ? 
                WHERE product_id = ? AND color_id = ? AND storage_id = ?
            ";
            $update_inventory_stmt = $pdo->prepare($update_inventory_sql);
            $update_inventory_stmt->execute([$quantity, $product_id, $color_id, $storage_id]);
        }

        // Cập nhật trạng thái đơn hàng thành "shipping" khi thanh toán
        $update_order_sql = "UPDATE orders SET status = 'delivered' WHERE id = ?";
        $update_stmt = $pdo->prepare($update_order_sql);
        $update_stmt->execute([$order_id]);

        // Thêm thông tin thanh toán vào bảng `payments`
        $insert_payment_sql = "INSERT INTO payments (order_id, payment_method, payment_status) VALUES (?, ?, 'paid')";
        $insert_payment_stmt = $pdo->prepare($insert_payment_sql);
        $insert_payment_stmt->execute([$order_id, $payment_method]);

        // Commit transaction
        $pdo->commit();

        // Xóa giỏ hàng sau khi thanh toán thành công
        $sql_clear_cart = "DELETE FROM cart WHERE user_id = ?";
        $stmt = $pdo->prepare($sql_clear_cart);
        $stmt->execute([$user_id]);

        // Hiển thị giao diện xác nhận thanh toán
        echo "
        <!DOCTYPE html>
        <html lang='vi'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Thanh toán thành công</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                    background-color: #f9f9f9;
                }
                .success-container {
                    text-align: center;
                    background: #fff;
                    padding: 30px;
                    border-radius: 10px;
                    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                }
                .success-icon {
                    font-size: 50px;
                    color: #28a745;
                    margin-bottom: 20px;
                }
                h1 {
                    font-size: 28px;
                    color: #333;
                    margin-bottom: 10px;
                }
                p {
                    font-size: 18px;
                    color: #555;
                    margin: 5px 0;
                }
                .btn {
                    display: inline-block;
                    margin-top: 20px;
                    padding: 10px 20px;
                    font-size: 16px;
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
            <div class='success-container'>
                <div class='success-icon'>✔</div>
                <h1>Thanh toán thành công!</h1>
                <p><strong>Mã đơn hàng:</strong> " . htmlspecialchars($order_id) . "</p>
                <p><strong>Tổng giá trị:</strong> ₫" . number_format($total_price, 0, ',', '.') . "</p>
                <a href='index.php' class='btn'>Quay lại trang chủ</a>
            </div>
        </body>
        </html>";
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
    <title>Giả lập thanh toán</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f9f9f9;
        }
        .container {
            text-align: center;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            font-size: 16px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .form-group {
            margin-bottom: 15px;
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
    </style>
    <script>
        function toggleConfirmMethodButton() {
            const paymentMethod = document.getElementById('payment_method').value;
            const confirmMethodButton = document.getElementById('confirm_method_button');
            const confirmPaymentButton = document.getElementById('confirm_payment_button');
            const qrInstructions = document.getElementById('qr_instructions');

            // Ẩn các nút và hướng dẫn QR trước
            confirmPaymentButton.style.display = 'none';
            qrInstructions.style.display = 'none';

            // Hiển thị nút xác nhận phương thức thanh toán nếu có phương thức được chọn
            confirmMethodButton.style.display = paymentMethod ? 'block' : 'none';
        }

        function showConfirmPaymentButton() {
            const paymentMethod = document.getElementById('payment_method').value;
            const confirmPaymentButton = document.getElementById('confirm_payment_button');
            const qrInstructions = document.getElementById('qr_instructions');

            // Hiển thị nút xác nhận thanh toán và hướng dẫn QR nếu chọn QR code
            if (paymentMethod === 'qr') {
                confirmPaymentButton.style.display = 'block';
                qrInstructions.style.display = 'block';
            } else if (paymentMethod === 'cash') {
                confirmPaymentButton.style.display = 'block';
                qrInstructions.style.display = 'none';
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>Giả lập thanh toán</h1>
        <p><strong>Mã đơn hàng:</strong> <?php echo htmlspecialchars($order_id); ?></p>
        <p><strong>Tổng giá trị:</strong> ₫<?php echo number_format($total_price, 0, ',', '.'); ?></p>

        <h2>Chi tiết đơn hàng</h2>
        <table>
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Màu sắc</th>
                    <th>Dung lượng</th>
                    <th>Số lượng</th>
                    <th>Giá</th>
                    <th>Tổng</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order_items as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                        <td><?php echo htmlspecialchars($item['color_name']); ?></td>
                        <td><?php echo htmlspecialchars($item['storage_size']); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>₫<?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                        <td>₫<?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <form method="POST">
            <div class="form-group">
                <label for="payment_method">Chọn phương thức thanh toán:</label>
                <select id="payment_method" name="payment_method" required onchange="toggleConfirmMethodButton()">
                    <option value="">-- Chọn phương thức thanh toán --</option>
                    <option value="cash">Thanh toán trực tiếp</option>
                    <option value="qr">Thanh toán qua QR code</option>
                </select>
            </div>
            <div id="confirm_method_button" style="display: none;">
                <button type="button" class="btn" onclick="showConfirmPaymentButton()">Xác nhận phương thức thanh toán</button>
            </div>
            <div id="confirm_payment_button" style="display: none;">
                <button type="submit" class="btn">Xác nhận thanh toán</button>
            </div>
        </form>

        <div id="qr_instructions" style="display: none;">
            <h2>Hướng dẫn thanh toán qua QR code</h2>
            <p>Quét mã QR dưới đây để thanh toán:</p>
            <img src="images/qr-code.png" alt="QR Code" style="width: 200px; height: 200px;">
        </div>
    </div>
</body>
</html>