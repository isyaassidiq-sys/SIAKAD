<?php
if (!isset($_SESSION['id'])) {
    echo "<div class='alert alert-danger'>Session tidak ditemukan</div>";
    exit;
}

$id = $_SESSION['id'];
$msg = "";

if (isset($_POST['ubah'])) {
    $old = $_POST['old'];
    $new = $_POST['new'];
    $conf = $_POST['conf'];

    if ($new != $conf) {
        $msg = "Password baru tidak sama";
    } else {
        $q = $db->query("SELECT password FROM users WHERE id='$id'");
        $d = $q->fetch_assoc();

        if ($old === $d['password']) {
            $db->query("UPDATE users SET password='$new' WHERE id='$id'");
            $msg = "Password berhasil diubah";
        } else {
            $msg = "Password lama salah";
        }
    }
}
?>

<style>
.ganti-box {
    max-width: 420px;
    margin-top: 30px;
}

.ganti-box .card {
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,.1);
}

.ganti-box label {
    font-weight: 600;
    font-size: 14px;
}

.ganti-box input {
    border-radius: 6px;
}
</style>

<div class="ganti-box">
  <div class="card">
    <div class="card-header bg-danger text-white">
      <h5 class="mb-0">
        <i class="bi bi-key"></i> Ganti Password
      </h5>
    </div>

    <div class="card-body">

      <?php if ($msg): ?>
        <div class="alert alert-info"><?= $msg ?></div>
      <?php endif; ?>

      <form method="post">
        <div class="mb-3">
          <label>Password Lama</label>
          <input type="password" name="old" class="form-control" placeholder="Masukkan password lama" required>
        </div>

        <div class="mb-3">
          <label>Password Baru</label>
          <input type="password" name="new" class="form-control" placeholder="Masukkan password baru" required>
        </div>

        <div class="mb-3">
          <label>Konfirmasi Password</label>
          <input type="password" name="conf" class="form-control" placeholder="Ulangi password baru" required>
        </div>

        <button type="submit" name="ubah" class="btn btn-danger w-100">
          <i class="bi bi-arrow-repeat"></i> Ubah Password
        </button>
      </form>

    </div>
  </div>
</div>
