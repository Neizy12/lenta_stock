<?php
require_once 'includes/check_access.php';
require_once 'config/db.php';
require_once 'classes/Stock.php';
requireAuth();

$db = new Database();
$stock = new Stock($db->getConnection());
$list = $stock->readStockAll();
require_once 'layout/start.php';
?>
<h2>Остатки товара</h2>
<p>Остаток рассчитывается автоматически как разница между суммарным приходом
   и суммарным расходом. Строки с остатком ниже минимального запаса выделены цветом.</p>
<table>
    <tr><th>Товар</th><th>Ед.</th><th>Пришло</th><th>Ушло</th><th>Остаток</th><th>Мин. запас</th></tr>
    <?php while ($row = mysqli_fetch_assoc($list)): ?>
    <tr class="<?= ($row['stock'] < $row['min_stock']) ? 'deficit' : '' ?>">
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['unit']) ?></td>
        <td><?= $row['arrived'] ?></td>
        <td><?= $row['issued'] ?></td>
        <td><?= $row['stock'] ?></td>
        <td><?= $row['min_stock'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>
<?php
require_once 'layout/end.php';
?>