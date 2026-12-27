<h1>Авторизация</h1>

<?php if ($error !== ""): ?>
    <p class="msg-error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" class="stack-form">
    <label>Email <input type="email" name="email" required /></label>
    <label>Пароль <input type="password" name="password" required /></label>
    <button type="submit" class="btn">Войти</button>
</form>

<p class="hint">
    <a href="register.php">Регистрация</a> · <a href="recover.php">Забыли пароль?</a>
</p>