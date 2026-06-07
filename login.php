<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) { redirect_to('dashboard.php'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $user = fetch_one("SELECT * FROM users WHERE username = ? LIMIT 1", 's', [$username]);
    if ($user && hash_equals($user['password_hash'], sha_password($password))) {
        $_SESSION['admin'] = ['id' => (int)$user['id'], 'username' => $user['username'], 'full_name' => $user['full_name']];
        flash('success', 'Բարի վերադարձ։');
        redirect_to('dashboard.php');
    }
    flash('error', 'Սխալ մուտքանուն կամ գաղտնաբառ։ Օգտագործեք admin / admin123');
    redirect_to('login.php');
}
$pageTitle = 'Մուտք';
require_once __DIR__ . '/includes/header.php'; ?>
<div class="auth-card"><h2 style="margin-top:0;">Ադմին մուտք</h2><p class="muted">Սկզբնական տվյալներ՝ <strong>admin</strong> / <strong>admin123</strong></p><form method="post"><div class="field"><label>Մուտքանուն</label><input type="text" name="username" required></div><div class="field"><label>Գաղտնաբառ</label><input type="password" name="password" required></div><button class="btn" type="submit">Մուտք գործել</button></form></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>