<?php require '../koneksi.php'; wajib('admin');
if ($_POST) {
    api('insert', ['tab' => 'concerts', 'row' => ['C' . time(), $_POST['nama'], $_POST['tanggal'], $_POST['venue'],
        $_POST['kota'], $_POST['kategori'], (int)$_POST['harga'], (int)$_POST['kuota'], 0, 'aktif']]);
    ke('konser.php');
}
include '../navbar.php'; ?>
<form method="post" class="tiket sempit"><h2 class="h5">Tambah konser</h2><?= csrf() ?>
<?php foreach (['nama' => 'text', 'tanggal' => 'date', 'venue' => 'text', 'kota' => 'text', 'kategori' => 'text', 'harga' => 'number', 'kuota' => 'number'] as $n => $tipe): ?>
  <label class="text-capitalize"><?= $n ?></label><input class="form-control mb-2" type="<?= $tipe ?>" name="<?= $n ?>" required>
<?php endforeach ?>
  <button class="btn btn-primary w-100">Simpan konser</button>
</form>
<?php include '../footer.php';
