<?php $authUser = $_SESSION["user"] ?? null; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($pageTitle ?? "Галерея") ?></title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <header class="top-nav">
        <a href="index.php" class="brand">Фотогалерея MVC</a>
        <nav class="nav-links">
            <a href="index.php">Галерея</a>
            <a href="upload.php">Загрузить фото</a>
            <?php if ($authUser): ?>
                <a href="manage.php">Управление</a>
                <span class="user-badge"><?= htmlspecialchars($authUser["name"]) ?> (<?= htmlspecialchars($authUser["role"]) ?>)</span>
                <a href="logout.php">Выйти</a>
            <?php else: ?>
                <a href="login.php">Вход</a>
                <a href="register.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="container">
        <?php require $viewFile; ?>
    </main>
</body>
</html>