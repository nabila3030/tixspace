<?php
$base = str_contains($_SERVER['PHP_SELF'], '/admin/') ? '../' : '';
$u = $_SESSION['user'] ?? null;
$menu = !$u ? ['login.php' => 'Masuk', 'register.php' => 'Daftar']
    : ($u['role'] === 'admin'
        ? ['admin/dashboard.php' => 'Dashboard', 'admin/verifikasi.php' => 'Verifikasi', 'admin/konser.php' => 'Kelola konser', 'logout.php' => 'Keluar']
        : ['index.php' => 'Konser', 'histori.php' => 'Tiket saya', 'profil.php' => 'Profil', 'logout.php' => 'Keluar']);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TixSpace</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@700&family=Figtree:wght@400;600&display=swap" rel="stylesheet">
<link href="<?= $base ?>assets/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark atas"><div class="container">
  <span class="navbar-brand">TixSpace</span>
  <div class="d-flex flex-wrap gap-3">
  <?php foreach ($menu as $url => $teks): ?><a href="<?= $base . $url ?>"><?= $teks ?></a><?php endforeach ?>
  </div>
</div></nav>
<main class="container py-4">
