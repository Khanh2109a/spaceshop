<?php
require_once 'config/database.php';

// Create admin account if not exists
$email = 'admin@spaceshop.com';
$username = 'admin';
$password = 'admin123';

// Check if admin exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
$stmt->execute([$email, $username]);

if (!$stmt->fetch()) {
    // Create admin account
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')");
    
    try {
        $stmt->execute([$username, $email, $hashed_password]);
        echo "Admin account created successfully!\n";
        echo "Email: admin@spaceshop.com\n";
        echo "Password: admin123\n";
    } catch (PDOException $e) {
        echo "Error creating admin account: " . $e->getMessage();
    }
} else {
    echo "Admin account already exists.";
}
?> 