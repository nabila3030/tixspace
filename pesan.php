<?php require 'koneksi.php'; $u = wajib('user');
$k = cari(baca('concerts'), 'concert_id', $_GET['id'] ?? '') ?? ke('index.php');
$pesan = '';
if ($_POST) {
    $bukti = trim($_POST['bukti']);
    if (preg_match('#^https?://#i', $bukti) && api('pesan', ['user_id' => $u['user_id'],
        'concert_id' => $k['concert_id'], 'qty' => (int)$_POST['qty'], 'bukti' => $bukti])['ok']) ke('histori.php');
    $pesan = 'Pesanan gagal. Cek link bukti dan sisa kuota.';
}
include 'navbar.php'; ?>
<form method="post" class="tiket sempit"><?= csrf() ?>
  <h2 class="h5"><?= e($k['nama_konser']) ?></h2>
  <p><?= e($k['kategori']) ?>, <?= rp($k['harga']) ?> per tiket</p>
  <p class="text-danger"><?= e($pesan) ?></p>
  <label>Jumlah tiket (maks. 4)</label>
  <input class="form-control mb-2" type="number" id="qty" name="qty" min="1" max="4" value="1" required>
  <p>Total bayar: <b id="total"></b></p>
  <p>Transfer (simulasi): Bank Contoh 000-000-000</p>
  <input class="form-control mb-3" type="url" name="bukti" placeholder="Link bukti bayar" required>
  <button class="btn btn-primary w-100">Kirim pesanan</button>
</form>
<script>
const qty = document.getElementById('qty');
const hitung = () => document.getElementById('total').textContent =
  'Rp' + (qty.value * <?= (int)$k['harga'] ?>).toLocaleString('id-ID');
qty.oninput = hitung; hitung();
</script>
<?php include 'footer.php';
