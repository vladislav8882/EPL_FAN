<?php
session_start();
include "db.php";

if ($_POST) {
    $res = $conn->query("SELECT * FROM users WHERE username='" . $_POST['username'] . "'");
    $user = $res->fetch_assoc();

    if ($user && $user['password'] == $_POST['password']) {
        $_SESSION['user'] = $user;
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/footer.css">
    <title>Авторизация - EFL-ФАН</title>
</head>
<body>

<?php include "header.php"; ?>

<div class="page-container">
    <form method="POST">
        <h1 style="color: white; margin-top: 0;">Авторизация</h1>
        <input name="username" placeholder="Имя пользователя" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <button>Войти</button>
    </form>
</div>

<?php include "footer.php"; ?>
</body>
</html>