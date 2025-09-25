<?php
session_start();
require_once 'config/database.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$error = '';
$colors = $pdo->query("SELECT * FROM colors")->fetchAll(PDO::FETCH_ASSOC);
$storages = $pdo->query("SELECT * FROM storage")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $description = $_POST['description'] ?? '';
    $summary = $_POST['summary'] ?? '';
    $inventories = $_POST['inventory'] ?? []; // Dữ liệu hàng tồn kho (màu sắc, dung lượng, số lượng)

    // Xử lý upload file hình ảnh
    $image = null;
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "images/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true); // Tạo thư mục nếu chưa tồn tại
        }
        $target_file = $target_dir . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = $target_file;
        } else {
            $error = 'Không thể tải lên hình ảnh.';
        }
    }

    if (empty($name) || empty($price) || empty($summary) || empty($inventories)) {
        $error = 'Vui lòng nhập đầy đủ thông tin sản phẩm, tóm tắt và hàng tồn kho.';
    } else {
        try {
            // Thêm sản phẩm vào bảng `products`
            $stmt = $pdo->prepare("INSERT INTO products (name, price, description, summary, image) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $price, $description, $summary, $image]);
            $product_id = $pdo->lastInsertId();

            // Thêm hàng tồn kho vào bảng `product_inventory`
            $stmt = $pdo->prepare("INSERT INTO product_inventory (product_id, color_id, storage_id, stock) VALUES (?, ?, ?, ?)");
            foreach ($inventories as $inventory) {
                $color_id = $inventory['color_id'] ?? null;
                $storage_id = $inventory['storage_id'] ?? null;
                $stock = $inventory['stock'] ?? 0;

                // Kiểm tra dữ liệu hợp lệ
                if ($color_id && $storage_id && $stock > 0) {
                    $stmt->execute([$product_id, $color_id, $storage_id, $stock]);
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
    <title>Thêm sản phẩm</title>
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
        let inventoryIndex = 0;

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
        <h1>Thêm sản phẩm mới</h1>
        <?php if ($error): ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Tên sản phẩm</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="price">Giá</label>
                <input type="number" id="price" name="price" required>
            </div>
            <div class="form-group">
                <label for="summary">Tóm tắt</label>
                <textarea id="summary" name="summary" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label for="description">Mô tả</label>
                <textarea id="description" name="description" rows="5"></textarea>
            </div>
            <div class="form-group">
                <label for="image">Hình ảnh sản phẩm</label>
                <input type="file" id="image" name="image">
            </div>
            <div id="inventory-container" class="inventory-container">
                <h3>Hàng tồn kho</h3>
                <div class="inventory-group">
                    <label for="color_id">Màu sắc</label>
                    <select name="inventory[0][color_id]" required>
                        <option value="">-- Chọn màu sắc --</option>
                        <?php foreach ($colors as $color): ?>
                            <option value="<?php echo $color['id']; ?>"><?php echo htmlspecialchars($color['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label for="storage_id">Dung lượng</label>
                    <select name="inventory[0][storage_id]" required>
                        <option value="">-- Chọn dung lượng --</option>
                        <?php foreach ($storages as $storage): ?>
                            <option value="<?php echo $storage['id']; ?>"><?php echo htmlspecialchars($storage['size']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label for="stock">Hàng tồn kho</label>
                    <input type="number" name="inventory[0][stock]" required>
                </div>
            </div>
            <button type="button" onclick="addInventoryRow()">Thêm hàng tồn kho</button>
            <button type="submit" class="btn">Thêm sản phẩm</button>
        </form>
    </div>
</body>
</html>