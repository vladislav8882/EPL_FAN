<?php
session_start();
include "db.php";
include "header.php";
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/address.css">
    <link rel="stylesheet" href="css/footer.css">
    <title>Где мы? - EFL-ФАН</title>
</head>
<body>

<div class="page-container">
    <div class="address-content">
        <h1>Где нас найти?</h1>

        <div class="contact-info">
            <div class="contact-section">
                <h2>Адрес магазина</h2>
                <p>г. Москва, ул. Футбольная, д. 10</p>
                <p>Метро "Стадион" (выход 3)</p>
            </div>

            <div class="contact-section">
                <h2>Время работы</h2>
                <p>Понедельник - Пятница: 10:00 - 20:00</p>
                <p>Суббота: 11:00 - 19:00</p>
                <p>Выходной: Воскресенье</p>
            </div>

            <div class="contact-section">
                <h2>Контакты</h2>
                <p>Телефон: +7 (495) 123-45-67</p>
                <p>Email: info@epl-fan.ru</p>
                
            </div>
        </div>

        <div class="map-placeholder">
            <h2>МЫ ЗДЕСЬ 👇</h2>
            
                <div style="position:relative;overflow:hidden;">
                    <a href="https://yandex.com/maps/66/omsk/?utm_medium=mapframe&utm_source=maps" style="color:#eee;font-size:12px;position:absolute;top:0px; width:100%;">Омск</a>
                    <a href="https://yandex.com/maps/66/omsk/?ll=73.377292%2C54.980724&mode=whatshere&utm_medium=mapframe&utm_source=maps&whatshere%5Bpoint%5D=73.376863%2C54.980751&whatshere%5Bzoom%5D=19&z=19" style="color:#eee;font-size:12px;position:absolute;top:14px;">Улица Ленина, 20 — Яндекс Карты</a>
                    <iframe src="https://yandex.com/map-widget/v1/?ll=73.377292%2C54.980724&mode=whatshere&whatshere%5Bpoint%5D=73.376863%2C54.980751&whatshere%5Bzoom%5D=19&z=19" width="1000" height="800" frameborder="1" allowfullscreen="true" style="position:relative;"></iframe></div><!-- Здесь можно добавить iframe с Яндекс.Картами или Google Maps -->
            
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
</body>
</html>