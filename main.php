<?php
require __DIR__ . '/includes/db.php';
$title = 'Главная';
$categories = db()->query(
    'SELECT categories.name, COUNT(products.id) AS product_count
     FROM categories
     LEFT JOIN products ON products.category_id = categories.id AND products.is_active = 1
     GROUP BY categories.id, categories.name
     ORDER BY categories.name'
)->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<main class="page">
  <h1>EQCQ</h1>
  <p>European Qualtiy Chinese Quantity</p>
  <p>Интернет-магазин комплектующих для компьютерной техники.</p>
  <p><a href="catalog.php">Перейти в каталог</a></p>
  <h2>Категории</h2>
  <ul>
    <?php foreach ($categories as $category): ?>
      <li><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?> – <?= (int)$category['product_count'] ?></li>
    <?php endforeach; ?>
  </ul>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
