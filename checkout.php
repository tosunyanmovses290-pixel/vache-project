<?php
require_once __DIR__ . '/includes/functions.php';
if (!cart()) { flash('info', 'Զամբյուղը դատարկ է։'); redirect_to('catalog.php'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? ''); $phone = trim($_POST['phone'] ?? ''); $email = trim($_POST['email'] ?? ''); $address = trim($_POST['address'] ?? '');
    if ($name === '') { flash('error', 'Անուն Ազգանունը պարտադիր է։'); redirect_to('checkout.php'); }
    $db = db(); $db->begin_transaction();
    try {
        execute_sql("INSERT INTO customers (full_name, phone, email, address) VALUES (?, ?, ?, ?)", 'ssss', [$name, $phone, $email, $address]);
        $customerId = (int) $db->insert_id; $invoice = 'WEB-' . date('YmdHis'); $total = cart_subtotal();
        execute_sql("INSERT INTO sales_orders (customer_id, invoice_no, payment_method, total_amount, order_date, status, notes) VALUES (?, ?, 'Card', ?, NOW(), 'Completed', 'Կայքի պատվեր')", 'isd', [$customerId, $invoice, $total]);
        $saleId = (int) $db->insert_id;
        foreach (cart() as $item) {
            $product = product_by_id((int)$item['id']); if (!$product) continue;
            $qty = (int)$item['quantity']; $price = (float)$item['price']; $cost = (float)$product['cost_price']; $line = $qty * $price;
            execute_sql("INSERT INTO sales_order_items (sale_id, product_id, quantity, unit_price, unit_cost, line_total) VALUES (?, ?, ?, ?, ?, ?)", 'iiiddd', [$saleId, (int)$item['id'], $qty, $price, $cost, $line]);
            execute_sql("UPDATE products SET stock_quantity = GREATEST(stock_quantity - ?, 0) WHERE id = ?", 'ii', [$qty, (int)$item['id']]);
        }
        $_SESSION['cart'] = []; $db->commit(); flash('success', 'Պատվերը ձևակերպվեց և գրանցվեց բազայում։'); redirect_to('sales.php');
    } catch (Throwable $e) { $db->rollback(); flash('error', 'Չհաջողվեց ձևակերպել պատվերը։'); redirect_to('checkout.php'); }
}
$pageTitle = 'Պատվերի ձևակերպում'; require_once __DIR__ . '/includes/header.php'; ?>
<div class="section-title"><div><h2>Պատվերի ձևակերպում</h2><p>Ստեղծում է հաճախորդ և վաճառքի պատվեր տվյալների բազայում։</p></div></div>
<div class="grid cards-2"><div class="card"><form method="post"><div class="field"><label>Անուն Ազգանուն</label><input type="text" name="full_name" required></div><div class="form-grid"><div class="field"><label>Հեռախոս</label><input type="text" name="phone"></div><div class="field"><label>Էլ. փոստ</label><input type="email" name="email"></div></div><div class="field"><label>Հասցե</label><textarea name="address"></textarea></div><button class="btn" type="submit">Ավարտել պատվերը</button></form></div><div class="card"><h3>Պատվերի ամփոփում</h3><?php foreach (cart() as $item): ?><div class="cart-item"><img class="thumb" src="<?= e($item['image_url']) ?>" alt="<?= e($item['name']) ?>"><div><strong><?= e($item['name']) ?></strong><div class="note">Քանակ՝ <?= (int)$item['quantity'] ?></div></div><div><?= e(format_money((float)$item['price'] * (int)$item['quantity'])) ?></div></div><?php endforeach; ?><div style="margin-top:16px;font-size:22px;font-weight:800;">Ընդամենը՝ <?= e(format_money(cart_subtotal())) ?></div></div></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>