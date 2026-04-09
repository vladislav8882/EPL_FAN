<?php
session_start();
include "db.php";
include "header.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user']['id'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/footer.css">
    <title>Мои заказы - EFL-ФАН</title>
</head>
<body>



<div class="page-container">
    <h1 style="color: white;">Мои заказы</h1>

    <div class="orders-list">
        <?php
        // Создать таблицы, если они не существуют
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

        // Добавить поле created_at, если его нет
        $result = $conn->query("SHOW COLUMNS FROM orders LIKE 'created_at'");
        if ($result->num_rows == 0) {
            $conn->query("ALTER TABLE orders ADD COLUMN created_at timestamp DEFAULT CURRENT_TIMESTAMP");
        }

        // Добавить поле shipping_address, если его нет
        $result = $conn->query("SHOW COLUMNS FROM orders LIKE 'shipping_address'");
        if ($result->num_rows == 0) {
            $conn->query("ALTER TABLE orders ADD COLUMN shipping_address text");
        }

        $conn->query("
            CREATE TABLE IF NOT EXISTS order_items (
                id int NOT NULL AUTO_INCREMENT,
                order_id int NOT NULL,
                product_id int NOT NULL,
                quantity int DEFAULT 1,
                price decimal(10,2) NOT NULL,
                size varchar(50) DEFAULT NULL,
                PRIMARY KEY (id),
                KEY order_id (order_id),
                KEY product_id (product_id)
            )
        ");

        // Убедиться что колонка size существует в order_items
        $resultSize = $conn->query("SHOW COLUMNS FROM order_items LIKE 'size'");
        if ($resultSize->num_rows == 0) {
            $conn->query("ALTER TABLE order_items ADD COLUMN size varchar(50) DEFAULT NULL");
        }

        $res = $conn->query("
            SELECT o.*, GROUP_CONCAT(CONCAT(p.name, IF(oi.size IS NOT NULL AND oi.size != '', CONCAT(' (размер: ', oi.size, ')'), '')) SEPARATOR ', ') as products
            FROM orders o
            LEFT JOIN order_items oi ON o.id = oi.order_id
            LEFT JOIN products p ON oi.product_id = p.id
            WHERE o.user_id = $userId
            GROUP BY o.id
            ORDER BY o.created_at DESC
        ");

        if ($res === false) {
            echo '<p>Ошибка запроса: ' . $conn->error . '</p>';
        } elseif ($res->num_rows > 0) {
        ?>
        <table>
            <thead>
                <tr>
                    <th>ID заказа</th>
                    <th>Товары</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th>Адрес доставки</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $res->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['products']) ?></td>
                    <td><?= $row['total'] ?> руб.</td>
                    <td>
                        <span class="status status-<?= $row['status'] ?>">
                            <?= $row['status'] === 'pending' ? 'Ожидает' : ($row['status'] === 'completed' ? 'Выполнен' : 'Отменён') ?>
                        </span>
                    </td>
                    <td><?= date('d.m.Y H:i', strtotime($row['created_at'])) ?></td>
                    <td><?= htmlspecialchars($row['shipping_address']) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php
        } else {
            echo '<p>У вас пока нет заказов.</p>';
        }
        ?>
    </div>
</div>

<?php include "footer.php"; ?>
</body>
</html>