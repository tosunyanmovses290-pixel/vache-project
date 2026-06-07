<?php
require_once __DIR__ . '/includes/functions.php';

if (isset($_GET['remove'])) {
    remove_from_cart((int) $_GET['remove']);
    flash('success', 'Ապրանքը հեռացվել է զամբյուղից։');
    redirect_to('cart.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['qty'] ?? [] as $id => $qty) {
        update_cart_quantity((int) $id, (int) $qty);
    }
    flash('success', 'Զամբյուղը թարմացվեց։');
    redirect_to('cart.php');
}

if (isset($_GET['add'])) {
    add_to_cart((int) $_GET['add']);
    flash('success', 'Ապրանքը հաջողությամբ ավելացվեց զամբյուղի մեջ։');
    redirect_to('cart.php'); // Սա կմաքրի URL-ը, որպեսզի էջը թարմացնելիս կրկին չավելանա
}

$pageTitle = 'Զամբյուղ';
require_once __DIR__ . '/includes/header.php';
$items = cart();
?>
<div class="section-title"><div><h2>Զամբյուղ</h2><p>Զամբյուղ՝ քանակների արագ թարմացմամբ։</p></div></div>
<div class="grid cards-2">
  <div class="card">
    <?php if (!$items): ?>
      <div class="empty">Ձեր զամբյուղը դատարկ է։</div>
    <?php else: ?>
      <form method="post">
        <?php foreach ($items as $item): ?>
          <div class="cart-item">
            <img class="thumb" src="<?= e($item['image_url']) ?>" alt="<?= e($item['name']) ?>">
            <div><strong><?= e($item['name']) ?></strong><div class="muted"><?= e($item['brand']) ?></div><div class="note"><?= e(format_money((float)$item['price'])) ?></div></div>
            <div>
              <input type="number" min="0" name="qty[<?= (int)$item['id'] ?>]" value="<?= (int)$item['quantity'] ?>" style="width:90px;margin-bottom:8px;">
              <a class="btn small danger" href="<?= e(app_url('cart.php?remove=' . (int)$item['id'])) ?>">Հեռացնել</a>
            </div>
          </div>
        <?php endforeach; ?>
        <button class="btn" type="submit">Թարմացնել զամբյուղը</button>
      </form>
    <?php endif; ?>
  </div>
  <div class="card">
    <h3>Ամփոփում</h3>
    <p class="muted">Պատվերի ձևակերպման էջը բազայում ստեղծում է նոր հաճախորդ և վաճառքի պատվեր։</p>
    <div class="metric"><div class="value"><?= e(format_money(cart_subtotal())) ?></div><div class="hint"><?= cart_count() ?> միավոր</div></div>
    <div style="margin-top:16px;"><a class="btn <?= $items ? '' : 'secondary' ?>" href="<?= e(app_url('checkout.php')) ?>">Անցնել պատվերի ձևակերպման</a></div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
