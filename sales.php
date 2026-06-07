<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$pageTitle = 'Գործառնություններ';
require_once __DIR__ . '/includes/header.php';
?>
<div class="layout-admin">
  <?php require __DIR__ . '/includes/admin_sidebar.php'; ?>
  <section class="grid">
    <div class="section-title">
      <div>
        <h2>Վաճառքներ, գնումներ և ծախսեր</h2>
        <p>Գործառնությունների գրանցամատյանները արդեն լրացված են, որպեսզի վերլուծությունը աշխատի տեղադրումից անմիջապես հետո։</p>
      </div>
    </div>

    <div class="kpi-grid">
      <div class="card metric"><h3>Վաճառքներ</h3><div class="value"><?= e(format_money(revenue_total())) ?></div><div class="hint"><?= order_count() ?> ավարտված պատվեր</div></div>
      <div class="card metric"><h3>Գնումներ</h3><div class="value"><?= e(format_money(purchase_total())) ?></div><div class="hint"><?= count(purchases_list()) ?> գնման փաստաթուղթ</div></div>
      <div class="card metric"><h3>Ծախսեր</h3><div class="value"><?= e(format_money(expense_total())) ?></div><div class="hint"><?= count(expenses_list()) ?> ծախսի գրառում</div></div>
      <div class="card metric"><h3>Հաճախորդներ</h3><div class="value"><?= customer_count() ?></div><div class="hint">լրացված հաճախորդներ</div></div>
    </div>

    <div class="grid cards-2">
      <div class="card">
        <h3>Վաճառքի պատվերներ</h3>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Փաստաթուղթ</th><th>Հաճախորդ</th><th>Վճարում</th><th>Ընդամենը</th><th>Ամսաթիվ</th></tr></thead>
            <tbody>
              <?php foreach (sales_list() as $sale): ?>
                <tr>
                  <td><?= e($sale['invoice_no']) ?></td>
                  <td><?= e($sale['customer_name'] ?? 'Առանց գրանցման') ?></td>
                  <td><?= e($sale['payment_method']) ?></td>
                  <td><?= e(format_money((float)$sale['total_amount'])) ?></td>
                  <td><?= e(am_date((string)$sale['order_date'])) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <h3>Պահեստային գնումներ</h3>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Գնման համար</th><th>Մատակարար</th><th>Ընդամենը</th><th>Ամսաթիվ</th><th>Կարգավիճակ</th></tr></thead>
            <tbody>
              <?php foreach (purchases_list() as $purchase): ?>
                <tr>
                  <td><?= e($purchase['purchase_no']) ?></td>
                  <td><?= e($purchase['supplier_name'] ?? 'Մատակարար') ?></td>
                  <td><?= e(format_money((float)$purchase['total_amount'])) ?></td>
                  <td><?= e(am_date((string)$purchase['purchase_date'])) ?></td>
                  <td><?= e($purchase['status']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="card">
      <h3>Գործառնական ծախսեր</h3>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Ամսաթիվ</th><th>Կատեգորիա</th><th>Գումար</th><th>Նշումներ</th></tr></thead>
          <tbody>
            <?php foreach (expenses_list() as $expense): ?>
              <tr>
                <td><?= e(am_date((string)$expense['expense_date'])) ?></td>
                <td><?= e($expense['category']) ?></td>
                <td><?= e(format_money((float)$expense['amount'])) ?></td>
                <td><?= e($expense['notes']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
