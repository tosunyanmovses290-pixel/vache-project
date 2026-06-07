<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$pageTitle = 'Վերլուծություն';
require_once __DIR__ . '/includes/header.php';

$mix = category_mix();
$brands = brand_performance(8);
$monthly = monthly_overview_data();
$payments = payment_mix();
$suppliers = supplier_spend();
$top = top_products(10);
$marginRate = revenue_total() > 0 ? (gross_profit_total() / revenue_total()) * 100 : 0;
$repeatCustomers = repeat_customer_count();
$roi = roi_percent();
$grossRoi = gross_roi_percent();
$forecast = revenue_forecast(3);
$seasonality = seasonality_data();
$abc = abc_analysis();
$abcMix = abc_mix_summary();
$topCustomers = top_customers_extended(8);
$clv = customer_lifetime_value();
$orderPerCustomer = average_orders_per_customer();
$growth = monthly_growth_percent();
$abcxyz = abc_xyz_matrix();
$abcxyzSummary = abc_xyz_summary();
$rfm = rfm_segments();
$rfmSummary = rfm_segment_summary();
$stockAlerts = stock_forecast_alerts();
$stockAlertSummary = stock_alert_summary();
?>
<div class="layout-admin">
  <?php require __DIR__ . '/includes/admin_sidebar.php'; ?>
  <section class="grid">
    <div class="section-title">
      <div>
        <h2>Խորացված վերլուծություն</h2>
        <p>ROI, ABC/XYZ, սեզոնայնություն, RFM սեգմենտացիա, հաճախորդների արժեք և պահեստի կանխատեսումներ։</p>
      </div>
    </div>

    <div class="kpi-grid">
      <div class="card metric"><h3>Բիզնես ROI</h3><div class="value"><?= number_format($roi, 1) ?>%</div><div class="hint">Մաքուր շահույթ / (գնումներ + ծախսեր)</div></div>
      <div class="card metric"><h3>Համախառն ROI</h3><div class="value"><?= number_format($grossRoi, 1) ?>%</div><div class="hint">Համախառն շահույթ / գնումներ</div></div>
      <div class="card metric"><h3>Հաճախորդի կենսական արժեք (LTV)</h3><div class="value"><?= e(format_money($clv)) ?></div><div class="hint"><?= number_format($orderPerCustomer, 2) ?> պատվեր մեկ հաճախորդից</div></div>
      <div class="card metric"><h3>Ամսական աճ</h3><div class="value"><?= number_format($growth, 1) ?>%</div><div class="hint">Վերջին ամիսը նախորդի համեմատ</div></div>
    </div>

    <div class="grid cards-2">
      <div class="card">
        <h3>Եկամուտ, գնումներ, ծախսեր և զուտ շահույթ</h3>
        <div class="chart-shell"><canvas id="analyticsOverviewChart"></canvas></div>
      </div>
      <div class="card">
        <h3>Եկամտի կանխատեսում</h3>
        <div class="chart-shell"><canvas id="forecastChart"></canvas></div>
        <div class="legend-inline"><span><i style="background:#6d44ff"></i>Փաստացի եկամուտ</span><span><i style="background:#ff4db8"></i>Հաջորդ 3 ամսվա կանխատեսում</span></div>
      </div>
    </div>

    <div class="grid cards-2">
      <div class="card">
        <h3>Սեզոնայնություն</h3>
        <div class="chart-shell"><canvas id="seasonalityChart"></canvas></div>
      </div>
      <div class="card">
        <h3>Եկամուտը ըստ կատեգորիայի</h3>
        <div class="chart-shell small"><canvas id="categoryRevenueChart"></canvas></div>
        <div class="chart-shell small" style="margin-top:20px;"><canvas id="abcMixChart"></canvas></div>
      </div>
    </div>

    <div class="grid cards-2">
      <div class="card">
        <h3>Բրենդների արդյունավետություն</h3>
        <div class="chart-shell"><canvas id="brandRevenueChart"></canvas></div>
      </div>
      <div class="card">
        <h3>Մատակարարներ և վճարման տեսակներ</h3>
        <div class="chart-shell small"><canvas id="supplierSpendChart"></canvas></div>
        <div class="chart-shell small" style="margin-top:20px;"><canvas id="analyticsPaymentChart"></canvas></div>
      </div>
    </div>

    <div class="grid cards-2">
      <div class="card">
        <h3>ABC/XYZ մատրիցա</h3>
        <div class="chart-shell"><canvas id="abcxyzSummaryChart"></canvas></div>
      </div>
      <div class="card">
        <h3>RFM սեգմենտներ</h3>
        <div class="chart-shell"><canvas id="rfmSummaryChart"></canvas></div>
      </div>
    </div>

    <div class="grid cards-2">
      <div class="card">
        <h3>Պահեստի ռիսկերի պատկերը</h3>
        <div class="chart-shell"><canvas id="stockAlertChart"></canvas></div>
      </div>
      <div class="card">
        <h3>Վաճառվող ապրանքների ABC վերլուծություն</h3>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Դաս</th><th>Ապրանք</th><th>Եկամտի բաժին</th><th>Կուտակային</th><th>Եկամուտ</th></tr></thead>
            <tbody>
            <?php foreach ($abc as $row): ?>
              <tr>
                <td><span class="badge"><?= e($row['abc_class']) ?></span></td>
                <td><?= e($row['name']) ?><div class="note"><?= e($row['brand_name']) ?></div></td>
                <td><?= number_format((float)$row['share_percent'], 1) ?>%</td>
                <td><?= number_format((float)$row['cumulative_percent'], 1) ?>%</td>
                <td><?= e(format_money((float)$row['revenue'])) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="grid cards-2">
      <div class="card">
        <h3>Լավագույն հաճախորդներ</h3>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Հաճախորդ</th><th>Պատվերներ</th><th>Ընդհանուր ծախս</th><th>Միջին պատվեր</th><th>Վերջին պատվեր</th></tr></thead>
            <tbody>
            <?php foreach ($topCustomers as $row): ?>
              <tr>
                <td><?= e($row['full_name']) ?><div class="note"><?= e($row['email']) ?></div></td>
                <td><?= (int)$row['orders_count'] ?></td>
                <td><?= e(format_money((float)$row['spent_total'])) ?></td>
                <td><?= e(format_money((float)$row['avg_order_value'])) ?></td>
                <td><?= e(am_date((string)$row['last_order_date'])) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <h3>RFM հաճախորդների սեգմենտացիա</h3>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Հաճախորդ</th><th>RFM</th><th>Սեգմենտ</th><th>Օրեր վերջին գնումից</th><th>Եկամուտ</th></tr></thead>
            <tbody>
              <?php foreach (array_slice($rfm, 0, 10) as $row): ?>
                <tr>
                  <td><?= e($row['full_name']) ?><div class="note"><?= e($row['email']) ?></div></td>
                  <td><span class="badge"><?= e($row['rfm_score']) ?></span></td>
                  <td><?= e($row['segment']) ?></td>
                  <td><?= (int)$row['recency_days'] ?></td>
                  <td><?= e(format_money((float)$row['monetary'])) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="grid cards-2">
      <div class="card">
        <h3>ABC/XYZ ապրանքների աղյուսակ</h3>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Ապրանք</th><th>Բջիջ</th><th>ABC</th><th>XYZ</th><th>CV %</th><th>Եկամուտ</th></tr></thead>
            <tbody>
            <?php foreach (array_slice($abcxyz, 0, 12) as $row): ?>
              <tr>
                <td><?= e($row['name']) ?><div class="note"><?= e($row['brand_name']) ?></div></td>
                <td><span class="badge"><?= e($row['matrix_cell']) ?></span></td>
                <td><?= e($row['abc_class']) ?></td>
                <td><?= e($row['xyz_class']) ?></td>
                <td><?= number_format((float)$row['cv_percent'], 1) ?>%</td>
                <td><?= e(format_money((float)$row['revenue'])) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <h3>Պահեստի կանխատեսում և ահազանգեր</h3>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Ապրանք</th><th>Ռիսկ</th><th>Պահեստ</th><th>Ամսական միջին</th><th>Ծածկույթ</th><th>Խորհուրդ տրվող գնում</th></tr></thead>
            <tbody>
            <?php foreach ($stockAlerts as $row): ?>
              <tr>
                <td><?= e($row['name']) ?><div class="note"><?= e($row['brand_name']) ?></div></td>
                <td><?= e($row['risk_level']) ?></td>
                <td><?= (int)$row['stock_quantity'] ?></td>
                <td><?= number_format((float)$row['avg_monthly_qty'], 2) ?></td>
                <td><?= number_format((float)$row['months_cover'], 2) ?> ամիս</td>
                <td><?= (int)$row['recommended_buy_qty'] ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="card">
      <h3>Ապրանքների արդյունավետության աղյուսակ</h3>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Ապրանք</th><th>Բրենդ</th><th>Վաճառված քանակ</th><th>Եկամուտ</th><th>Համախառն շահույթ</th></tr></thead>
          <tbody>
            <?php foreach ($top as $row): ?>
              <tr>
                <td><?= e($row['name']) ?></td>
                <td><?= e($row['brand_name']) ?></td>
                <td><?= (int)$row['qty'] ?></td>
                <td><?= e(format_money((float)$row['revenue'])) ?></td>
                <td><?= e(format_money((float)$row['gross_profit'])) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>

<script>
window.analyticsMonthly = <?= json_encode($monthly, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
window.analyticsCategoryMix = <?= json_encode($mix, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
window.analyticsBrands = <?= json_encode($brands, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
window.analyticsPayments = <?= json_encode($payments, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
window.analyticsSuppliers = <?= json_encode($suppliers, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
window.analyticsForecast = <?= json_encode($forecast, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
window.analyticsSeasonality = <?= json_encode($seasonality, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
window.analyticsAbcMix = <?= json_encode($abcMix, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
window.analyticsAbcxyzSummary = <?= json_encode($abcxyzSummary, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
window.analyticsRfmSummary = <?= json_encode($rfmSummary, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
window.analyticsStockAlerts = <?= json_encode($stockAlertSummary, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
