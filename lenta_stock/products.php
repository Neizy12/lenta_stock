<?php
require_once 'includes/check_access.php';
require_once 'config/db.php';
require_once 'classes/Product.php';
require_once 'classes/Category.php';
requireAuth();

$db = new Database();
$conn = $db->getConnection();
$prod = new Product($conn);
$cat = new Category($conn);

if (isset($_GET['delete'])) {
    if (!isAdmin()) { header('Location: dashboard.php'); exit; }
    if (!$prod->delete((int)$_GET['delete'])) {
        header('Location: products.php?err=1');
        exit;
    }
    header('Location: products.php');
    exit;
}

$error = '';
$editItem = null;
if (isset($_GET['edit'])) {
    if (!isAdmin()) { header('Location: dashboard.php'); exit; }
    $editItem = $prod->readOne((int)$_GET['edit']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isAdmin()) { header('Location: dashboard.php'); exit; }
    $name = trim($_POST['name'] ?? '');
    $article = trim($_POST['article'] ?? '');
    $unit = trim($_POST['unit'] ?? '') ?: 'шт';
    $price = (float)($_POST['price'] ?? 0);
    $min_stock = (int)($_POST['min_stock'] ?? 0);
    $id_category = (int)($_POST['id_category'] ?? 0);
    $id = (int)($_POST['id_product'] ?? 0);
    if ($name === '' || $article === '' || $price <= 0 || $id_category <= 0) {
        $error = 'Заполните наименование, артикул, цену и выберите категорию';
        if ($id > 0) { $editItem = $prod->readOne($id); }
    } else {
        if ($id > 0) { $prod->update($id, $name, $article, $unit, $price, $min_stock, $id_category); }
        else { $prod->create($name, $article, $unit, $price, $min_stock, $id_category); }
        header('Location: products.php');
        exit;
    }
}

$list = $prod->readAll();
$categories = $cat->readAll();
require_once 'layout/start.php';
?>
<h2>Товары</h2>
<?php if (isset($_GET['err'])): ?>
    <p class="error">Не удалось удалить товар: на него ссылаются приходные или расходные операции.</p>
<?php endif; ?>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<table>
    <tr>
        <th>Наименование</th><th>Артикул</th><th>Ед.</th><th>Цена, руб.</th>
        <th>Мин. запас</th><th>Категория</th>
        <?php if (isAdmin()): ?><th>Действия</th><?php endif; ?>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($list)): ?>
    <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['article']) ?></td>
        <td><?= htmlspecialchars($row['unit']) ?></td>
        <td><?= number_format((float)$row['price'], 2, '.', ' ') ?></td>
        <td><?= $row['min_stock'] ?></td>
        <td><?= htmlspecialchars($row['category_name']) ?></td>
        <?php if (isAdmin()): ?>
        <td>
            <a class="btn" href="products.php?edit=<?= $row['id_product'] ?>">Изменить</a>
            <a class="btn btn-danger" href="products.php?delete=<?= $row['id_product'] ?>"
               onclick="return confirm('Удалить товар?')">Удалить</a>
        </td>
        <?php endif; ?>
    </tr>
    <?php endwhile; ?>
</table>

<?php if (isAdmin()): ?>
<h3><?= $editItem ? 'Редактирование товара' : 'Добавить товар' ?></h3>
<form method="post" class="form">
    <input type="hidden" name="id_product" value="<?= $editItem['id_product'] ?? 0 ?>">
    <p>Наименование <input type="text" name="name" required
        value="<?= htmlspecialchars($editItem['name'] ?? '') ?>"></p>
    <p>Артикул <input type="text" name="article" required
        value="<?= htmlspecialchars($editItem['article'] ?? '') ?>"></p>
    <p>Единица измерения <input type="text" name="unit"
        value="<?= htmlspecialchars($editItem['unit'] ?? 'шт') ?>"></p>
    <p>Цена, руб. <input type="number" step="0.01" min="0" name="price" required
        value="<?= $editItem['price'] ?? '' ?>"></p>
    <p>Минимальный запас <input type="number" min="0" name="min_stock"
        value="<?= $editItem['min_stock'] ?? 0 ?>"></p>
    <p>Категория
        <select name="id_category" required>
            <option value="">— выберите категорию —</option>
            <?php while ($c = mysqli_fetch_assoc($categories)): ?>
            <option value="<?= $c['id_category'] ?>"
                <?= ($editItem && (int)$editItem['id_category'] === (int)$c['id_category']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
            <?php endwhile; ?>
        </select>
    </p>
    <button class="btn" type="submit">Сохранить</button>
    <?php if ($editItem): ?><a class="btn" href="products.php">Отмена</a><?php endif; ?>
</form>
<?php else: ?>
<p>Добавление, изменение и удаление товаров выполняет администратор.</p>
<?php endif; ?>
<?php
require_once 'layout/end.php';
?>