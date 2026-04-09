<?php
// session_start() убрана отсюда, добавлена в каждый файл отдельно
?>

<header>
    <div class="header-inner">
        <a href="index.php" class="brand">
            <h2>EPL-ФАН</h2>
            <img src="images/EFL FLAG.png" alt="EFL FLAG" class="brand-logo">
        </a>

        <nav class="main-nav">
            <a href="news.php">Новости</a>
            <a href="index.php">Каталог</a>
            <a href="address.php">Где мы?</a>
            <?php if(isset($_SESSION['user'])){ ?>
                <a href="orders.php">Мои заказы</a>
            <?php } ?>
            
        </nav>

        <div class="header-actions">
            <?php if(!isset($_SESSION['user'])){ ?>
                <a class="button" href="login.php">Авторизация</a>
                <a class="button primary" href="register.php">Регистрация</a>
            <?php }else{  ?>
            <?php if($_SESSION['user']['role_id'] == 2){ ?>
                <a class="button" href="admin.php">Панель администратора</a>
            <?php } ?>
                <a class="button" href="logout.php">Выйти</a>
            <?php } ?>
        </div>
    </div>
</header>