<?php
$title = 'Авторизация';
require __DIR__ . '/includes/header.php';
?>
<main class="page">
  <h1>Вход в аккаунт</h1>
  <form>
    <p><label>Электронная почта<br><input type="email" name="email"></label></p>
    <p><label>Пароль<br><input type="password" name="password"></label></p>
    <button type="button">Войти</button>
  </form>
  <p>Это демонстрационная форма. Авторизация пока не работает.</p>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
