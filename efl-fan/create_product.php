<?php
session_start();
include "db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 2) {
    die("Нет доступа");
}

$action = $_REQUEST['action'] ?? 'create';
$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = (float)$_POST['price'];

    if ($action === 'create') {
        $imgName = basename($_FILES['image']['name']);
        if ($name && $price > 0 && $imgName) {
            $imagePath = "images/" . $imgName;
            move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
            $stmt = $conn->prepare("INSERT INTO products (name, price, image) VALUES (?, ?, ?)");
            $stmt->bind_param("sds", $name, $price, $imagePath);
            $stmt->execute();
        }
    } elseif ($action === 'edit' && $id > 0) {
        $stmt = $conn->prepare("UPDATE products SET name = ?, price = ? WHERE id = ?");
        $stmt->bind_param("sdi", $name, $price, $id);
        $stmt->execute();

        if (!empty($_FILES['image']['name'])) {
            $imgName = basename($_FILES['image']['name']);
            $imagePath = "images/" . $imgName;
            move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
            $stmt = $conn->prepare("UPDATE products SET image = ? WHERE id = ?");
            $stmt->bind_param("si", $imagePath, $id);
            $stmt->execute();
        }
    }

    header("Location: admin.php?section=products");
    exit;
}

if ($action === 'delete' && $id > 0) {
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin.php?section=products");
    exit;
}

if ($action === 'edit' && $id > 0) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if (!$product) {
        die("Товар не найден");
    }
    ?>
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/footer.css">
        <title>Редактирование товара - EFL-ФАН</title>
    </head>
    <body>

    <?php include "header.php"; ?>

    <div class="page-container">
        <div class="edit-product-form">
            <h2>Редактирование товара</h2>
            <form action="create_product.php?action=edit&id=<?= $product['id'] ?>" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Название товара</label>
                    <input name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Цена (руб.)</label>
                    <input name="price" type="number" step="0.01" value="<?= $product['price'] ?>" required>
                </div>
                <div class="form-group">
                    <label>Текущая картинка</label>
                    <img src="<?= htmlspecialchars($product['image']) ?>" alt="Картинка товара" style="max-width: 200px;">
                </div>
                <div class="form-group">
                    <label>Новая картинка (необязательно)</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                <div class="form-actions">
                    <button type="submit">Сохранить изменения</button>
                    <a href="admin.php?section=products" class="cancel-btn">Отмена</a>
                </div>
            </form>
        </div>
    </div>

    <?php include "footer.php"; ?>
    </body>
    </html>
    <?php
    exit;
}

header("Location: admin.php?section=products");
exit;
?>