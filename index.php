<?php
$pageTitle = 'Գլխավոր';
require_once __DIR__ . '/includes/header.php';
$featured = latest_products(8);
$top = top_products(4);
$stock = stock_health();
?>
<section class="hero">
  <div class="hero-card">
    <div class="hero-grid">
      <div class="hero-copy">
        <h1>Պրեմիում ժամացույցների խանութ՝ վաճառքների, գնումների, ծախսերի և վիզուալ վերլուծության պատրաստ բազայով։</h1>
        <p>
          Այս տարբերակը արդեն ներառում է ապրանքներ, մատակարարներ, գնումներ, հաճախորդներ,
          վաճառքներ, գործառնական ծախսեր, պահեստի չափումներ, շահութաբերության ամփոփում և
          աշխատող ադմին էջեր՝ ներմուծումից անմիջապես հետո։
        </p>
        <div class="pill-row">
          <div class="pill"><?= product_count() ?> ապրանք</div>
          <div class="pill"><?= number_format((float) revenue_total(), 2) ?> ընդհանուր եկամուտ</div>
          <div class="pill"><?= number_format((float) expense_total(), 2) ?> գործառնական ծախս</div>
        </div>
        <div class="pill-row">
          <a class="btn" href="<?= e(app_url('catalog.php')) ?>">Բացել կատալոգը</a>
          <a class="btn secondary" href="<?= e(app_url('dashboard.php')) ?>">Բացել կառավարման վահանակը</a>
        </div>
      </div>
      <div class="hero-side">
        <img src="<?= e(app_url('uploads/products/hero-banner.png')) ?>" alt="Ժամացույցի գլխավոր պատկեր">
      </div>
    </div>
  </div>
</section>

<div class="grid cards-4">
  <div class="card metric">
    <h3>Ընդհանուր եկամուտ</h3>
    <div class="value"><?= e(format_money(revenue_total())) ?></div>
    <div class="hint">Հիմնված է պատվերների վրա։</div>
  </div>
  <div class="card metric">
    <h3>Ընդհանուր գնումներ</h3>
    <div class="value"><?= e(format_money(purchase_total())) ?></div>
    <div class="hint">Մատակարարներից գնման ծավալ։</div>
  </div>
  <div class="card metric">
    <h3>Գործառնական ծախսեր</h3>
    <div class="value"><?= e(format_money(expense_total())) ?></div>
    <div class="hint">Վարձ, գովազդ, աշխատավարձ, լոգիստիկա։</div>
  </div>
  <div class="card metric">
    <h3>Պահեստի արժեք</h3>
    <div class="value"><?= e(format_money((float)$stock['inventory_value'])) ?></div>
    <div class="hint">Ընթացիկ մնացորդ × ինքնարժեք։</div>
  </div>
</div>

<div class="section-title">
  <div>
    <h2>Առանձնացված կատալոգ</h2>
    <p>Ապրանքների քարտերը օգտագործում են իրական ժամացույցների լուսանկարներ։</p>
  </div>
  <a class="btn secondary" href="<?= e(app_url('catalog.php')) ?>">Տեսնել բոլորը</a>
</div>

<div class="products">
  <?php foreach ($featured as $product): ?>
    <article class="product-card">
      <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>">
      <div class="product-body">
        <span class="badge"><?= e($product['brand_name']) ?></span>
        <h3><?= e($product['name']) ?></h3>
        <div class="muted"><?= e($product['category_name']) ?> · <?= e($product['case_diameter_mm'] ?? 'N/A') ?> mm</div>
        <div class="price"><?= e(format_money((float)$product['price'])) ?></div>
        <div class="inline-actions">
          <a class="btn small" href="<?= e(app_url('catalog.php?add=' . (int)$product['id'])) ?>">Ավելացնել զամբյուղ</a>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</div>

<div class="section-title">
  <div>
    <h2>Լավագույն վաճառքներ</h2>
    <p>Դեշբորդը և վերլուծությունը հաշվում են տվյալները նույն կենդանի բազայից։</p>
  </div>
</div>

<div class="grid cards-4">
  <?php foreach ($top as $item): ?>
    <div class="card">
      <img style="height:180px;object-fit:cover;border-radius:20px;margin-bottom:14px;" src="<?= e($item['image_url']) ?>" alt="<?= e($item['name']) ?>">
      <strong><?= e($item['name']) ?></strong>
      <div class="muted"><?= e($item['brand_name']) ?></div>
      <div class="note" style="margin-top:8px;">Վաճառված քանակ՝ <?= (int)$item['qty'] ?></div>
      <div class="note">Եկամուտ՝ <?= e(format_money((float)$item['revenue'])) ?></div>
      <div class="note">Համախառն շահույթ՝ <?= e(format_money((float)$item['gross_profit'])) ?></div>
    </div>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
