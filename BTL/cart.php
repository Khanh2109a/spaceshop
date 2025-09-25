<?php
session_start();
require_once 'config/database.php';

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Bạn cần đăng nhập để thực hiện hành động này.']);
    exit;
}

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $product_id = intval($_POST['product_id'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 1);
    $storage_id = intval($_POST['storage_id'] ?? 0);
    $color_id = intval($_POST['color_id'] ?? 0);

    try {
        if ($action === 'add') {
            // Check if product exists in cart
            $stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ? AND storage_id = ? AND color_id = ?");
            $stmt->execute([$_SESSION['user_id'], $product_id, $storage_id, $color_id]);
            $cart_item = $stmt->fetch();

            if ($cart_item) {
                // Update quantity if product already exists in cart
                $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE id = ?");
                $stmt->execute([$quantity, $cart_item['id']]);
            } else {
                // Insert new product into cart
                $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity, storage_id, color_id) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$_SESSION['user_id'], $product_id, $quantity, $storage_id, $color_id]);
            }
        } elseif ($action === 'update') {
            // Update product quantity in cart
            $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ? AND storage_id = ? AND color_id = ?");
            $stmt->execute([$quantity, $_SESSION['user_id'], $product_id, $storage_id, $color_id]);
        } elseif ($action === 'remove') {
            // Remove product from cart
            $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ? AND storage_id = ? AND color_id = ?");
            $stmt->execute([$_SESSION['user_id'], $product_id, $storage_id, $color_id]);
        }

        // Recalculate total
        $stmt = $pdo->prepare("
            SELECT SUM((p.price + ps.price_increment) * c.quantity) as total 
            FROM cart c 
            JOIN products p ON c.product_id = p.id 
            JOIN product_storage ps ON c.storage_id = ps.id 
            WHERE c.user_id = ?
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $total = $stmt->fetchColumn() ?: 0;

        echo json_encode(['success' => true, 'cart_total' => number_format($total, 0, ',', '.') . ' ₫']);
    } catch (Exception $e) {
        error_log($e->getMessage());
        echo json_encode(['success' => false, 'error' => 'Đã xảy ra lỗi khi xử lý giỏ hàng.']);
    }
    exit;
}

// Fetch cart items
$stmt = $pdo->prepare("
    SELECT c.*, p.name, p.price, p.image, s.size as storage_size, cl.name as color_name, 
           (p.price + ps.price_increment) * c.quantity as total_price 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    JOIN product_storage ps ON c.storage_id = ps.id 
    JOIN storage s ON ps.storage_id = s.id 
    JOIN colors cl ON c.color_id = cl.id 
    WHERE c.user_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total
$total = array_sum(array_column($cart_items, 'total_price'));
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - Mobile Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container mt-4">
        <h2>Giỏ hàng</h2>
        
        <?php if (empty($cart_items)): ?>
            <div class="alert alert-info">
                Giỏ hàng của bạn đang trống. <a href="index.php">Tiếp tục mua sắm</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Dung lượng</th>
                            <th>Màu sắc</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Tổng</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="/BTL/images/<?php echo htmlspecialchars($item['image'] ?? 'images/default.jpg'); ?>" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                                             class="cart-item-image"
                                             style="width: 50px; height: 50px; object-fit: cover; margin-right: 10px;border-radius: 5px;">
                                        <?php echo htmlspecialchars($item['name']); ?>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($item['storage_size']); ?></td>
                                <td><?php echo htmlspecialchars($item['color_name']); ?></td>
                                <td><?php echo number_format($item['price'], 0, ',', '.') . ' ₫'; ?></td>
                                <td>
                                    <div class="input-group" style="width: 120px;">
                                    <button class="btn btn-outline-secondary btn-sm" onclick="updateQuantity(<?php echo $item['product_id']; ?>, 'decrease', null, <?php echo $item['storage_id']; ?>, <?php echo $item['color_id']; ?>)">-</button>
                                       <input type="number" class="form-control form-control-sm text-center" 
                                        value="<?php echo $item['quantity']; ?>"
                                        min="1"
                                         onchange="updateQuantity(<?php echo $item['product_id']; ?>, 'set', this.value, <?php echo $item['storage_id']; ?>, <?php echo $item['color_id']; ?>)">
                                        <button class="btn btn-outline-secondary btn-sm" onclick="updateQuantity(<?php echo $item['product_id']; ?>, 'increase', null, <?php echo $item['storage_id']; ?>, <?php echo $item['color_id']; ?>)">+</button>
                                    </div>
                                </td>
                                <td><?php echo number_format($item['total_price'], 0, ',', '.') . ' ₫'; ?></td>
                                <td>
                                    <button class="btn btn-danger btn-sm" onclick="removeItem(<?php echo $item['product_id']; ?>, <?php echo $item['storage_id']; ?>, <?php echo $item['color_id']; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-end"><strong>Tổng cộng:</strong></td>
                            <td><strong><?php echo number_format($total, 0, ',', '.') . ' ₫'; ?></strong></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="d-flex justify-content-between mt-4">
                <a href="phone.php" class="btn btn-secondary">Tiếp tục mua sắm</a>
                <a href="order.php" class="btn btn-primary">Thanh toán</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function updateQuantity(productId, action, value = null, storageId, colorId) {
            let quantity = 1;
            if (action === 'set') {
                quantity = parseInt(value);
            } else {
                const input = document.querySelector(`input[onchange*="${productId}"]`);
                const currentQty = parseInt(input.value);
                quantity = action === 'increase' ? currentQty + 1 : currentQty - 1;
                if (quantity < 1) quantity = 1;
                input.value = quantity;
            }

            fetch('cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `action=update&product_id=${productId}&quantity=${quantity}&storage_id=${storageId}&color_id=${colorId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }

        function removeItem(productId, storageId, colorId) {
            if (confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')) {
                fetch('cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: `action=remove&product_id=${productId}&storage_id=${storageId}&color_id=${colorId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
            }
        }
    </script>
</body>
</html>