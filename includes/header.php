<?php
session_start();
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/styles.css">
    <title>Интернет-магазин</title>
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="/index.php">Магазин</a></h1>
            <nav>
                <ul>
                    <li><a href="/index.php">Главная</a></li>
                    <?php if ($user): ?>
                        <li><a href="/pages/profile.php">Профиль</a></li>
                        <li><a href="/logout.php">Выход</a></li>
                    <?php else: ?>
                        <li><a href="/pages/login.php">Войти</a></li>
                        <li><a href="/pages/register.php">Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main>
