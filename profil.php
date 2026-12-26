<?php require 'koneksi.php'; $u = wajib('user');
if ($_POST) {
    $ubah = [2 => ['nama', trim($_POST['nama'])], 4 => ['no_hp', trim($_POST['no_hp'])]];
    if (strlen($_POST['password']) >= 6) $ubah[5] = ['password_hash', password_hash($_POST['password'], PASSWORD_DEFAULT)];
    foreach ($ubah as $kolom => [$nama, $nilai]) {
        if (api('update', ['tab' => 'users', 'id' => $u['user_id'], 'kolom' => $kolom, 'nilai' => $nilai])['ok'])
            $_SESSION['user'][$nama] = $nilai;
    }
    ke('profil.php');
}
include 'navbar.php'; ?>
<form method="post" class="tiket sempit"><h2 class="h4">Profil</h2><?= csrf() ?>
  <input class="form-control mb-2" name="nama" value="<?= e($u['nama']) ?>" required>
  <input class="form-control mb-2" name="no_hp" value="<?= e($u['no_hp']) ?>" required>
  <input class="form-control mb-3" type="password" name="password" minlength="6" placeholder="Password baru (opsional)">
  <button class="btn btn-primary w-100">Simpan perubahan</button>
</form>
<?php include 'footer.php';
