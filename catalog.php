<?php
require __DIR__ . '/includes/db.php';
$title = 'Каталог';
$statement = db()->query(
    'SELECT products.id, products.name, products.price, categories.name AS category
     FROM products
     JOIN categories ON categories.id = products.category_id
     WHERE products.is_active = 1
     ORDER BY categories.name, products.name'
);
$items = $statement->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<main class="page">
  <h1>Каталог</h1>
  <?php foreach ($items as $item): ?>
    <article class="item">
      <h2><a href="product.php?id=<?= (int)$item['id'] ?>"><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></a></h2>
      <p><?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?></p>
      <p><?= htmlspecialchars($item['price'], ENT_QUOTES, 'UTF-8') ?> ₽</p>
    </article>
  <?php endforeach; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
