<?php
require_once 'includes/check_access.php';
require_once 'config/db.php';
require_once 'classes/User.php';
requireAuth();
if (!isAdmin()) {
    header('Location: dashboard.php');
    exit;
}

$db = new Database();
$usr = new User($db->getConnection());

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id === (int)$_SESSION['user_id']) {
        header('Location: users.php?err=2');
        exit;
    }
    if (!$usr->delete($id)) {
        header('Location: users.php?err=1');
        exit;
    }
    header('Location: users.php');
    exit;
}

$error = '';
$editItem = null;
if (isset($_GET['edit'])) {
    $editItem = $usr->readOne((int)$_GET['edit']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $role = ($_POST['role'] ?? '') === 'admin' ? 'admin' : 'storekeeper';
    $password = $_POST['password'] ?? '';
    $id = (int)($_POST['id_user'] ?? 0);
    if ($login === '' || $full_name === '' || ($id === 0 && $password === '')) {
        $error = 'Заполните логин, ФИО и пароль (пароль обязателен при создании)';
        if ($id > 0) { $editItem = $usr->readOne($id); }
    } else {
        if ($id > 0) { $usr->update($id, $login, $full_name, $role, $password); }
        else { $usr->create($login, $password, $full_name, $role); }
        header('Location: users.php');
        exit;
    }
}

$list = $usr->readAll();
require_once 'layout/start.php';
?>
<h2>Пользователи</h2>
<?php if (isset($_GET['err']) && $_GET['err'] == 1): ?>
    <p class="error">Не удалось удалить пользователя: на него ссылаются складские операции.</p>
<?php endif; ?>
<?php if (isset($_GET['err']) && $_GET['err'] == 2): ?>
    <p class="error">Нельзя удалить собственную учётную запись.</p>
<?php endif; ?>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<table>
    <tr><th>Логин</th><th>ФИО</th><th>Роль</th><th>Действия</th></tr>
    <?php while ($row = mysqli_fetch_assoc($list)): ?>
    <tr>
        <td><?= htmlspecialchars($row['login']) ?></td>
        <td><?= htmlspecialchars($row['full_name']) ?></td>
        <td><?= $row['role'] === 'admin' ? 'администратор' : 'кладовщик' ?></td>
        <td>
            <a class="btn" href="users.php?edit=<?= $row['id_user'] ?>">Изменить</a>
            <?php if ((int)$row['id_user'] !== (int)$_SESSION['user_id']): ?>
            <a class="btn btn-danger" href="users.php?delete=<?= $row['id_user'] ?>"
               onclick="return confirm('Удалить учётную запись?')">Удалить</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<h3><?= $editItem ? 'Редактирование пользователя' : 'Добавить пользователя' ?></h3>
<form method="post" class="form">
    <input type="hidden" name="id_user" value="<?= $editItem['id_user'] ?? 0 ?>">
    <p>Логин <input type="text" name="login" required
        value="<?= htmlspecialchars($editItem['login'] ?? '') ?>"></p>
    <p>Пароль <input type="text" name="password"
        placeholder="<?= $editItem ? 'не менять, если пусто' : 'обязательно' ?>"></p>
    <p>ФИО <input type="text" name="full_name" required
        value="<?= htmlspecialchars($editItem['full_name'] ?? '') ?>"></p>
    <p>Роль
        <select name="role">
            <option value="storekeeper" <?= ($editItem && $editItem['role'] === 'storekeeper') ? 'selected' : '' ?>>кладовщик</option>
            <option value="admin" <?= ($editItem && $editItem['role'] === 'admin') ? 'selected' : '' ?>>администратор</option>
        </select>
    </p>
    <button class="btn" type="submit">Сохранить</button>
    <?php if ($editItem): ?><a class="btn" href="users.php">Отмена</a><?php endif; ?>
</form>
<?php
require_once 'layout/end.php';
?>