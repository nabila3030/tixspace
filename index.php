<?php require 'koneksi.php'; wajib('user');
$q = trim($_GET['q'] ?? '');
include 'navbar.php'; ?>
<h1 class="h3">★ Konser yang sedang dijual</h1>
<form class="d-flex gap-2 my-3">
  <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Cari nama konser atau kota">
  <button class="btn btn-primary">Cari</button>
</form>
<div class="row g-4">
<?php foreach (baca('concerts') as $k):
  if ($k['status'] !== 'aktif' || ($q && stripos($k['nama_konser'] . ' ' . $k['kota'], $q) === false)) continue;
  $sisa = $k['kuota_awal'] - $k['terjual'];
  // foto diambil dari image/<concert_id>.jpg
  $foto = 'image/' . basename($k['concert_id']) . '.jpg';
  if (!file_exists(__DIR__ . '/' . $foto)) $foto = 'image/default.jpg'; ?>
  <div class="col-md-4"><div class="tiket">
    <img class="foto" src="<?= e($foto) ?>" alt="Poster <?= e($k['nama_konser']) ?>">
    <h5><?= e($k['nama_konser']) ?></h5>
    <div><?= tgl($k['tanggal']) ?>, <?= e($k['venue']) ?>, <?= e($k['kota']) ?></div>
    <div class="sobek"><b><?= rp($k['harga']) ?></b> (<?= e($k['kategori']) ?>), sisa <?= $sisa ?></div>
    <?php if ($sisa > 0): ?><a class="btn btn-primary mt-2" href="pesan.php?id=<?= urlencode($k['concert_id']) ?>">Pesan tiket</a>
    <?php else: ?><button class="btn btn-secondary mt-2" disabled>Habis</button><?php endif ?>
  </div></div>
<?php endforeach ?>
</div>
<?php include 'footer.php';
