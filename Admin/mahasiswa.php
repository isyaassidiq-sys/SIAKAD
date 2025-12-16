<?php
require_once "../config.php";

$keyword  = "";
$category = "";
$cari     = false;

if (isset($_POST['cari'])) {
    $cari     = true;
    $keyword  = $_POST['keyword'];
    $category = $_POST['category'];

    if ($category == "prodi") {
        if ($keyword == "INF") $keyword = 1;
        elseif ($keyword == "ARS") $keyword = 2;
        elseif ($keyword == "ILK") $keyword = 3;
    }

    $sql = "SELECT * FROM mhs WHERE $category LIKE '%$keyword%'";
} else {
    $sql = "SELECT * FROM mhs";
}

$data   = $db->query($sql);
$jumlah = $data->num_rows;
$no     = 1;
?>

<!-- JANGAN PAKAI <main> KARENA SUDAH ADA DI index.php -->

<div class="container-fluid">

  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Data Mahasiswa</h3>
    </div>

    <div class="card-body">

      <a href="?p=tambah-mahasiswa" class="btn btn-success mb-3">
        Tambah Data
      </a>

      <form method="post" class="row g-2 mb-3">
        <div class="col-md-3">
          <input type="text" name="keyword" class="form-control"
            placeholder="Kata kunci" value="<?= $keyword ?>">
        </div>

        <div class="col-md-3">
          <select name="category" class="form-select">
            <option value="nim" <?= ($category=="nim")?'selected':'' ?>>NIM</option>
            <option value="nama" <?= ($category=="nama")?'selected':'' ?>>Nama</option>
            <option value="gender" <?= ($category=="gender")?'selected':'' ?>>Gender</option>
            <option value="prodi" <?= ($category=="prodi")?'selected':'' ?>>Prodi</option>
          </select>
        </div>

        <div class="col-md-2">
          <button type="submit" name="cari" class="btn btn-primary w-100">
            Cari
          </button>
        </div>
      </form>

      <?php if ($cari): ?>
        <?php if ($jumlah > 0): ?>
          <div class="alert alert-success">
            Ditemukan <?= $jumlah ?> data
          </div>
        <?php else: ?>
          <div class="alert alert-danger">
            Data tidak ditemukan
          </div>
        <?php endif; ?>
      <?php endif; ?>

      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Gender</th>
            <th>Prodi</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody>
          <?php while ($d = $data->fetch_assoc()): ?>
            <?php
              if ($d['prodi'] == 1) $prodi = "INF";
              elseif ($d['prodi'] == 2) $prodi = "ARS";
              elseif ($d['prodi'] == 3) $prodi = "ILK";
              else $prodi = "-";
            ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $d['nim'] ?></td>
              <td><?= $d['nama'] ?></td>
              <td><?= $d['gender'] ?></td>
              <td><?= $prodi ?></td>
              <td>
                <a href="?p=detail-mhs&id=<?= $d['id'] ?>" class="btn btn-sm btn-info">Detail</a>
                <a href="?p=edit-mhs&id=<?= $d['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="?p=hapus-mhs&id=<?= $d['id'] ?>" class="btn btn-sm btn-danger"
                   onclick="return confirm('Hapus data ini?')">
                  Hapus
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>

    </div>
  </div>

</div>
