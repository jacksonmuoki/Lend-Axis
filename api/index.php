<?php
require __DIR__ . '/../public/index.php';

echo "PHP works<br>";

register_shutdown_function(function () {
    $e = error_get_last();
    echo "<br>Status: " . http_response_code();
    echo "<br>Error: " . ($e ? htmlspecialchars($e['message'] . ' in ' . $e['file'] . ':' . $e['line']) : 'none');
});

try {
    require __DIR__ . '/../public/index.php';
    echo "<br>Laravel finished";
} catch (\Throwable $t) {
    echo "<br>Caught: " . htmlspecialchars($t->getMessage() . ' in ' . $t->getFile() . ':' . $t->getLine());
}