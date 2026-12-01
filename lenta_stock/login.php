<?php
require_once 'includes/check_access.php';
require_once 'config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($login === '' || $password === '') {
        $error = 'Заполните логин и пароль';
    } else {
        $db = new Database();

        $stmt = $db->getConnection()->prepare(
            'SELECT id_user, login, password, full_name, role FROM users WHERE login = ?'
        );
        $stmt->bind_param('s', $login);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && $user['password'] === $password) {
            $_SESSION['user_auth'] = 1;
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['username'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Неверный логин или пароль';
        }
    }
}
require_once 'layout/start.php';
?>
<div class="login-form">
    <h2>Вход в систему</h2>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post">
        <input type="text" name="login" placeholder="Логин" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <button class="btn" type="submit">Войти</button>
    </form>
</div>
<?php
require_once 'layout/end.php';
?>