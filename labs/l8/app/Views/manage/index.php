<h1>Управление пользователями и комментариями</h1>
<p class="hint">
    Ваша роль: <strong><?= htmlspecialchars($current["role"]) ?></strong>.
    <?= $isAdmin ? "Вы можете редактировать и удалять любые записи." : "Вы можете просматривать таблицы и редактировать только свои записи." ?>
</p>

<?php if ($message !== ""): ?>
    <p class="msg-ok"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<h2>Пользователи</h2>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Email</th>
                <th>Роль</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <?php $canEdit = $isAdmin || (int)$u["id"] === (int)$current["id"]; ?>
                <tr>
                    <td><?= (int)$u["id"] ?></td>
                    <?php if ($canEdit): ?>
                        <td colspan="4">
                            <form method="post" class="table-form">
                                <input type="hidden" name="id" value="<?= (int)$u["id"] ?>" />
                                <input type="text" name="name" value="<?= htmlspecialchars($u["name"]) ?>" required />
                                <input type="email" name="email" value="<?= htmlspecialchars($u["email"]) ?>" required />
                                <?php if ($isAdmin): ?>
                                    <select name="role">
                                        <option value="user" <?= $u["role"] === "user" ? "selected" : "" ?>>user</option>
                                        <option value="admin" <?= $u["role"] === "admin" ? "selected" : "" ?>>admin</option>
                                    </select>
                                <?php else: ?>
                                    <span><?= htmlspecialchars($u["role"]) ?></span>
                                <?php endif; ?>
                                <button type="submit" name="action" value="update_user" class="btn">Сохранить</button>
                                <?php if ($isAdmin && (int)$u["id"] !== (int)$current["id"]): ?>
                                    <button type="submit" name="action" value="delete_user" class="btn btn-danger">Удалить</button>
                                <?php endif; ?>
                            </form>
                        </td>
                    <?php else: ?>
                        <td><?= htmlspecialchars($u["name"]) ?></td>
                        <td><?= htmlspecialchars($u["email"]) ?></td>
                        <td><?= htmlspecialchars($u["role"]) ?></td>
                        <td>Только просмотр</td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<h2 style="margin-top: 24px;">Комментарии</h2>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Фото</th>
                <th>Автор</th>
                <th>Текст</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($comments as $c): ?>
                <?php $canEdit = $isAdmin || (int)$c["user_id"] === (int)$current["id"]; ?>
                <tr>
                    <td><?= (int)$c["id"] ?></td>
                    <td><a href="photo.php?id=<?= (int)$c["photo_id"] ?>"><?= htmlspecialchars($c["photo_title"]) ?></a></td>
                    <?php if ($canEdit): ?>
                        <td colspan="3">
                            <form method="post" class="table-form">
                                <input type="hidden" name="id" value="<?= (int)$c["id"] ?>" />
                                <input type="text" name="author_name" value="<?= htmlspecialchars($c["author_name"]) ?>" required />
                                <input type="text" name="body" value="<?= htmlspecialchars($c["body"]) ?>" required />
                                <button type="submit" name="action" value="update_comment" class="btn">Сохранить</button>
                                <button type="submit" name="action" value="delete_comment" class="btn btn-danger">Удалить</button>
                            </form>
                        </td>
                    <?php else: ?>
                        <td><?= htmlspecialchars($c["author_name"]) ?></td>
                        <td><?= htmlspecialchars($c["body"]) ?></td>
                        <td>Только просмотр</td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>