<?php
require_once __DIR__ . '/includes/functions.php';
header('Content-Type: text/plain; charset=utf-8');
try {
    $count = scalar_query('SELECT COUNT(*) FROM products');
    echo "Database connected\nProducts: " . $count . "\n";
} catch (Throwable $e) {
    echo "DB error: " . $e->getMessage();
}
