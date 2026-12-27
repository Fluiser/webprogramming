<h1>Галерея фотографий (по популярности)</h1>

<?php if (empty($photos)): ?>
    <p>Фотографий пока нет. <a href="upload.php">Загрузите первую</a>.</p>
<?php else: ?>
    <div class="gallery-grid">
        <?php foreach ($photos as $photo): ?>
            <article class="photo-card">
                <a href="photo.php?id=<?= (int)$photo["id"] ?>">
                    <img
                        src="uploads/thumbs/<?= rawurlencode($photo["thumb_filename"]) ?>"
                        alt="<?= htmlspecialchars($photo["alt"]) ?>"
                        title="<?= htmlspecialchars($photo["title"]) ?>"
                    />
                </a>
                <div class="photo-meta">
                    <h3><?= htmlspecialchars($photo["title"]) ?></h3>
                    <p>Автор: <?= htmlspecialchars($photo["uploader_name"]) ?></p>
                    <p>Просмотров: <strong><?= (int)$photo["views"] ?></strong></p>
                    <a href="edit.php?id=<?= (int)$photo["id"] ?>" class="link-small">Редактировать SEO</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>