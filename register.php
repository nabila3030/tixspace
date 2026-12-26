<?php require 'koneksi.php';
$pesan = '';
if ($_POST) {
    $email = strtolower(trim($_POST['email']));
    if (cari(baca('users'), 'email', $email)) {
        $pesan = 'Email sudah terdaftar.';
    } else {
        $ok = api('insert', ['tab' => 'users', 'row' => ['U' . time(), trim($_POST['nama']), $email,
            $_POST['no_hp'], password_hash($_POST['password'], PASSWORD_DEFAULT), 'user', date('Y-m-d')]])['ok'];
        if ($ok) ke('login.php');
        $pesan = 'Gagal menyimpan, coba lagi.';
    }
}
include 'navbar.php'; ?>
<form method="post" class="tiket sempit"><h2 class="h4">Daftar akun</h2><?= csrf() ?>
  <p class="text-danger"><?= e($pesan) ?></p>
  <input class="form-control mb-2" name="nama" placeholder="Nama lengkap" required>
  <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
  <input class="form-control mb-2" name="no_hp" placeholder="No. WhatsApp" required>
  <input class="form-control mb-3" type="password" name="password" placeholder="Password (min. 6)" minlength="6" required>
  <button class="btn btn-primary w-100">Daftar</button>
</form>
<?php include 'footer.php';
