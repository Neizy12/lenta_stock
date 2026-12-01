<ul>
    <li><a href="dashboard.php">Панель управления</a></li>
    <li><a href="products.php">Товары</a></li>
    <li><a href="categories.php">Категории</a></li>
    <li><a href="suppliers.php">Поставщики</a></li>
    <li><a href="warehouses.php">Склады</a></li>
    <li><a href="receipts.php">Приход товара</a></li>
    <li><a href="issues.php">Расход товара</a></li>
    <li><a href="stock.php">Остатки</a></li>
    <li><a href="reports.php">Отчёты</a></li>
    <?php if (isAdmin()): ?>
        <li><a href="users.php">Пользователи</a></li>
    <?php endif; ?>
    <li><a href="logout.php">Выйти</a></li>
</ul>