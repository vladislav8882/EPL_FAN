<?php
session_start();
include "db.php"; 

$res = $conn->query("SELECT * FROM news");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/footer.css">
    <title>Новости - EPL-ФАН</title>
</head>
<body>

<?php include "header.php"; ?>

<div class="page-container">
    <?php while($row = $res->fetch_assoc()): ?>
        <article class="news-item">
            <h3><?= htmlspecialchars($row['title']) ?></h3>
            <?php if (!empty($row['image'])): ?>
                <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>" class="news-image">
            <?php endif; ?>
            <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
        </article>
    <?php endwhile; ?>
</div>

<?php include "footer.php"; ?>
</body>
</html>