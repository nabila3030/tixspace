<?php
require 'koneksi.php';
echo '<pre>';
echo 'URL: ' . (str_ends_with((string)API_URL, '/exec') ? 'benar' : 'SALAH/KOSONG') . "\n";
echo 'Panjang token: ' . strlen((string)API_TOKEN) . "\n";
$ch = curl_init(API_URL);
curl_setopt_array($ch, [
    CURLOPT_POSTFIELDS => json_encode(['token' => API_TOKEN, 'action' => 'read', 'data' => ['tab' => 'concerts']]),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
]);
$hasil = curl_exec($ch);
echo 'Error curl: ' . curl_error($ch) . "\n";
echo htmlspecialchars(substr((string)$hasil, 0, 300));