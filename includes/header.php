<?php $title = $title ?? 'EQCQ'; ?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?> – EQCQ</title>
  <link rel="stylesheet" href="css/base_style.css">
</head>
<body>
<header class="page">
  <nav><a href="main.php">Главная</a> | <a href="catalog.php">Каталог</a> | <a href="auth.php">Войти</a></nav>
</header>
