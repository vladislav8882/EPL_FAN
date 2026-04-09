<?php
$conn = new mysqli("localhost", "root", "", "efl_fan");

if ($conn->connect_error) {
    die("Ошибка подключения");
}

$conn->set_charset("utf8mb4");
?>