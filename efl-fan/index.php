<?php session_start(); ?>
<?php include "db.php"; ?>
<?php
$categories = [
    'Джерси',
    'Форма',
    'Толстовка',
    'Шарф',
    'Кружка',
    'Кепка',
    'Мяч',
    'Бомбер',
    'Рюкзак',
    'Флаг'
];

$sql = "SELECT * FROM products WHERE 1";

if (!empty($_GET['search'])) {
    $sql .= " AND name LIKE '%" . $conn->real_escape_string($_GET['search']) . "%'";
}

if (!empty($_GET['category'])) {
    $sql .= " AND name LIKE '%" . $conn->real_escape_string($_GET['category']) . "%'";
}

if (!empty($_GET['min'])) {
    $sql .= " AND price >= " . (int)$_GET['min'];
}

if (!empty($_GET['max'])) {
    $sql .= " AND price <= " . (int)$_GET['max'];
}

$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/footer.css">
    <title>EFL-ФАН - Наш магазин</title>
</head>
<body>

<?php include "header.php"; ?>

<div class="page-container">
    <form class="search-form" method="get" action="index.php">
        <div class="search-row">
            <input class="search-input" type="search" name="search" placeholder="Поиск" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            <button type="submit">Найти</button>
        </div>

        <div class="category-filters">
            <?php foreach ($categories as $category): ?>
                <button type="submit" name="category" value="<?= htmlspecialchars($category) ?>" class="<?= (isset($_GET['category']) && $_GET['category'] === $category) ? 'active' : '' ?>">
                    <?= htmlspecialchars($category) ?>
                </button>
            <?php endforeach; ?>
            <button type="submit" name="category" value="" class="reset">Сбросить</button>
        </div>

        <div class="shop-layout">
            <aside class="sidebar sidebar-filters">
                <div class="filter-panel">
                    <div class="filter-title">Цена:</div>
                    <label>
                        <span>от</span>
                        <input type="number" name="min" placeholder="0" min="0" value="<?= htmlspecialchars($_GET['min'] ?? '') ?>">
                    </label>
                    <label>
                        <span>до</span>
                        <input type="number" name="max" placeholder="99999" min="0" value="<?= htmlspecialchars($_GET['max'] ?? '') ?>">
                    </label>
                </div>
            </aside>

            <main class="product-panel">
                <div class="products">
                    <?php while($row = $res->fetch_assoc()): ?>
                        <div class="card">
                            <a class="card-link" href="product.php?id=<?= $row['id'] ?>">
                                <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                                <h3><?= htmlspecialchars($row['name']) ?></h3>
                                <p>цена: <?= htmlspecialchars($row['price']) ?> руб.</p>
                            </a>
                            <form action="add_to_cart.php" method="post" style="display: inline;">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" class="card-button">в корзину</button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            </main>

            <aside class="sidebar sidebar-cart">
                <div class="cart-panel">
                    <a class="cart-button" href="cart.php">Корзина</a>
                </div>
            </aside>
        </div>
    </form>
</div>

<?php include "footer.php"; ?>
</body>
<style>
    .main-nav {
        display: flex;
        flex-wrap: wrap;
        
        gap: 12px;
        justify-content: center;
    }
</style>
</html>