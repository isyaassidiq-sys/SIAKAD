<?php
$sukses = false;

if (isset($_POST['simpan'])) {
  require_once "../config.php";

  $nim    = $_POST['nim'];
  $nama   = $_POST['nama'];
  $jk     = $_POST['jk'];
  $alamat = $_POST['alamat'];
  $prodi  = $_POST['prodi'];
  $waktu  = date("Y-m-d H:i:s");

  $sql = "INSERT INTO mhs SET 
            nim='$nim',
            nama='$nama',
            gender='$jk',
            alamat='$alamat',
            prodi='$prodi',
            waktu='$waktu'";

  if ($db->query($sql)) {
    $sukses = true;
  }
}
?>

<main class="app-main">
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Tambah Mahasiswa</h3>
            </div>

            <div class="card-body">

              <?php if ($sukses): ?>

                <!-- ✅ TAMPIL SETELAH BERHASIL -->
                <div class="alert alert-success">
                  <h5>✅ Data berhasil ditambahkan</h5>
                  <hr>
                  <a href="./?p=mhs" class="btn btn-primary">
                    ⬅ Kembali ke Data Mahasiswa
                  </a>
                </div>

              <?php else: ?>

                <!-- 📝 FORM INPUT -->
                <form method="post">
                  <table class="table">
                    <tr>
                      <td>NIM</td>
                      <td><input type="number" name="nim" class="form-control" required></td>
                    </tr>
                    <tr>
                      <td>Nama Lengkap</td>
                      <td><input type="text" name="nama" class="form-control" required></td>
                    </tr>
                    <tr>
                      <td>Jenis Kelamin</td>
                      <td>
                        <input type="radio" name="jk" value="L" required> Laki-laki
                        <input type="radio" name="jk" value="P"> Perempuan
                      </td>
                    </tr>
                    <tr>
                      <td>Alamat</td>
                      <td><textarea name="alamat" class="form-control"></textarea></td>
                    </tr>
                    <tr>
                      <td>Program Studi</td>
                      <td>
                        <select name="prodi" class="form-control" required>
                          <option value="">-- Pilih --</option>
                          <option value="1">Informatika</option>
                          <option value="2">Arsitektur</option>
                          <option value="3">Ilmu Lingkungan</option>
                        </select>
                      </td>
                    </tr>
<tr>
  <td></td>
  <td>
    <button type="submit" name="simpan" class="btn btn-success">
       Simpan
    </button>

    <a href="./?p=mhs" class="btn btn-secondary ms-2">
       Kembali
    </a>
  </td>
</tr>

                  </table>
                </form>

              <?php endif; ?>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>