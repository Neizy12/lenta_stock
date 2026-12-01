<?php
require_once 'includes/check_access.php';
require_once 'config/db.php';
require_once 'classes/Category.php';
requireAuth();

if (!isAdmin()) {
    header('Location: dashboard.php');
    exit;
}

$db = new Database();
$cat = new Category($db->getConnection());

if (isset($_GET['delete'])) {
    $cat->delete((int)$_GET['delete']);
    header('Location: categories.php');
    exit;
}

$error = '';
$editItem = null;
if (isset($_GET['edit'])) {
    $editItem = $cat->readOne((int)$_GET['edit']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $id = (int)($_POST['id_category'] ?? 0);
    if ($name === '') {
        $error = 'Заполните наименование категории';
        if ($id > 0) { $editItem = $cat->readOne($id); }
    } else {
        if ($id > 0) { $cat->update($id, $name, $description); }
        else { $cat->create($name, $description); }
        header('Location: categories.php');
        exit;
    }
}

$list = $cat->readAll();
require_once 'layout/start.php';
?>
<h2>Категории товаров</h2>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<table>
    <tr><th>Наименование</th><th>Описание</th><th>Действия</th></tr>
    <?php while ($row = mysqli_fetch_assoc($list)): ?>
    <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['description']) ?></td>
        <td>
            <a class="btn" href="categories.php?edit=<?= $row['id_category'] ?>">Изменить</a>
            <a class="btn btn-danger" href="categories.php?delete=<?= $row['id_category'] ?>"
               onclick="return confirm('Удалить запись?')">Удалить</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<h3><?= $editItem ? 'Редактирование категории' : 'Добавить категорию' ?></h3>
<form method="post" class="form">
    <input type="hidden" name="id_category" value="<?= $editItem['id_category'] ?? 0 ?>">
    <p>Наименование <input type="text" name="name" required
        value="<?= htmlspecialchars($editItem['name'] ?? '') ?>"></p>
    <p>Описание <input type="text" name="description"
        value="<?= htmlspecialchars($editItem['description'] ?? '') ?>"></p>
    <button class="btn" type="submit">Сохранить</button>
    <?php if ($editItem): ?><a class="btn" href="categories.php">Отмена</a><?php endif; ?>
</form>
<?php
require_once 'layout/end.php';
?>