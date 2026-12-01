<?php
require_once 'includes/check_access.php';
require_once 'config/db.php';
require_once 'classes/Warehouse.php';
requireAuth();
if (!isAdmin()) {
    header('Location: dashboard.php');
    exit;
}

$db = new Database();
$wh = new Warehouse($db->getConnection());

if (isset($_GET['delete'])) {
    $wh->delete((int)$_GET['delete']);
    header('Location: warehouses.php');
    exit;
}

$error = '';
$editItem = null;
if (isset($_GET['edit'])) {
    $editItem = $wh->readOne((int)$_GET['edit']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $storage_type = trim($_POST['storage_type'] ?? '');
    $id = (int)($_POST['id_warehouse'] ?? 0);
    if ($name === '') {
        $error = 'Заполните наименование склада';
        if ($id > 0) { $editItem = $wh->readOne($id); }
    } else {
        if ($id > 0) { $wh->update($id, $name, $address, $storage_type); }
        else { $wh->create($name, $address, $storage_type); }
        header('Location: warehouses.php');
        exit;
    }
}

$list = $wh->readAll();
require_once 'layout/start.php';
?>
<h2>Склады</h2>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<table>
    <tr><th>Наименование</th><th>Адрес</th><th>Тип хранения</th><th>Действия</th></tr>
    <?php while ($row = mysqli_fetch_assoc($list)): ?>
    <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['address']) ?></td>
        <td><?= htmlspecialchars($row['storage_type']) ?></td>
        <td>
            <a class="btn" href="warehouses.php?edit=<?= $row['id_warehouse'] ?>">Изменить</a>
            <a class="btn btn-danger" href="warehouses.php?delete=<?= $row['id_warehouse'] ?>"
               onclick="return confirm('Удалить запись?')">Удалить</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<h3><?= $editItem ? 'Редактирование склада' : 'Добавить склад' ?></h3>
<form method="post" class="form">
    <input type="hidden" name="id_warehouse" value="<?= $editItem['id_warehouse'] ?? 0 ?>">
    <p>Наименование <input type="text" name="name" required
        value="<?= htmlspecialchars($editItem['name'] ?? '') ?>"></p>
    <p>Адрес <input type="text" name="address"
        value="<?= htmlspecialchars($editItem['address'] ?? '') ?>"></p>
    <p>Тип хранения <input type="text" name="storage_type"
        value="<?= htmlspecialchars($editItem['storage_type'] ?? '') ?>"></p>
    <button class="btn" type="submit">Сохранить</button>
    <?php if ($editItem): ?><a class="btn" href="warehouses.php">Отмена</a><?php endif; ?>
</form>
<?php
require_once 'layout/end.php';
?>