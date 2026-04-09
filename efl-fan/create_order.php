<?php
session_start();
include "db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 2) {
    die("Нет доступа");
}

$action = $_GET['action'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Убедиться, что таблицы заказов существуют
$conn->query("
    CREATE TABLE IF NOT EXISTS orders (
        id int NOT NULL AUTO_INCREMENT,
        user_id int NOT NULL,
        total decimal(10,2) NOT NULL,
        status enum('pending','completed','cancelled') DEFAULT 'pending',
        shipping_address text,
        created_at timestamp DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY user_id (user_id)
    )
");

$conn->query("
    CREATE TABLE IF NOT EXISTS order_items (
        id int NOT NULL AUTO_INCREMENT,
        order_id int NOT NULL,
        product_id int NOT NULL,
        quantity int DEFAULT 1,
        price decimal(10,2) NOT NULL,
        PRIMARY KEY (id),
        KEY order_id (order_id),
        KEY product_id (product_id)
    )
");

if ($id <= 0) {
    header("Location: admin.php?section=orders");
    exit;
}

if ($action === 'complete') {
    $stmt = $conn->prepare("UPDATE orders SET status='completed' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
} elseif ($action === 'cancel') {
    $stmt = $conn->prepare("UPDATE orders SET status='cancelled' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
} elseif ($action === 'delete') {
    $stmt = $conn->prepare("DELETE FROM order_items WHERE order_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: admin.php?section=orders");
exit;
?>