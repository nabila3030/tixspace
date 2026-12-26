<?php require 'koneksi.php'; $u = wajib('user');
$filter = $_GET['status'] ?? '';
$konser = baca('concerts');
include 'navbar.php'; ?>
<h1 class="h3">Tiket saya</h1>
<p><?php foreach (['' => 'Semua', 'Menunggu' => 'Menunggu', 'Lunas' => 'Lunas', 'Ditolak' => 'Ditolak'] as $v => $t): ?>
  <a class="btn btn-sm btn-outline-primary" href="?status=<?= $v ?>"><?= $t ?></a><?php endforeach ?></p>
<?php foreach (baca('transactions') as $t):
  if ($t['user_id'] !== $u['user_id'] || ($filter && $t['status_bayar'] !== $filter)) continue;
  $k = cari($konser, 'concert_id', $t['concert_id']); ?>
  <div class="tiket mb-3">
    <h5><?= e($k['nama_konser'] ?? '-') ?></h5>
    <?= e($t['kode_booking']) ?>, <?= (int)$t['qty'] ?> tiket, <?= rp($t['total_bayar']) ?>, <b><?= e($t['status_bayar']) ?></b>
    <?php if ($t['status_bayar'] === 'Ditolak'): ?><div class="text-danger">Alasan: <?= e($t['catatan_admin']) ?></div><?php endif ?>
    <?php if ($t['status_bayar'] === 'Lunas'): ?><div class="sobek qr" data-kode="<?= e($t['kode_booking']) ?>"></div><?php endif ?>
  </div>
<?php endforeach ?>
<button class="btn btn-primary" onclick="print()">Cetak e-ticket</button>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>document.querySelectorAll('.qr').forEach(el => new QRCode(el, {text: el.dataset.kode, width: 110, height: 110}));</script>
<?php include 'footer.php';
