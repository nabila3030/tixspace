<?php
if (file_exists(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
} else {
    define('API_URL', getenv('API_URL'));
    define('API_TOKEN', getenv('API_TOKEN'));
}
session_start();
date_default_timezone_set('Asia/Jakarta');
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['csrf'] ?? '') !== $_SESSION['csrf']) {
    exit('Sesi habis, muat ulang halaman.');
}

function api($action, $data = []) {
    $ch = curl_init(API_URL);
    curl_setopt_array($ch, [
        CURLOPT_POSTFIELDS => json_encode(['token' => API_TOKEN, 'action' => $action, 'data' => $data]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
    ]);
    return json_decode(curl_exec($ch) ?: '', true) ?: ['ok' => false];
}
function baca($tab) { return api('read', ['tab' => $tab])['data'] ?? []; }
function cari($rows, $kolom, $nilai) {
    foreach ($rows as $r) if ((string)$r[$kolom] === (string)$nilai) return $r;
    return null;
}
function e($s) { return htmlspecialchars((string)$s); }
function rp($n) { return 'Rp' . number_format((float)$n, 0, ',', '.'); }
function tgl($s) { return date('d-m-Y', strtotime($s)); }
function csrf() { return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">'; }
function ke($url) { header("Location: $url"); exit; }
function wajib($role) {
    $u = $_SESSION['user'] ?? null;
    $base = $role === 'admin' ? '../' : '';
    if (!$u || $u['role'] !== $role) ke($base . 'login.php');
    return $u;
}
