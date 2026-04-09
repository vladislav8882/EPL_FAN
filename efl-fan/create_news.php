<?php
session_start();
include "db.php";
include "header.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 2) {
    die("Нет доступа");
}

// Добавить поле image в таблицу news, если его нет
$result = $conn->query("SHOW COLUMNS FROM news LIKE 'image'");
if ($result && $result->num_rows == 0) {
    $conn->query("ALTER TABLE news ADD COLUMN image varchar(255) DEFAULT NULL");
}

$imagePath = null;
if (!empty($_FILES['image']['name'])) {
    $imageName = basename($_FILES['image']['name']);
    $imagePath = "images/" . $imageName;
    move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
}

$stmt = $conn->prepare("INSERT INTO news (title, content, image) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $_POST['title'], $_POST['content'], $imagePath);
$stmt->execute();

header("Location: admin.php");