<?php
session_start();
include "db.php";

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($productId <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header("Location: index.php");
    exit;
}

$sizes = ['S', 'M', 'L', 'XL', 'XXL'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/footer.css">
    <title><?= htmlspecialchars($product['name']) ?> - EFL-ФАН</title>
</head>
<body>

<?php include "header.php"; ?>

<div class="page-container">
    <div class="product-page">
        <div class="product-details">
            <div class="product-image">
                <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
            </div>
            <div class="product-info">
                <h1><?= htmlspecialchars($product['name']) ?></h1>

                <form action="add_to_cart.php" method="post" class="product-add-form">
                    <input type="hidden" name="id" value="<?= $product['id'] ?>">
                    <label>
                        Выберите размер:
                        <select name="size" required>
                            <option value="">Выберите размер</option>
                            <?php foreach ($sizes as $size): ?>
                                <option value="<?= htmlspecialchars($size) ?>"><?= htmlspecialchars($size) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <p class="product-price">Цена: <?= htmlspecialchars($product['price']) ?> руб.</p>
                    <button type="submit" class="card-button">В корзину</button>
                </form>
                <a href="index.php" class="card-button">Вернуться в магазин</a>
            </div>
        </div>
        <div class="product-description">
            <h2>Описание товара</h2>
            <p>Описание товара появится здесь.</p>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
</body>
</html>
