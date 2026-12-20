<?php
$items = json_decode(file_get_contents(__DIR__ . '/data/products.json'), true) ?? [];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$product = null;
foreach ($items as $item) {
    if ($item['id'] === $id) {
        $product = $item;
        break;
    }
}
$title = $product['name'] ?? 'Товар не найден';
require __DIR__ . '/includes/header.php';
?>
<main class="page">
  <?php if ($product): ?>
    <h1><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Категория: <?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8') ?></p>
    <p>Цена: <?= htmlspecialchars((string)$product['price'], ENT_QUOTES, 'UTF-8') ?> ₽</p>
  <?php else: ?>
    <h1>Товар не найден</h1>
    <p><a href="catalog.php">Вернуться в каталог</a></p>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
