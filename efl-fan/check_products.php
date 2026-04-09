<?php
include "db.php";
$result = $conn->query('SELECT id, name FROM products LIMIT 5');
while($row = $result->fetch_assoc()) {
    echo 'ID: ' . $row['id'] . ' - ' . $row['name'] . PHP_EOL;
}
?>