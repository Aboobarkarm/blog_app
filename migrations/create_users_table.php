<?php
require_once '../config/db.php';

try {
    $stmt = "
        CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
    ";

    $pdo->exec($stmt);
    echo "✅ Users table created successfully.";
} catch (PDOException $e) {
    echo "❌ Error creating table: " . $e->getMessage();
}
?>