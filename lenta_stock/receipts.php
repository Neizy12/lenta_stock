<?php
require_once 'includes/check_access.php';
require_once 'config/db.php';
require_once 'classes/Receipt.php';
require_once 'classes/Product.php';
require_once 'classes/Supplier.php';
require_once 'classes/Warehouse.php';
requireAuth();

$db = new Database();
$conn = $db->getConnection();
$rec = new Receipt($conn);
$prod = new Product($conn);
$sup = new Supplier($conn);
$wh = new Warehouse($conn);

if (isset($_GET['delete'])) {
    if (!isAdmin()) { header('Location: dashboard.php'); exit; }
    $rec->delete((int)$_GET['delete']);
    header('Location: receipts.php');
    exit;
}

$error = '';
$editItem = null;
if (isset($_GET['edit'])) {
    if (!isAdmin()) { header('Location: dashboard.php'); exit; }
    $editItem = $rec->readOne((int)$_GET['edit']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id_receipt'] ?? 0);
    if ($id > 0 && !isAdmin()) { header('Location: dashboard.php'); exit; }
    $doc_number = trim($_POST['doc_number'] ?? '');
    $receipt_date = trim($_POST['receipt_date'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 0);
    $purchase_price = (float)($_POST['purchase_price'] ?? 0);
    $id_product = (int)($_POST['id_product'] ?? 0);
    $id_supplier = (int)($_POST['id_supplier'] ?? 0);
    $id_warehouse = (int)($_POST['id_warehouse'] ?? 0);
    if ($doc_number === '' || $receipt_date === '' || $quantity <= 0
        || $id_product <= 0 || $id_supplier <= 0 || $id_warehouse <= 0) {
        $error = 'Заполните номер документа, дату, количество и выберите товар, поставщика и склад';
        if ($id > 0) { $editItem = $rec->readOne($id); }
    } else {
        if ($id > 0) {
            $rec->update($id, $doc_number, $receipt_date, $quantity, $purchase_price,
                         $id_product, $id_supplier, $id_warehouse, $editItem['id_user']);
        } else {
            $rec->create($doc_number, $receipt_date, $quantity, $purchase_price,
                         $id_product, $id_supplier, $id_warehouse, $_SESSION['user_id']);
        }
        header('Location: receipts.php');
        exit;
    }
}

$list = $rec->readAll();
$products = $prod->readAll();
$suppliers = $sup->readAll();
$warehouses = $wh->readAll();
require_once 'layout/start.php';
?>
<h2>Приход товара</h2>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<table>
    <tr>
        <th>Номер накладной</th><th>Дата</th><th>Товар</th><th>Поставщик</th>
        <th>Склад</th><th>Кол-во</th><th>Цена, руб.</th><th>Сотрудник</th>
        <?php if (isAdmin()): ?><th>Действия</th><?php endif; ?>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($list)): ?>
    <tr>
        <td><?= htmlspecialchars($row['doc_number']) ?></td>
        <td><?= htmlspecialchars($row['receipt_date']) ?></td>
        <td><?= htmlspecialchars($row['product_name']) ?></td>
        <td><?= htmlspecialchars($row['supplier_name']) ?></td>
        <td><?= htmlspecialchars($row['warehouse_name']) ?></td>
        <td><?= $row['quantity'] ?></td>
        <td><?= number_format((float)$row['purchase_price'], 2, '.', ' ') ?></td>
        <td><?= htmlspecialchars($row['user_name']) ?></td>
        <?php if (isAdmin()): ?>
        <td>
            <a class="btn" href="receipts.php?edit=<?= $row['id_receipt'] ?>">Изменить</a>
            <a class="btn btn-danger" href="receipts.php?delete=<?= $row['id_receipt'] ?>"
               onclick="return confirm('Удалить запись?')">Удалить</a>
        </td>
        <?php endif; ?>
    </tr>
    <?php endwhile; ?>
</table>

<h3><?= $editItem ? 'Редактирование прихода' : 'Оформить приход' ?></h3>
<form method="post" class="form">
    <input type="hidden" name="id_receipt" value="<?= $editItem['id_receipt'] ?? 0 ?>">
    <p>Номер документа <input type="text" name="doc_number" required
        value="<?= htmlspecialchars($editItem['doc_number'] ?? '') ?>"></p>
    <p>Дата прихода <input type="date" name="receipt_date" required
        value="<?= htmlspecialchars($editItem['receipt_date'] ?? '') ?>"></p>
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
    <p>Поставщик
        <select name="id_supplier" required>
            <option value="">— выберите поставщика —</option>
            <?php while ($s = mysqli_fetch_assoc($suppliers)): ?>
            <option value="<?= $s['id_supplier'] ?>"
                <?= ($editItem && (int)$editItem['id_supplier'] === (int)$s['id_supplier']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($s['name']) ?>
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
    <p>Закупочная цена, руб. <input type="number" step="0.01" min="0" name="purchase_price" required
        value="<?= $editItem['purchase_price'] ?? '' ?>"></p>
    <button class="btn" type="submit">Сохранить</button>
    <?php if ($editItem): ?><a class="btn" href="receipts.php">Отмена</a><?php endif; ?>
</form>
<?php
require_once 'layout/end.php';
?>