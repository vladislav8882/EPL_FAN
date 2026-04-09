<?php
session_start();
include "db.php";

$result = $conn->query("SHOW COLUMNS FROM news LIKE 'image'");
if ($result && $result->num_rows == 0) {
    $conn->query("ALTER TABLE news ADD COLUMN image varchar(255) DEFAULT NULL");
    echo "Поле image добавлено в таблицу news";
} else {
    echo "Поле image уже существует";
}