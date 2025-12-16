<?php
$p = $_GET['p'] ?? '';

switch ($p) {
    case 'dosen':
        require_once "dosen.php";
        break;

    case 'mhs':
        require_once "mahasiswa.php";
        break;

    case 'detail-mhs':
        require_once 'detail-mahasiswa.php';
        break;

    case 'edit-mhs':
        require_once 'edit-mahasiswa.php';
        break;

    case 'tambah-mahasiswa':
        require_once 'tambah-mahasiswa.php';
        break;

    case 'hapus-mhs':
        require_once 'hapus-mahasiswa.php';
        break;

    case 'gantipw':
        require_once 'ganti_password.php';
        break;

    default:
        require_once "dashboard.php"; 
        break;
}
?>