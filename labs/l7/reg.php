<?php
require_once "auth.php";

$message = "";
$usersFile = __DIR__ . "/users.json";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = trim($_POST["login"] ?? "");
    $password =$_POST["password"] ?? "";

    if ($login === "" || strlen($password) < 4) {$message = "Введите логин и пароль (минимум 4 символа).";
    } else {
        $users = file_exists($usersFile) ? json_decode(file_get_contents($usersFile), true) : [];
        if (!is_array($users)) {$users = [];
        }

        if (isset($users[$login])) {$message = "Пользователь с таким логином уже существует.";
        } else {
            $users[$login] = password_hash($password, PASSWORD_DEFAULT);
            file_put_contents($usersFile, json_encode($users, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
            $_SESSION["user"] = $login;
            header("Location: index.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Регистрация</title>
    <link rel="stylesheet" href="<?= getThemeFile() ?>" />
</head>
<body>
    <?php renderNav(); ?>
    <main class="box">
        <h1>Регистрация</h1>
        <?php if ($message !== ""): ?>
            <p class="msg-error"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
        <form method="post" class="stack-form">
            <label>Логин: <input type="text" name="login" required /></label>
            <label>Пароль: <input type="password" name="password" minlength="4" required /></label>
            <button type="submit">Зарегистрироваться</button>
        </form>
        <p class="hint">Уже есть аккаунт? <a href="login.php">Войти</a></p>
    </main>
</body>
</html>