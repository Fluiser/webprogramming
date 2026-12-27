<h1>Регистрация</h1>

<?php if ($error !== ""): ?>
    <p class="msg-error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" class="stack-form">
    <label>Имя <input type="text" name="name" required /></label>
    <label>Email <input type="email" name="email" required /></label>
    <label>Пароль <input type="password" name="password" minlength="4" required /></label>
    <button type="submit" class="btn">Зарегистрироваться</button>
</form>