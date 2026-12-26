<?php require '../koneksi.php'; wajib('admin');
if ($_POST) {
    $data = ['kode' => $_POST['kode'], 'status' => $_POST['aksi'], 'catatan' => $_POST['catatan'] ?? ''];
    api($_POST['aksi'] === 'checkin' ? 'checkin' : 'verifikasi', $data);
    ke('verifikasi.php');
}
$q = trim($_GET['q'] ?? '');
include '../navbar.php'; ?>
<h1 class="h3">Verifikasi dan check-in</h1>
<form class="my-3"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Cari kode booking, lalu tekan Enter"></form>
<?php foreach (baca('transactions') as $t):
  if ($q && stripos($t['kode_booking'], $q) === false) continue; ?>
  <form method="post" class="tiket mb-3"><?= csrf() ?>
    <input type="hidden" name="kode" value="<?= e($t['kode_booking']) ?>">
    <p><b><?= e($t['kode_booking']) ?></b>, <?= (int)$t['qty'] ?> tiket, <?= rp($t['total_bayar']) ?>, <?= e($t['status_bayar']) ?>, check-in: <?= e($t['status_checkin']) ?>.
    <a href="<?= e($t['bukti_bayar']) ?>" target="_blank" rel="noopener">Lihat bukti</a></p>
    <?php if ($t['status_bayar'] === 'Menunggu'): ?>
      <input class="form-control mb-2" name="catatan" placeholder="Alasan jika ditolak">
      <button class="btn btn-success" name="aksi" value="Lunas">Setujui</button>
      <button class="btn btn-danger" name="aksi" value="Ditolak">Tolak</button>
    <?php elseif ($t['status_bayar'] === 'Lunas' && $t['status_checkin'] === 'Belum'): ?>
      <button class="btn btn-primary" name="aksi" value="checkin">Tandai check-in</button>
    <?php endif ?>
  </form>
<?php endforeach ?>
<?php include '../footer.php';
