<?php
require_once 'layout/start.php';
require_once 'config/db.php';
requireAuth();

$db = new Database();
$conn = $db->getConnection();
$counts = [];
foreach (['products' => 'Товаров в справочнике',
          'receipts' => 'Приходных операций',
          'issues'   => 'Расходных операций'] as $table => $label) {
    $row = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM $table"));
    $counts[$label] = $row[0];
}
?>
<h2>Панель управления</h2>
<p>Здравствуйте, <?= htmlspecialchars(currentUser()) ?>!
   Ваша роль: <b><?= isAdmin() ? 'администратор' : 'кладовщик' ?></b>.</p>

<table>
    <tr><th>Показатель</th><th>Значение</th></tr>
    <?php foreach ($counts as $label => $value): ?>
        <tr><td><?= $label ?></td><td><?= $value ?></td></tr>
    <?php endforeach; ?>
</table>

<?php if (isAdmin()): ?>
    <p>Вам доступны: управление справочниками и пользователями, оформление и
       редактирование прихода и расхода, просмотр остатков и формирование отчётов.</p>
<?php else: ?>
    <p>Вам доступны: оформление прихода и расхода товара, просмотр остатков
       и отчётов. Изменение справочников выполняет администратор.</p>
<?php endif; ?>
<?php
require_once 'layout/end.php';
?>