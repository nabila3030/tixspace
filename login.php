<?php require 'koneksi.php';
$pesan = '';
if ($_POST) {
    $u = cari(baca('users'), 'email', strtolower(trim($_POST['email'])));
    if ($u && password_verify($_POST['password'], $u['password_hash'])) {
        $u['role'] = strtolower(trim($u['role']));
        session_regenerate_id(true);
        $_SESSION['user'] = $u;
        ke($u['role'] === 'admin' ? 'admin/dashboard.php' : 'index.php');
    }
    $pesan = 'Email atau password salah.';
}
include 'navbar.php'; ?>
<form method="post" class="tiket sempit"><h2 class="h4">Masuk</h2><?= csrf() ?>
  <p class="text-danger"><?= e($pesan) ?></p>
  <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
  <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
  <button class="btn btn-primary w-100">Masuk</button>
</form>
<?php include 'footer.php';
