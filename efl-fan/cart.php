<?php
session_start();
include "db.php"; 

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$userId = (int)$_SESSION['user']['id'];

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
    if (!$alterResult) {
        die("Ошибка при добавлении колонки size: " . $conn->error);
    }
}

if (!empty($_GET['remove'])) {
    $removeId = (int)$_GET['remove'];
    $conn->query("DELETE FROM cart WHERE user_id=$userId AND id=$removeId LIMIT 1");
    header("Location: cart.php");
    exit;
}

$res = $conn->query("SELECT cart.id AS cart_id, products.id AS product_id, products.name, products.price, products.image, cart.size
FROM cart
JOIN products ON cart.product_id = products.id
WHERE cart.user_id=$userId");

if (!$res) {
    die("Ошибка подготовки запроса для товаров: " . $conn->error);
}

$items = $res->fetch_all(MYSQLI_ASSOC);
$total = 0;
foreach ($items as $item) {
    $total += $item['price'];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/cart.css">
    <link rel="stylesheet" href="css/footer.css">
    <title>Корзина - EFL-ФАН</title>
</head>
<body>

<?php include "header.php"; ?>

<div class="page-container cart-page">
    <div class="cart-content">
        <h1>Корзина</h1>

        <?php if (count($items) === 0): ?>
            <div class="empty-cart" style="color: black;">Ваша корзина пока пуста.</div>
        <?php else: ?>
            <div class="cart-items">
                <?php foreach ($items as $item): ?>
                    <div class="cart-item">
                        <?php if (!empty($item['image'])): ?>
                            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="cart-item-image">
                        <?php endif; ?>
                        <div class="cart-item-info">
                            <div class="cart-item-name"><?= htmlspecialchars($item['name']) ?></div>
                            <?php if (!empty($item['size'])): ?>
                                <div class="cart-item-size">Размер: <?= htmlspecialchars($item['size']) ?></div>
                            <?php endif; ?>
                            <div class="cart-item-price"><?= htmlspecialchars($item['price']) ?> руб.</div>
                        </div>
                        <a class="remove-button" href="cart.php?remove=<?= $item['cart_id'] ?>">Удалить</a>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-total">Итого: <strong><?= $total ?> руб.</strong></div>
            <div class="checkout-link-wrap">
                <a class="checkout-link" href="checkout.php">Оформить заказ</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include "footer.php"; ?>
</body>
<style>
    .main-nav {
        display: flex;
        flex-wrap: wrap;
        margin-right: 24%;
        gap: 12px;
        justify-content: center;
    }
</style>
</html>