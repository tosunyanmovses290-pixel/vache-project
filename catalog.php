<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/components/ProductCard.php';

$products = fetch_all("
    SELECT p.*, b.name AS brand_name, c.name AS category_name
    FROM products p
    JOIN brands b ON b.id = p.brand_id
    JOIN categories c ON c.id = p.category_id
    WHERE p.is_active = 1
    ORDER BY p.id DESC
");

$pageTitle = 'Կատալոգ';
require_once __DIR__ . '/includes/header.php';
?>

<div class="section-title">
  <div class="container">
    <h2>Ժամացույցների կատալոգ</h2>
    <p>Ընտրեք ձեր սիրելի ժամացույցը մեր հավաքածուից:</p>
  </div>
</div>

<div class="products grid grid-cols-1 md:grid-cols-3 gap-8 p-10">
    <?php foreach ($products as $product): ?>
        <?php renderProductCard($product); ?>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

