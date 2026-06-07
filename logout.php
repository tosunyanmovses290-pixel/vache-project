<?php
require_once __DIR__ . '/includes/functions.php';
unset($_SESSION['admin']);
flash('success', 'Logged out.');
redirect_to('index.php');
