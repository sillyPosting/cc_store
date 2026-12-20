<?php
$title = 'Каталог';
$items = json_decode(file_get_contents(__DIR__ . '/data/products.json'), true) ?? [];
require __DIR__ . '/includes/header.php';
?>
<main class="page">
  <h1>Каталог</h1>
  <?php foreach ($items as $item): ?>
    <article class="item">
      <h2><a href="product.php?id=<?= (int)$item['id'] ?>"><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></a></h2>
      <p><?= htmlspecialchars($item['price'], ENT_QUOTES, 'UTF-8') ?> ₽</p>
    </article>
  <?php endforeach; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
