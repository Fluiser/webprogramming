<h1>Загрузка фотографии</h1>

<?php if ($error !== ""): ?>
    <p class="msg-error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="stack-form">
    <label>
        Ваше имя
        <input type="text" name="uploader_name" value="<?= htmlspecialchars($user["name"] ?? "") ?>" required />
    </label>
    <label>
        Ваш Email
        <input type="email" name="uploader_email" value="<?= htmlspecialchars($user["email"] ?? "") ?>" required />
    </label>
    <label>
        Атрибут title (заголовок)
        <input type="text" name="title" placeholder="Например, Закат на море" required />
    </label>
    <label>
        Атрибут alt (описание для SEO)
        <input type="text" name="alt" placeholder="Описание содержимого изображения" required />
    </label>
    <label>
        Файл изображения (JPG, PNG, GIF, WEBP до 5 МБ)
        <input type="file" name="photo" accept="image/*" required />
    </label>
    <button type="submit" class="btn">Загрузить</button>
</form>