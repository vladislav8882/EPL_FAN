<?php
session_start();
include "db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 2) {
    die("Нет доступа");
}

$section = $_GET['section'] ?? 'products';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/footer.css">
    <title>Панель администратора - EFL-ФАН</title>
</head>
<body>

<?php include "header.php"; ?>

<div class="page-container">
    <div class="admin-nav">
        <a href="?section=products" class="<?= $section === 'products' ? 'active' : '' ?>">Товары</a>
        <a href="?section=orders" class="<?= $section === 'orders' ? 'active' : '' ?>">Заказы</a>
        <a href="?section=news" class="<?= $section === 'news' ? 'active' : '' ?>">Новости</a>
    </div>

    <?php if ($section === 'products'): ?>
        <div class="admin-section">
            <h2 style="color: white;">Управление товарами</h2>

            <div class="add-product-form">
                <h3>Добавить товар</h3>
                <form action="create_product.php?action=create" method="POST" enctype="multipart/form-data">
                    <input name="name" placeholder="Название товара" required>
                    <input name="price" type="number" placeholder="Цена" required>
                    <input type="file" name="image" accept="image/*" required>
                    <button>Добавить</button>
                </form>
            </div>

            <div class="products-list">
                <h3>Список товаров</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Цена</th>
                            <th>Картинка</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM products ORDER BY id ASC");
                        while($row = $res->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= $row['price'] ?> руб.</td>
                            <td><img src="<?= htmlspecialchars($row['image']) ?>" alt="Картинка" style="width: 50px; height: 50px;"></td>
                            <td>
                                <a href="create_product.php?action=edit&id=<?= $row['id'] ?>">Редактировать</a>
                                <a href="create_product.php?action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Удалить товар?')">Удалить</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php elseif ($section === 'orders'): ?>
        <div class="admin-section">
            <h2 style="color: white;">Управление заказами</h2>

            <div class="orders-list">
                <table>
                    <thead>
                        <tr>
                            <th>ID заказа</th>
                            <th>Пользователь</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                            <th>Дата</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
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
                                PRIMARY KEY (id),
                                KEY order_id (order_id),
                                KEY product_id (product_id)
                            )
                        ");

                        $res = $conn->query("
                            SELECT o.*, u.username, u.fullname as fio
                            FROM orders o
                            JOIN users u ON o.user_id = u.id
                            ORDER BY o.created_at DESC
                        ");

                        if ($res === false) {
                            echo '<tr><td colspan="6">Ошибка запроса: ' . $conn->error . '</td></tr>';
                        } elseif ($res->num_rows > 0) {
                            while($row = $res->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['username']) ?> (<?= htmlspecialchars($row['fio']) ?>)</td>
                            <td><?= $row['total'] ?> руб.</td>
                            <td>
                                <span class="status status-<?= $row['status'] ?>">
                                    <?= $row['status'] === 'pending' ? 'Ожидает' : ($row['status'] === 'completed' ? 'Принят' : 'Отменён') ?>
                                </span>
                            </td>
                            <td><?= date('d.m.Y H:i', strtotime($row['created_at'])) ?></td>
                            <td>
                                <?php if ($row['status'] === 'pending'): ?>
                                    <a href="create_order.php?action=complete&id=<?= $row['id'] ?>">Принять</a>
                                    <a href="create_order.php?action=cancel&id=<?= $row['id'] ?>">Отклонить</a>
                                <?php endif; ?>
                                <a href="create_order.php?action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Удалить заказ?')">Удалить</a>
                            </td>
                        </tr>
                        <?php
                            endwhile;
                        } else {
                            echo '<tr><td colspan="6">Заказов пока нет. <a href="index.php">Перейти в магазин</a> для создания тестового заказа.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php elseif ($section === 'news'): ?>
        <div class="admin-section">
            <h2 style="color: white;">Управление новостями</h2>

            <div class="add-news-form">
                <h3>Добавить новость</h3>
                <form action="create_news.php" method="POST" enctype="multipart/form-data">
                    <input name="title" placeholder="Заголовок новости" required>
                    <textarea name="content" placeholder="Текст новости" required></textarea>
                    <input type="file" name="image" accept="image/*">
                    <button>Добавить новость</button>
                </form>
            </div>

            <div class="news-list">
                <h3>Список новостей</h3>
                <div class="news-items">
                    <?php
                    $newsRes = $conn->query("SELECT * FROM news ORDER BY id DESC");
                    while($news = $newsRes->fetch_assoc()):
                    ?>
                    <div class="news-item-admin">
                        <h4><?= htmlspecialchars($news['title']) ?></h4>
                        <?php if (!empty($news['image'])): ?>
                            <img src="<?= htmlspecialchars($news['image']) ?>" alt="Картинка новости" style="max-width: 200px;">
                        <?php endif; ?>
                        <p><?= substr(htmlspecialchars($news['content']), 0, 100) ?>...</p>
                        <a href="delete_news.php?id=<?= $news['id'] ?>" onclick="return confirm('Удалить новость?')">Удалить</a>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include "footer.php"; ?>
</body>
</html>