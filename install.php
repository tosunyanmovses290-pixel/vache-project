<?php
require_once __DIR__ . '/config/config.php';

$error = null;
$installed = false;
$sqlFile = __DIR__ . '/database/schema.sql';

function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $sql = file_get_contents($sqlFile);
        if ($sql === false) {
            throw new RuntimeException('Could not read database/schema.sql');
        }

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $db = new mysqli(DB_HOST, DB_USER, DB_PASS);
        $db->set_charset('utf8mb4');
        $db->multi_query($sql);

        do {
            if ($result = $db->store_result()) {
                $result->free();
            }
        } while ($db->more_results() && $db->next_result());

        $installed = true;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Տեղադրել բազան</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body{font-family:Inter,Arial,sans-serif;background:#f6f8fc;margin:0;padding:32px;color:#172033}
    .box{max-width:760px;margin:0 auto;background:#fff;border-radius:24px;padding:28px;box-shadow:0 20px 60px rgba(15,23,42,.12)}
    h1{margin:0 0 10px}
    .muted{color:#63708a}
    .btn{display:inline-block;border:none;background:#6d44ff;color:#fff;padding:14px 18px;border-radius:14px;font-weight:700;cursor:pointer}
    .alert{margin-top:18px;padding:14px 16px;border-radius:16px}
    .success{background:#ecfdf5;color:#065f46}
    .error{background:#fef2f2;color:#991b1b}
    code{background:#f3f4f6;padding:2px 6px;border-radius:8px}
  </style>
</head>
<body>
  <div class="box">
    <h1>Տեղադրել / վերատեղադրել բազան</h1>
    <p class="muted">Այս էջը ներմուծում է <code>database/schema.sql</code>-ը՝ ապրանքներով, վաճառքներով, գնումներով, ծախսերով և analytics տվյալներով։</p>
    <p class="muted">Տեղադրելուց առաջ թարմացրու <code>config/config.php</code>-ը, եթե MySQL տվյալները տարբեր են։</p>
    <form method="post">
      <button class="btn" type="submit">Գործարկել տեղադրիչը</button>
    </form>
    <?php if ($installed): ?>
      <div class="alert success">Բազան հաջողությամբ տեղադրվեց։ Այժմ կարող ես բացել <a href="<?= h(app_url('login.php')) ?>">login.php</a> կամ <a href="<?= h(app_url('index.php')) ?>">index.php</a>.</div>
    <?php elseif ($error): ?>
      <div class="alert error"><?= h($error) ?></div>
    <?php endif; ?>
  </div>
</body>
</html>
