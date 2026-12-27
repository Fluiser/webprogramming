<?php
require_once "auth.php";

$saved = false;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $selected = $_POST["theme"] ?? "light";
    if (array_key_exists($selected, ALLOWED_THEMES)) {
        setcookie("site_theme", $selected, time() + 86400 * 30, "/");
        $_COOKIE["site_theme"] = $selected;
        $saved = true;
    }
}
$currentTheme = getThemeKey();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Настройки темы</title>
    <link rel="stylesheet" href="<?= getThemeFile() ?>" />
</head>
<body>
    <?php renderNav("setting.php"); ?>
    <main class="box">
        <h1>Выбор оформления сайта</h1>
        <?php if ($saved): ?>
            <p class="msg-ok">Тема сохранена в cookies.</p>
        <?php endif; ?>
        <form method="post" class="stack-form">
            <label><input type="radio" name="theme" value="light" <?= $currentTheme === "light" ? "checked" : "" ?> /> Светлая тема (theme_light.css)</label>
            <label><input type="radio" name="theme" value="dark" <?= $currentTheme === "dark" ? "checked" : "" ?> /> Тёмная тема (theme_dark.css)</label>
            <label><input type="radio" name="theme" value="ocean" <?= $currentTheme === "ocean" ? "checked" : "" ?> /> Морская тема (theme_ocean.css)</label>
            <button type="submit">Применить</button>
        </form>
    </main>
</body>
</html>