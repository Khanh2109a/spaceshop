<?php
session_start();
require_once 'config/database.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$error = '';
$product = null;

// Lấy thông tin sản phẩm từ URL
$id = $_GET['id'] ?? null;

if ($id) {
    // Lấy thông tin sản phẩm từ cơ sở dữ liệu
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        $error = 'Sản phẩm không tồn tại.';
    }
} else {
    $error = 'Không tìm thấy ID sản phẩm.';
}

// Lấy danh sách màu sắc và dung lượng
$colors = $pdo->query("SELECT * FROM colors")->fetchAll(PDO::FETCH_ASSOC);
$storages = $pdo->query("SELECT * FROM storage")->fetchAll(PDO::FETCH_ASSOC);

// Lấy hàng tồn kho hiện tại
$inventories = $pdo->prepare("
    SELECT pi.color_id, pi.storage_id, pi.stock, c.name AS color_name, s.size AS storage_size
    FROM product_inventory pi
    JOIN colors c ON pi.color_id = c.id
    JOIN storage s ON pi.storage_id = s.id
    WHERE pi.product_id = ?
");
$inventories->execute([$id]);
$inventories = $inventories->fetchAll(PDO::FETCH_ASSOC);

// Xử lý khi admin gửi form chỉnh sửa
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $description = $_POST['description'] ?? '';
    $summary = $_POST['summary'] ?? '';
    $newInventories = $_POST['inventory'] ?? []; // Dữ liệu hàng tồn kho (màu sắc, dung lượng, số lượng)

    if (empty($name) || empty($price) || empty($summary)) {
        $error = 'Vui lòng nhập đầy đủ thông tin sản phẩm.';
    } else {
        try {
            // Cập nhật thông tin sản phẩm
            $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, description = ?, summary = ? WHERE id = ?");
            $stmt->execute([$name, $price, $description, $summary, $id]);

            // Xóa hàng tồn kho cũ
            $stmt = $pdo->prepare("DELETE FROM product_inventory WHERE product_id = ?");
            $stmt->execute([$id]);

            // Thêm hàng tồn kho mới
            $stmt = $pdo->prepare("INSERT INTO product_inventory (product_id, color_id, storage_id, stock) VALUES (?, ?, ?, ?)");
            foreach ($newInventories as $inventory) {
                $color_id = $inventory['color_id'] ?? null;
                $storage_id = $inventory['storage_id'] ?? null;
                $stock = $inventory['stock'] ?? 0;

                if ($color_id && $storage_id && $stock >= 0) {
                    $stmt->execute([$id, $color_id, $storage_id, $stock]);
                } else {
                    $error = 'Dữ liệu hàng tồn kho không hợp lệ. Vui lòng kiểm tra lại.';
                }
            }

            if (!$error) {
                header('Location: manage_products.php');
                exit();
            }
        } catch (PDOException $e) {
            $error = 'Lỗi cơ sở dữ liệu: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa sản phẩm</title>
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
            max-width: 600px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .btn {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .inventory-group {
            margin-bottom: 15px;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
        }
        .inventory-container h3 {
            margin-bottom: 10px;
            display: block;
            font-size: 18px;
            font-weight: bold;
        }
    </style>
    <script>
        let inventoryIndex = <?php echo count($inventories); ?>;

        function addInventoryRow() {
            const inventoryContainer = document.getElementById('inventory-container');
            const inventoryRow = `
                <div class="inventory-group">
                    <label for="color_id">Màu sắc</label>
                    <select name="inventory[${inventoryIndex}][color_id]" required>
                        <option value="">-- Chọn màu sắc --</option>
                        <?php foreach ($colors as $color): ?>
                            <option value="<?php echo $color['id']; ?>"><?php echo htmlspecialchars($color['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label for="storage_id">Dung lượng</label>
                    <select name="inventory[${inventoryIndex}][storage_id]" required>
                        <option value="">-- Chọn dung lượng --</option>
                        <?php foreach ($storages as $storage): ?>
                            <option value="<?php echo $storage['id']; ?>"><?php echo htmlspecialchars($storage['size']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label for="stock">Hàng tồn kho</label>
                    <input type="number" name="inventory[${inventoryIndex}][stock]" required>
                    <button type="button" onclick="this.parentElement.remove()">Xóa</button>
                </div>
            `;
            inventoryContainer.insertAdjacentHTML('beforeend', inventoryRow);
            inventoryIndex++;
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>Chỉnh sửa sản phẩm</h1>
        <?php if ($error): ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>
        <?php if ($product): ?>
            <form method="POST">
                <div class="form-group">
                    <label for="name">Tên sản phẩm</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="price">Giá</label>
                    <input type="number" id="price" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="summary">Tóm tắt</label>
                    <textarea id="summary" name="summary" rows="3" required><?php echo htmlspecialchars($product['summary']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="description">Mô tả</label>
                    <textarea id="description" name="description" rows="5"><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>
                <div id="inventory-container" class="inventory-container">
                    <h3>Hàng tồn kho</h3>
                    <?php foreach ($inventories as $index => $inventory): ?>
                        <div class="inventory-group">
                            <label for="color_id">Màu sắc</label>
                            <select name="inventory[<?php echo $index; ?>][color_id]" required>
                                <option value="">-- Chọn màu sắc --</option>
                                <?php foreach ($colors as $color): ?>
                                    <option value="<?php echo $color['id']; ?>" <?php echo $color['id'] == $inventory['color_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($color['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <label for="storage_id">Dung lượng</label>
                            <select name="inventory[<?php echo $index; ?>][storage_id]" required>
                                <option value="">-- Chọn dung lượng --</option>
                                <?php foreach ($storages as $storage): ?>
                                    <option value="<?php echo $storage['id']; ?>" <?php echo $storage['id'] == $inventory['storage_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($storage['size']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <label for="stock">Hàng tồn kho</label>
                            <input type="number" name="inventory[<?php echo $index; ?>][stock]" value="<?php echo $inventory['stock']; ?>" required>
                            <button type="button" onclick="this.parentElement.remove()">Xóa</button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" onclick="addInventoryRow()">Thêm hàng tồn kho</button>
                <button type="submit" class="btn">Cập nhật sản phẩm</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>