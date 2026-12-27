<?php
require_once "auth.php";

$message = "";
$usersFile = __DIR__ . "/users.json";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = trim($_POST["login"] ?? "");
    $password =$_POST["password"] ?? "";
    $users = file_exists($usersFile) ? json_decode(file_get_contents($usersFile), true) : [];

    if (is_array($users) && isset($users[$login]) && password_verify($password, $users[$login])) {
        $_SESSION["user"] = $login;
        header("Location: index.php");
        exit;
    }

    $message = "Неверный логин или пароль.";
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Авторизация</title>
    <link rel="stylesheet" href="<?= getThemeFile() ?>" />
</head>
<body>
    <?php renderNav(); ?>
    <main class="box">
        <h1>Вход</h1>
        <?php if ($message !== ""): ?>
            <p class="msg-error"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
        <form method="post" class="stack-form">
            <label>Логин: <input type="text" name="login" required /></label>
            <label>Пароль: <input type="password" name="password" required /></label>
            <button type="submit">Войти</button>
        </form>
        <p class="hint">Нет аккаунта? <a href="reg.php">Зарегистрироваться</a></p>
    </main>
</body>
</html>