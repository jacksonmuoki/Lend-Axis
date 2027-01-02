<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

echo "PHP works<br>";

require __DIR__ . '/../public/index.php';

echo "<br>Laravel finished, status: " . http_response_code();