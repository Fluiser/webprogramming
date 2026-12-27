<?php
session_start();

const ALLOWED_THEMES = [
    "light" => "theme_light.css",
    "dark" => "theme_dark.css",
    "ocean" => "theme_ocean.css"
];

function getThemeKey(): string {
    $theme =$_COOKIE["site_theme"] ?? "light";
    return array_key_exists($theme, ALLOWED_THEMES) ?$theme : "light";
}

function getThemeFile(): string {
    return ALLOWED_THEMES[getThemeKey()];
}

function isAuthorized(): bool {
    return isset($_SESSION["user"]);
}

function requireAuth(): void {
    if (!isAuthorized()) {
        header("Location: login.php");
        exit;
    }
}

function renderNav(string $active = ""): void {
    $user = htmlspecialchars($_SESSION["user"] ?? "Гость", ENT_QUOTES, "UTF-8");
    $links = [
        "a.php" => "Страница A",
        "b.php" => "Страница B",
        "tasks.php" => "Задания 8.3.1",
        "groups.php" => "Группа (XLS)",
        "gallery.php" => "Галерея",
        "setting.php" => "Настройки"
    ];

    echo '<nav class="top-nav">';
    foreach ($links as$href => $label) {$cls = $active ===$href ? ' class="active"' : "";
        echo "<a href=\"{$href}\"{$cls}>{$label}</a>";
    }
    if (isAuthorized()) {
        echo "<span class=\"nav-user\">{$user} (<a href=\"logout.php\">Выйти</a>)</span>";
    } else {
        echo '<span class="nav-user"><a href="login.php">Вход</a> | <a href="reg.php">Регистрация</a></span>';
    }
    echo "</nav>";
}