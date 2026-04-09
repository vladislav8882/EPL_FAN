<?php
session_start();
include "db.php";

if ($_POST) {
    $stmt = $conn->prepare("INSERT INTO users (username, fullname, password, email, phone) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $_POST['username'], $_POST['fullname'], $_POST['password'], $_POST['email'], $_POST['phone']);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit;
    } else {
        die("Ошибка регистрации: " . $stmt->error);
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/reg.css">
    <link rel="stylesheet" href="css/footer.css">
    <title>Регистрация - EFL-ФАН</title>
</head>
<body>

<?php include "header.php"; ?>

<div class="page-container">
    <form method="POST">
        <h1 style="color: white; margin-top: 0;">Регистрация</h1>
        <input name="username" placeholder="Имя пользователя" required>
        <input name="fullname" placeholder="ФИО" required>
        <input type="password" name="password" placeholder="Пароль" minlength="8" required>
        <input name="email" placeholder="Email" required>
        <input name="phone" id="phone" placeholder="Телефон" required>
        <button>Создать аккаунт</button>
    </form>
</div>

<?php include "footer.php"; ?>
<script src="./scripts/jquery-3.7.1.min.js"></script>
<script src="./scripts/jquery.maskedinput.min.js"></script>
<script src="./scripts/main.js"></script>
</body>
</html>