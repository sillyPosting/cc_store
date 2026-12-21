<?php
require __DIR__ . '/includes/db.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$product = null;
if ($id !== false && $id !== null) {
    $statement = db()->prepare(
        'SELECT products.id, products.name, products.description, products.price,
                products.stock_quantity, products.image_path, categories.name AS category
         FROM products
         JOIN categories ON categories.id = products.category_id
         WHERE products.id = :id AND products.is_active = 1'
    );
    $statement->execute(['id' => $id]);
    $product = $statement->fetch() ?: null;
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
