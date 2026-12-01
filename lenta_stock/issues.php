<?php
require_once 'includes/check_access.php';
require_once 'config/db.php';
require_once 'classes/Issue.php';
require_once 'classes/Product.php';
require_once 'classes/Warehouse.php';
require_once 'classes/Stock.php';
requireAuth();

$db = new Database();
$conn = $db->getConnection();
$iss = new Issue($conn);
$prod = new Product($conn);
$wh = new Warehouse($conn);
$stock = new Stock($conn);

if (isset($_GET['delete'])) {
    if (!isAdmin()) { header('Location: dashboard.php'); exit; }
    $iss->delete((int)$_GET['delete']);
    header('Location: issues.php');
    exit;
}

$error = '';
$editItem = null;
if (isset($_GET['edit'])) {
    if (!isAdmin()) { header('Location: dashboard.php'); exit; }
    $editItem = $iss->readOne((int)$_GET['edit']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id_issue'] ?? 0);
    if ($id > 0 && !isAdmin()) { header('Location: dashboard.php'); exit; }
    $doc_number = trim($_POST['doc_number'] ?? '');
    $issue_date = trim($_POST['issue_date'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 0);
    $reason = trim($_POST['reason'] ?? '');
    $id_product = (int)($_POST['id_product'] ?? 0);
    $id_warehouse = (int)($_POST['id_warehouse'] ?? 0);
    if ($doc_number === '' || $issue_date === '' || $quantity <= 0
        || $reason === '' || $id_product <= 0 || $id_warehouse <= 0) {
        $error = 'Заполните номер документа, дату, количество, причину и выберите товар и склад';
        if ($id > 0) { $editItem = $iss->readOne($id); }
    } else {
        // проверка остатка: при редактировании добавляем старое количество обратно
        $available = $stock->getStock($id_product);
        if ($id > 0 && $editItem && (int)$editItem['id_product'] === $id_product) {
            $available += (int)$editItem['quantity'];
        }
        if ($quantity > $available) {
            $error = "Недостаточно товара на складе: доступно $available";
            if ($id > 0) { $editItem = $iss->readOne($id); }
        } else {
            if ($id > 0) {
                $iss->update($id, $doc_number, $issue_date, $quantity, $reason,
                             $id_product, $id_warehouse, $editItem['id_user']);
            } else {
                $iss->create($doc_number, $issue_date, $quantity, $reason,
                             $id_product, $id_warehouse, $_SESSION['user_id']);
            }
            header('Location: issues.php');
            exit;
        }
    }
}

$list = $iss->readAll();
$products = $prod->readAll();
$warehouses = $wh->readAll();
require_once 'layout/start.php';
?>
<h2>Расход товара</h2>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<table>
    <tr>
        <th>Номер документа</th><th>Дата</th><th>Товар</th><th>Склад</th>
        <th>Кол-во</th><th>Причина</th><th>Сотрудник</th>
        <?php if (isAdmin()): ?><th>Действия</th><?php endif; ?>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($list)): ?>
    <tr>
        <td><?= htmlspecialchars($row['doc_number']) ?></td>
        <td><?= htmlspecialchars($row['issue_date']) ?></td>
        <td><?= htmlspecialchars($row['product_name']) ?></td>
        <td><?= htmlspecialchars($row['warehouse_name']) ?></td>
        <td><?= $row['quantity'] ?></td>
        <td><?= htmlspecialchars($row['reason']) ?></td>
        <td><?= htmlspecialchars($row['user_name']) ?></td>
        <?php if (isAdmin()): ?>
        <td>
            <a class="btn" href="issues.php?edit=<?= $row['id_issue'] ?>">Изменить</a>
            <a class="btn btn-danger" href="issues.php?delete=<?= $row['id_issue'] ?>"
               onclick="return confirm('Удалить запись?')">Удалить</a>
        </td>
        <?php endif; ?>
    </tr>
    <?php endwhile; ?>
</table>

<h3><?= $editItem ? 'Редактирование расхода' : 'Оформить расход' ?></h3>
<form method="post" class="form">
    <input type="hidden" name="id_issue" value="<?= $editItem['id_issue'] ?? 0 ?>">
    <p>Номер документа <input type="text" name="doc_number" required
        value="<?= htmlspecialchars($editItem['doc_number'] ?? '') ?>"></p>
    <p>Дата расхода <input type="date" name="issue_date" required
        value="<?= htmlspecialchars($editItem['issue_date'] ?? '') ?>"></p>
    <p>Товар
        <select name="id_product" required>
            <option value="">— выберите товар —</option>
            <?php while ($p = mysqli_fetch_assoc($products)): ?>
            <option value="<?= $p['id_product'] ?>"
                <?= ($editItem && (int)$editItem['id_product'] === (int)$p['id_product']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['name']) ?>
            </option>
            <?php endwhile; ?>
        </select>
    </p>
    <p>Склад
        <select name="id_warehouse" required>
            <option value="">— выберите склад —</option>
            <?php while ($w = mysqli_fetch_assoc($warehouses)): ?>
            <option value="<?= $w['id_warehouse'] ?>"
                <?= ($editItem && (int)$editItem['id_warehouse'] === (int)$w['id_warehouse']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($w['name']) ?>
            </option>
            <?php endwhile; ?>
        </select>
    </p>
    <p>Количество <input type="number" min="1" name="quantity" required
        value="<?= $editItem['quantity'] ?? '' ?>"></p>
    <p>Причина расхода
        <select name="reason" required>
            <?php
            $reasons = ['Отгрузка в торговый зал', 'Возврат поставщику', 'Списание (истёк срок годности)'];
            $current = $editItem['reason'] ?? 'Отгрузка в торговый зал';
            foreach ($reasons as $r): ?>
            <option value="<?= htmlspecialchars($r) ?>" <?= $current === $r ? 'selected' : '' ?>>
                <?= htmlspecialchars($r) ?>
            </option>
            <?php endforeach; ?>
        </select>
    </p>
    <button class="btn" type="submit">Сохранить</button>
    <?php if ($editItem): ?><a class="btn" href="issues.php">Отмена</a><?php endif; ?>
</form>
<?php
require_once 'layout/end.php';
?>