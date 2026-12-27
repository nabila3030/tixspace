<?php
echo '<pre>Service: ' . getenv('RAILWAY_SERVICE_NAME') . "\n";
foreach (array_keys(getenv()) as $nama) {
    if (stripos($nama, 'API') !== false) echo "[$nama]\n";
}