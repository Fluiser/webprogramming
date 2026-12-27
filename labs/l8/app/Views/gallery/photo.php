<p><a href="index.php">← Вернуться в галерею</a></p>

<article class="photo-full">
    <h1><?= htmlspecialchars($photo["title"]) ?></h1>
    <img
        src="uploads/originals/<?= rawurlencode($photo["filename"]) ?>"
        alt="<?= htmlspecialchars($photo["alt"]) ?>"
        title="<?= htmlspecialchars($photo["title"]) ?>"
    />
    <div class="photo-stats">
        <span>Просмотров: <strong><?= (int)$photo["views"] ?></strong></span>
        <span>Загрузил: <?= htmlspecialchars($photo["uploader_name"]) ?> (<?= htmlspecialchars($photo["uploader_email"]) ?>)</span>
        <a href="edit.php?id=<?= (int)$photo["id"] ?>" class="btn btn-secondary">Редактировать title / alt</a>
    </div>
</article>

<section class="comments-section">
    <h2>Комментарии (<?= count($comments) ?>)</h2>

    <?php if ($error !== ""): ?>
        <p class="msg-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" class="stack-form">
        <label>
            Ваше имя
            <input type="text" name="author_name" value="<?= htmlspecialchars($_SESSION["user"]["name"] ?? "") ?>" required />
        </label>
        <label>
            Комментарий
            <textarea name="body" rows="3" required></textarea>
        </label>
        <button type="submit" class="btn">Добавить комментарий</button>
    </form>

    <div class="comments-list">
        <?php foreach ($comments as $c): ?>
            <div class="comment-item">
                <div class="comment-head">
                    <strong><?= htmlspecialchars($c["author_name"]) ?></strong>
                    <span><?= htmlspecialchars($c["created_at"]) ?></span>
                </div>
                <p><?= nl2br(htmlspecialchars($c["body"])) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>