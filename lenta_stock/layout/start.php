<?php
require_once 'includes/check_access.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Складской учёт ООО «ЛЕНТА»</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div id="wrapper">
    <div id="header"><h1>Складской учёт ООО «ЛЕНТА»</h1></div>
    <div id="sidebar">
        <?php
        if (!empty($_SESSION['user_auth'])) {
            require_once 'layout/menu_admin.php';
        } else {
            require_once 'layout/menu.php';
        }
        ?>
    </div>
    <div id="content">