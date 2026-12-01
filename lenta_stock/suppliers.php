<?php
require_once 'includes/check_access.php';
require_once 'config/db.php';
require_once 'classes/Supplier.php';
requireAuth();
if (!isAdmin()) {
    header('Location: dashboard.php');
    exit;
}

$db = new Database();
$sup = new Supplier($db->getConnection());

if (isset($_GET['delete'])) {
    $sup->delete((int)$_GET['delete']);
    header('Location: suppliers.php');
    exit;
}

$error = '';
$editItem = null;
if (isset($_GET['edit'])) {
    $editItem = $sup->readOne((int)$_GET['edit']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $inn = trim($_POST['inn'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $id = (int)($_POST['id_supplier'] ?? 0);
    if ($name === '' || $inn === '') {
        $error = 'Заполните наименование и ИНН';
        if ($id > 0) { $editItem = $sup->readOne($id); }
    } else {
        if ($id > 0) { $sup->update($id, $name, $inn, $phone, $address); }
        else { $sup->create($name, $inn, $phone, $address); }
        header('Location: suppliers.php');
        exit;
    }
}

$list = $sup->readAll();
require_once 'layout/start.php';
?>
<h2>Поставщики</h2>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<table>
    <tr><th>Наименование</th><th>ИНН</th><th>Телефон</th><th>Адрес</th><th>Действия</th></tr>
    <?php while ($row = mysqli_fetch_assoc($list)): ?>
    <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['inn']) ?></td>
        <td><?= htmlspecialchars($row['phone']) ?></td>
        <td><?= htmlspecialchars($row['address']) ?></td>
        <td>
            <a class="btn" href="suppliers.php?edit=<?= $row['id_supplier'] ?>">Изменить</a>
            <a class="btn btn-danger" href="suppliers.php?delete=<?= $row['id_supplier'] ?>"
               onclick="return confirm('Удалить запись?')">Удалить</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<h3><?= $editItem ? 'Редактирование поставщика' : 'Добавить поставщика' ?></h3>
<form method="post" class="form">
    <input type="hidden" name="id_supplier" value="<?= $editItem['id_supplier'] ?? 0 ?>">
    <p>Наименование <input type="text" name="name" required
        value="<?= htmlspecialchars($editItem['name'] ?? '') ?>"></p>
    <p>ИНН <input type="text" name="inn" required
        value="<?= htmlspecialchars($editItem['inn'] ?? '') ?>"></p>
    <p>Телефон <input type="text" name="phone"
        value="<?= htmlspecialchars($editItem['phone'] ?? '') ?>"></p>
    <p>Адрес <input type="text" name="address"
        value="<?= htmlspecialchars($editItem['address'] ?? '') ?>"></p>
    <button class="btn" type="submit">Сохранить</button>
    <?php if ($editItem): ?><a class="btn" href="suppliers.php">Отмена</a><?php endif; ?>
</form>
<?php
require_once 'layout/end.php';
?>