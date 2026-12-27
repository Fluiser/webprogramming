<p><a href="photo.php?id=<?= (int)$photo["id"] ?>">← Вернуться к фотографии</a></p>
<h1>Редактирование SEO-атрибутов</h1>

<?php if ($message !== ""): ?>
    <p class="msg-ok"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<img
    src="uploads/thumbs/<?= rawurlencode($photo["thumb_filename"]) ?>"
    alt="<?= htmlspecialchars($photo["alt"]) ?>"
    title="<?= htmlspecialchars($photo["title"]) ?>"
    class="preview-thumb"
/>

<form method="post" class="stack-form">
    <input type="hidden" name="id" value="<?= (int)$photo["id"] ?>" />
    <label>
        Атрибут title
        <input type="text" name="title" value="<?= htmlspecialchars($photo["title"]) ?>" required />
    </label>
    <label>
        Атрибут alt
        <input type="text" name="alt" value="<?= htmlspecialchars($photo["alt"]) ?>" required />
    </label>
    <button type="submit" class="btn">Сохранить изменения</button>
</form>