<?php require '../koneksi.php'; wajib('admin');
$konser = baca('concerts');
$lunas = $tertahan = $terjual = $cek = 0;
$omzet = [];
foreach (baca('transactions') as $t) {
    if ($t['status_bayar'] === 'Lunas') {
        $lunas += $t['total_bayar'];
        $terjual += $t['qty'];
        $omzet[$t['concert_id']] = ($omzet[$t['concert_id']] ?? 0) + $t['total_bayar'];
    }
    if ($t['status_bayar'] === 'Menunggu') { $tertahan += $t['total_bayar']; $cek++; }
}
$kartu = ['Pendapatan lunas' => rp($lunas), 'Uang tertahan' => rp($tertahan), 'Tiket lunas' => $terjual, 'Perlu dicek' => $cek];
include '../navbar.php'; ?>
<div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
  <h1 class="h3">★ Dashboard admin</h1>
  <div>
    <a class="btn btn-primary" href="konser.php">Tambah konser</a>
    <a class="btn btn-outline-primary" href="verifikasi.php">Cek pembayaran</a>
  </div>
</div>
<div class="row g-4 mb-4">
<?php foreach ($kartu as $nama => $nilai): ?>
  <div class="col-md-3"><div class="tiket"><?= $nama ?><h5><?= $nilai ?></h5></div></div>
<?php endforeach ?>
</div>
<div class="table-responsive">
<table class="table table-striped bg-white">
  <tr><th>ID</th><th>Konser</th><th>Tanggal</th><th>Harga</th><th>Dipesan</th><th>Sisa</th><th>Pendapatan lunas</th></tr>
<?php foreach ($konser as $k): ?>
  <tr>
    <td><?= e($k['concert_id']) ?></td>
    <td><?= e($k['nama_konser']) ?></td>
    <td><?= tgl($k['tanggal']) ?></td>
    <td><?= rp($k['harga']) ?></td>
    <td><?= (int)$k['terjual'] ?></td>
    <td><?= $k['kuota_awal'] - $k['terjual'] ?></td>
    <td><?= rp($omzet[$k['concert_id']] ?? 0) ?></td>
  </tr>
<?php endforeach ?>
</table>
</div>
<?php include '../footer.php';
