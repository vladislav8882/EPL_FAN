<?php
session_start();
include "db.php";
include "header.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 2) {
    die("Нет доступа");
}

$id = $_GET['id'];
$conn->query("DELETE FROM news WHERE id = $id");

header("Location: admin.php?section=news");