<?php
require_once 'includes/check_access.php';
require_once 'config/db.php';
require_once 'classes/Stock.php';
requireAuth();

$db = new Database();
$stock = new Stock($db->getConnection());

$date_from = $_POST['date_from'] ?? date('Y-m-01');
$date_to = $_POST['date_to'] ?? date('Y-m-d');
$movement = $stock->readMovement($date_from, $date_to);
$deficit = $stock->readDeficit();
require_once 'layout/start.php';
?>
<h2>Отчёты</h2>
<form method="post" class="form">
    <p>Период с <input type="date" name="date_from" value="<?= htmlspecialchars($date_from) ?>">
       по <input type="date" name="date_to" value="<?= htmlspecialchars($date_to) ?>">
       <button class="btn" type="submit">Показать</button></p>
</form>

<h3>Движение товаров за период</h3>
<table>
    <tr><th>Товар</th><th>Приход за период</th><th>Расход за период</th></tr>
    <?php $empty = true; while ($row = mysqli_fetch_assoc($movement)): $empty = false; ?>
    <tr>
        <td><?= htmlspecialchars($row['product']) ?></td>
        <td><?= $row['arrived'] ?></td>
        <td><?= $row['issued'] ?></td>
    </tr>
    <?php endwhile; if ($empty): ?>
    <tr><td colspan="3">За выбранный период движений не было</td></tr>
    <?php endif; ?>
</table>

<h3>Позиции ниже минимального запаса</h3>
<table>
    <tr><th>Товар</th><th>Остаток</th><th>Мин. запас</th></tr>
    <?php $empty = true; while ($row = mysqli_fetch_assoc($deficit)): $empty = false; ?>
    <tr class="deficit">
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= $row['stock'] ?></td>
        <td><?= $row['min_stock'] ?></td>
    </tr>
    <?php endwhile; if ($empty): ?>
    <tr><td colspan="3">Дефицитных позиций нет</td></tr>
    <?php endif; ?>
</table>
<?php
require_once 'layout/end.php';
?>