<h1>Восстановление пароля</h1>

<?php if ($error !== ""): ?>
    <p class="msg-error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<?php if ($message !== ""): ?>
    <p class="msg-ok"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<?php if ($token === ""): ?>
    <form method="post" class="stack-form">
        <input type="hidden" name="action" value="request" />
        <label>Введите ваш Email <input type="email" name="email" required /></label>
        <button type="submit" class="btn">Получить код восстановления</button>
    </form>
<?php else: ?>
    <form method="post" class="stack-form">
        <input type="hidden" name="action" value="reset" />
        <label>Токен восстановления <input type="text" name="token" value="<?= htmlspecialchars($token) ?>" required /></label>
        <label>Новый пароль <input type="password" name="password" minlength="4" required /></label>
        <button type="submit" class="btn">Сменить пароль</button>
    </form>
<?php endif; ?>