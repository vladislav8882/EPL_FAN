<?php
session_start();
include "db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$productId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$size = trim($_POST['size'] ?? '');

if ($productId <= 0) {
    header("Location: index.php");
    exit;
}

// Создать таблицу cart если её нет
$conn->query("CREATE TABLE IF NOT EXISTS cart (
    id int NOT NULL AUTO_INCREMENT,
    user_id int NOT NULL,
    product_id int NOT NULL,
    size varchar(50) DEFAULT NULL,
    PRIMARY KEY (id),
    KEY user_id (user_id),
    KEY product_id (product_id)
)");

// Убедиться что колонка size существует
$checkSize = $conn->query("SHOW COLUMNS FROM cart LIKE 'size'");
if (!$checkSize || $checkSize->num_rows == 0) {
    $alterResult = $conn->query("ALTER TABLE cart ADD COLUMN size varchar(50) DEFAULT NULL");
    
}

if (empty($size)) {
    $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $_SESSION['user']['id'], $productId);
} else {
    $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, size) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $_SESSION['user']['id'], $productId, $size);
}
if (!$stmt->execute()) {
    die("Ошибка добавления в корзину: " . $stmt->error);
}

$redirectUrl = $_SERVER['HTTP_REFERER'] ?? 'index.php';
if (strpos($redirectUrl, 'http') !== 0) {
    $redirectUrl = 'index.php';
}

header("Location: $redirectUrl");
exit;