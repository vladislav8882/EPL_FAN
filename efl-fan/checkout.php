<?php
session_start();
include "db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$userId = (int)$_SESSION['user']['id'];

$message = '';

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Проверить, есть ли товары в корзине
    if (empty($items)) {
        $message = 'Ваша корзина пуста. Добавьте товары перед оформлением заказа.';
    } else {
        $cardNumber = trim($_POST['card_number'] ?? '');
        $cardHolder = trim($_POST['card_holder'] ?? '');
        $cvv = trim($_POST['cvv'] ?? '');
        $expMonth = trim($_POST['exp_month'] ?? '');
        $expYear = trim($_POST['exp_year'] ?? '');
        $shippingAddress = trim($_POST['shipping_address'] ?? '');

        if ($cardNumber === '' || $cardHolder === '' || $cvv === '' || $expMonth === '' || $expYear === '' || $shippingAddress === '') {
            $message = 'Пожалуйста, заполните все поля.';
        } else {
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
            $checkSizeOrderItems = $conn->query("SHOW COLUMNS FROM order_items LIKE 'size'");
            if (!$checkSizeOrderItems || $checkSizeOrderItems->num_rows == 0) {
                $alterResultOrderItems = $conn->query("ALTER TABLE order_items ADD COLUMN size varchar(50) DEFAULT NULL");
                if (!$alterResultOrderItems) {
                    die("Ошибка при добавлении колонки size в order_items: " . $conn->error);
                }
            }

            // Вставить заказ в таблицу orders
            $insertOrder = "INSERT INTO orders (user_id, total, status, shipping_address) VALUES (?, ?, 'pending', ?)";
            $stmtOrder = $conn->prepare($insertOrder);
            if (!$stmtOrder) {
                $message = 'Ошибка подготовки запроса: ' . $conn->error;
            } else {
                $stmtOrder->bind_param("ids", $userId, $total, $shippingAddress);
                if ($stmtOrder->execute()) {
                    $orderId = $conn->insert_id;

                    // Вставить детали заказа в order_items
$insertItem = "INSERT INTO order_items (order_id, product_id, quantity, price, size) VALUES (?, ?, 1, ?, ?)";
                        $stmtItem = $conn->prepare($insertItem);
                        if ($stmtItem) {
                            $success = true;
                            foreach ($items as $item) {
                                $size = $item['size'] ?? null;
                                $stmtItem->bind_param("iids", $orderId, $item['product_id'], $item['price'], $size);
                            if (!$stmtItem->execute()) {
                                $success = false;
                                $message = 'Ошибка добавления товара в заказ: ' . $stmtItem->error;
                                break;
                            }
                        }

                        if ($success) {
                            // Очистить корзину
                            $conn->query("DELETE FROM cart WHERE user_id=$userId");
                            $message = 'Оплата прошла успешно. Спасибо за покупку! Ваша корзина очищена. Заказ сохранён.';
                            header("Location: orders.php");
                            exit;
                        }
                    } else {
                        $message = 'Ошибка подготовки запроса для товаров: ' . $conn->error;
                    }
                } else {
                    $message = 'Ошибка создания заказа: ' . $stmtOrder->error;
                }
            }
        }
    }
}
include "header.php";
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/cart.css">
    <link rel="stylesheet" href="css/footer.css">
    <title>Оформление заказа - EFL-ФАН</title>
</head>
<body>



<div class="page-container cart-page">
    <div class="checkout-content">
        <h1>Оформление заказа</h1>

        <?php if ($message): ?>
            <div class="checkout-message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if (count($items) === 0): ?>
            <div class="empty-cart">В корзине нет товаров для оплаты.</div>
        <?php else: ?>
            <div class="checkout-summary">
                <div class="checkout-summary-title">Товары в заказе</div>
                <div class="checkout-products">
                    <?php foreach ($items as $item): ?>
                        <div class="checkout-product">
                            <span>
                                <?= htmlspecialchars($item['name']) ?>
                                <?php if (!empty($item['size'])): ?>
                                    <span class="checkout-product-size">(Размер: <?= htmlspecialchars($item['size']) ?>)</span>
                                <?php endif; ?>
                            </span>
                            <span><?= htmlspecialchars($item['price']) ?> руб.</span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="checkout-total">Итого: <strong><?= $total ?> руб.</strong></div>
            </div>

            <form class="checkout-form" method="post" action="checkout.php">
                <label>
                    Номер карты
                    <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19" required>
                </label>
                <label>
                    ФИО на карте
                    <input type="text" name="card_holder" placeholder="Иванов Иван Иванович" required>
                </label>
                <div class="checkout-row">
                    <label>
                        CVV
                        <input type="text" id="card_cvv" name="cvv" placeholder="123" maxlength="4" required>
                    </label>
                    <label>
                        Срок карты
                        <div class="checkout-expiration">
                            <input type="text" id="exp_month" name="exp_month" placeholder="MM" maxlength="2" required>
                            <span>/</span>
                            <input type="text" id="exp_year" name="exp_year" placeholder="YY" maxlength="2" required>
                        </div>
                    </label>
                <label>
                    Адрес доставки
                    <input type="text" name="shipping_address" placeholder="г. Москва, ул. Ленина, д. 1, кв. 1" required>
                </label>
                <button type="submit" class="checkout-button">Оплатить</button>
            </form>
        <?php endif; ?>
    </div>
</div>


<script src="./scripts/jquery-3.7.1.min.js"></script>
<script src="./scripts/jquery.maskedinput.min.js"></script>
<script src="./scripts/main.js"></script>
</body>
<?php include "footer.php"; ?>
</html>