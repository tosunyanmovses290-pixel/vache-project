<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

if (isset($_GET['delete'])) {
    execute_sql("DELETE FROM sales_order_items WHERE product_id = ?", 'i', [(int)$_GET['delete']]);
    execute_sql("DELETE FROM products WHERE id = ?", 'i', [(int)$_GET['delete']]);
    flash('success', 'Ապրանքը ջնջվեց։');
    redirect_to('products.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $brandId = (int) ($_POST['brand_id'] ?? 0);
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $caseDiameter = trim($_POST['case_diameter_mm'] ?? '');
    $movementType = trim($_POST['movement_type'] ?? '');
    $caseMaterial = trim($_POST['case_material'] ?? '');
    $crystalType = trim($_POST['crystal_type'] ?? '');
    $waterResistance = trim($_POST['water_resistance'] ?? '');
    $powerReserve = trim($_POST['power_reserve'] ?? '');
    
    // --- FIXED: Added the missing variableextractions from $_POST ---
    $price = (float) ($_POST['price'] ?? 0.0);
    $cost = (float) ($_POST['cost_price'] ?? 0.0);
    $stock = (int) ($_POST['stock_quantity'] ?? 0);
    $reorder = (int) ($_POST['reorder_level'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $image = trim($_POST['image_url'] ?? '');
    $isActive = (int) ($_POST['is_active'] ?? 1);

    if ($id > 0) {
        execute_sql("
            UPDATE products
            SET brand_id=?, category_id=?, name=?, case_diameter_mm=?, movement_type=?, case_material=?, crystal_type=?, water_resistance=?, power_reserve=?, price=?, cost_price=?, stock_quantity=?, reorder_level=?, description=?, image_url=?, is_active=?
            WHERE id=?
        ", 'iisssssssdiiissii', [$brandId, $categoryId, $name, $caseDiameter, $movementType, $caseMaterial, $crystalType, $waterResistance, $powerReserve, $price, $cost, $stock, $reorder, $description, $image, $isActive, $id]);
        flash('success', 'Ապրանքը թարմացվեց։');
    } else {
        execute_sql("
            INSERT INTO products (brand_id, category_id, name, case_diameter_mm, movement_type, case_material, crystal_type, water_resistance, power_reserve, price, cost_price, stock_quantity, reorder_level, description, image_url, is_active)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ", 'iisssssssdiiissi', [$brandId, $categoryId, $name, $caseDiameter, $movementType, $caseMaterial, $crystalType, $waterResistance, $powerReserve, $price, $cost, $stock, $reorder, $description, $image, $isActive]);
        flash('success', 'Ապրանքը ստեղծվեց։');
    }
    redirect_to('products.php');
}

$edit = isset($_GET['edit']) ? product_by_id((int)$_GET['edit']) : null;
$pageTitle = 'Ապրանքներ';
require_once __DIR__ . '/includes/header.php';
?>
<div class="layout-admin">
  <?php require __DIR__ . '/includes/admin_sidebar.php'; ?>
  <section class="grid">
    <div class="section-title">
      <div>
        <h2>Ապրանքներ</h2>
        <p>Ավելացրու, խմբագրիր կամ ջնջիր ապրանքները, որոնք օգտագործվում են խանութում և վերլուծությունում։</p>
      </div>
    </div>

    <div class="card">
      <h3><?= $edit ? 'Խմբագրել ապրանքը' : 'Ավելացնել ապրանք' ?></h3>
      <form method="post">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="form-grid">
          <div class="field"><label>Անվանում</label><input type="text" name="name" value="<?= e($edit['name'] ?? '') ?>" required></div>
          <div class="field"><label>Բրենդ</label>
            <select name="brand_id" required>
              <option value="">Ընտրել բրենդ</option>
              <?php foreach (brands() as $brand): ?>
                <option value="<?= (int)$brand['id'] ?>" <?= (int)($edit['brand_id'] ?? 0) === (int)$brand['id'] ? 'selected' : '' ?>><?= e($brand['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field"><label>Կատեգորիա</label>
            <select name="category_id" required>
              <option value="">Ընտրել կատեգորիա</option>
              <?php foreach (categories() as $cat): ?>
                <option value="<?= (int)$cat['id'] ?>" <?= (int)($edit['category_id'] ?? 0) === (int)$cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field"><label>Case Diameter (mm)</label><input type="text" name="case_diameter_mm" value="<?= e($edit['case_diameter_mm'] ?? '40') ?>"></div>
          <div class="field"><label>Movement</label><input type="text" name="movement_type" value="<?= e($edit['movement_type'] ?? '') ?>"></div>
          <div class="field"><label>Material</label><input type="text" name="case_material" value="<?= e($edit['case_material'] ?? '') ?>"></div>
          <div class="field"><label>Crystal</label><input type="text" name="crystal_type" value="<?= e($edit['crystal_type'] ?? '') ?>"></div>
          <div class="field"><label>Water Resistance</label><input type="text" name="water_resistance" value="<?= e($edit['water_resistance'] ?? '') ?>"></div>
          <div class="field"><label>Power Reserve</label><input type="text" name="power_reserve" value="<?= e($edit['power_reserve'] ?? '') ?>"></div>
          <div class="field"><label>Գին</label><input type="number" step="0.01" name="price" value="<?= e((string)($edit['price'] ?? '0')) ?>"></div>
          <div class="field"><label>Ինքնարժեք</label><input type="number" step="0.01" name="cost_price" value="<?= e((string)($edit['cost_price'] ?? '0')) ?>"></div>
          <div class="field"><label>Մնացորդ</label><input type="number" name="stock_quantity" value="<?= e((string)($edit['stock_quantity'] ?? '0')) ?>"></div>
          <div class="field"><label>Վերապատվիրման շեմ</label><input type="number" name="reorder_level" value="<?= e((string)($edit['reorder_level'] ?? '5')) ?>"></div>
          <div class="field"><label>Նկարի URL</label><input type="text" name="image_url" value="<?= e($edit['image_url'] ?? '') ?>"></div>
          <div class="field"><label>Կարգավիճակ</label><select name="is_active"><option value="1" <?= !isset($edit['is_active']) || (int)$edit['is_active'] === 1 ? 'selected' : '' ?>>Ակտիվ</option><option value="0" <?= isset($edit['is_active']) && (int)$edit['is_active'] === 0 ? 'selected' : '' ?>>Թաքցված</option></select></div>
        </div>
        <div class="field"><label>Նկարագրություն</label><textarea name="description"><?= e($edit['description'] ?? '') ?></textarea></div>
        <button class="btn" type="submit"><?= $edit ? 'Պահպանել' : 'Ստեղծել ապրանք' ?></button>
      </form>
    </div>

    <div class="card">
      <div class="table-wrap">
        <table>
          <thead><tr><th>Նկար</th><th>Ապրանք</th><th>Գին</th><th>Մնացորդ</th><th>Բրենդ</th><th>Գործողություններ</th></tr></thead>
          <tbody>
            <?php foreach (all_products() as $product): ?>
              <tr>
                <td><img class="thumb" src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>"></td>
                <td>
                  <strong><?= e($product['name']) ?></strong>
                  <div class="note"><?= e($product['category_name']) ?> · <?= e($product['movement_type'] ?? '') ?></div>                </td>
                <td><?= e(format_money((float)$product['price'])) ?></td>
                <td><?= (int)$product['stock_quantity'] ?></td>
                <td><?= e($product['brand_name']) ?></td>
                <td>
                  <div class="inline-actions">
                    <a class="btn small secondary" href="<?= e(app_url('products.php?edit=' . (int)$product['id'])) ?>">Խմբագրել</a>
                    <a class="btn small danger" data-confirm="Ջնջե՞լ այս ապրանքը" href="<?= e(app_url('products.php?delete=' . (int)$product['id'])) ?>">Ջնջել</a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>