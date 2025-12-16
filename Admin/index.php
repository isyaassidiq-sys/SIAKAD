<?php
session_start();
require "../config.php";

/* ==========================
   PROTEKSI LOGIN (WAJIB)
   ========================== */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

error_reporting(0);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>SIAKAD | Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- AdminLTE CSS -->
  <link rel="stylesheet" href="../Assets/css/adminlte.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="sidebar-expand-lg sidebar-open bg-body-tertiary">
<div class="app-wrapper">

  <!-- ================= HEADER ================= -->
  <nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-lte-toggle="sidebar" href="#">
            <i class="bi bi-list"></i>
          </a>
        </li>
        <li class="nav-item d-none d-md-block">
          <a href="index.php" class="nav-link">Home</a>
        </li>
      </ul>

    <ul class="navbar-nav ms-auto"></ul>

            </li>
            <li class="user-footer">
              <a href="../logout.php" class="btn btn-danger btn-flat float-end">
                Logout
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>
  <!-- ================= END HEADER ================= -->

  <!-- ================= SIDEBAR ================= -->
  <aside class="app-sidebar bg-danger shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
      <a href="index.php" class="brand-link">
        <span class="brand-text fw-light">SIAKAD</span>
      </a>
    </div>

    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column">
          <li class="nav-header">MENU UTAMA</li>

          <li class="nav-item">
            <a href="index.php?p=mhs" class="nav-link">
              <i class="bi bi-people"></i>
              <p>Mahasiswa</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="index.php?p=dosen" class="nav-link">
              <i class="bi bi-person"></i>
              <p>Dosen</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="index.php?p=gantipw" class="nav-link">
              <i class="bi bi-key"></i>
              <p>Ganti Password</p>
            </a>
          </li>

        </ul>
      </nav>
    </div>
  </aside>
  <!-- ================= END SIDEBAR ================= -->

  <!-- ================= MAIN CONTENT ================= -->
  <main class="app-main">
    <div class="app-content">
      <div class="container-fluid">

        <?php
        /* ==========================
           ROUTING HALAMAN
           ========================== */
        if (file_exists("route.php")) {
            include "route.php";
        } else {
            echo "<div class='alert alert-danger'>Route tidak ditemukan</div>";
        }
        ?>

      </div>
    </div>
  </main>
  <!-- ================= END MAIN CONTENT ================= -->

  <!-- ================= FOOTER ================= -->
  <footer class="app-footer text-center">
    <strong>&copy; 2025 NGSA</strong>
  </footer>

</div>

<!-- AdminLTE JS -->
<script src="../Assets/js/adminlte.js"></script>
</body>
</html>
