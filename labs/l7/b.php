<?php
require_once "auth.php";
requireAuth();
setcookie("last_page", "b.php", time() + 86400 * 30, "/");

$srcFile = __DIR__ . "/lab_src2.html";
$content = file_exists($srcFile) ? file_get_contents($srcFile) : "<p>Файл lab_src2.html не найден.</p>";
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Страница B</title>
    <link rel="stylesheet" href="<?= getThemeFile() ?>" />
</head>
<body>
    <?php renderNav("b.php"); ?>
    <main class="box">
        <h1>Страница B (lab_src2.html)</h1>
        <div class="lab-content"><?= $content ?></div>
    </main>
</body>
</html>