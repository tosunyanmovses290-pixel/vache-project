<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$pageTitle = 'Վահանակ';
require_once __DIR__ . '/includes/header.php';

$stock = stock_health();
$monthly = monthly_overview_data();
$top = top_products(6);
$customers = top_customers(5);
$lowStock = low_stock_products(6);
$payment = payment_mix();
$stockAlerts = stock_forecast_alerts(6);
?>
<div class="layout-admin">
  <?php require __DIR__ . '/includes/admin_sidebar.php'; ?>
  <section class="grid">
    <div class="section-title">
      <div>
        <h2>Վահանակ</h2>
        <p>Բիզնեսի ամբողջական ամփոփ պատկեր՝ եկամուտ, գնումներ, ծախսեր, մարժա և պահեստի վիճակ։</p>
      </div>
    </div>

    <div class="kpi-grid">
      <div class="card metric"><h3>Ընդհանուր եկամուտ</h3><div class="value"><?= e(format_money(revenue_total())) ?></div><div class="hint"><?= order_count() ?> պատվեր բազայում</div></div>
      <div class="card metric"><h3>Գնումներ</h3><div class="value"><?= e(format_money(purchase_total())) ?></div><div class="hint"><?= supplier_count() ?> մատակարար</div></div>
      <div class="card metric"><h3>Գործառնական ծախսեր</h3><div class="value"><?= e(format_money(expense_total())) ?></div><div class="hint">Գովազդ, վարձ, աշխատավարձ, փաթեթավորում</div></div>
      <div class="card metric"><h3>Համախառն / զուտ շահույթ</h3><div class="value"><?= e(format_money(gross_profit_total())) ?></div><div class="hint">Զուտ՝ <?= e(format_money(net_profit_total())) ?></div></div>
    </div>

    <div class="grid cards-2">
      <div class="card">
        <h3>Ամսական բիզնես ամփոփում</h3>
        <div class="chart-shell"><canvas id="monthlyOverviewChart"></canvas></div>
      </div>
      <div class="card">
        <h3>Պահեստի առողջություն</h3>
        <div class="mini-grid">
          <div class="card metric"><h3>Պահեստի արժեք</h3><div class="value"><?= e(format_money((float)$stock['inventory_value'])) ?></div></div>
          <div class="card metric"><h3>Մնացորդ միավոր</h3><div class="value"><?= (int)$stock['inventory_units'] ?></div></div>
          <div class="card metric"><h3>Ցածր մնացորդ / վերջացած</h3><div class="value"><?= (int)$stock['low_stock'] ?> / <?= (int)$stock['out_of_stock'] ?></div></div>
        </div>
        <div class="stats-list" style="margin-top:18px;">
          <?php if (!$stockAlerts): ?>
            <div class="note">Ահազանգեր չկան։</div>
          <?php else: ?>
            <?php foreach ($stockAlerts as $row): ?>
              <div class="stat-row">
                <div>
                  <strong><?= e($row['name']) ?></strong>
                  <div class="note"><?= e($row['brand_name']) ?> · <?= e($row['risk_level']) ?></div>
                </div>
                <div class="note"><?= (int)$row['stock_quantity'] ?> հատ · <?= number_format((float)$row['months_cover'], 1) ?> ամիս</div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="grid cards-2">
      <div class="card">
        <h3>Լավագույն ապրանքներ</h3>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Ապրանք</th><th>Վաճառված</th><th>Եկամուտ</th><th>Համախառն շահույթ</th></tr></thead>
            <tbody>
              <?php foreach ($top as $row): ?>
                <tr>
                  <td><?= e($row['name']) ?><div class="note"><?= e($row['brand_name']) ?></div></td>
                  <td><?= (int)$row['qty'] ?></td>
                  <td><?= e(format_money((float)$row['revenue'])) ?></td>
                  <td><?= e(format_money((float)$row['gross_profit'])) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <h3>Հաճախորդներ և վճարման ազդակներ</h3>
        <div class="chart-shell small"><canvas id="paymentMixChart"></canvas></div>
        <div class="stats-list" style="margin-top:12px;">
          <?php foreach ($customers as $row): ?>
            <div class="stat-row">
              <div><strong><?= e($row['full_name']) ?></strong><div class="note"><?= (int)$row['orders_count'] ?> պատվեր</div></div>
              <div><?= e(format_money((float)$row['spent_total'])) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
window.dashboardMonthly = <?= json_encode($monthly, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
window.dashboardPayment = <?= json_encode($payment, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
