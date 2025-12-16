<?php
$db = new mysqli("localhost", "root", "", "siakaddb");

if ($db->connect_error) {
    die("Koneksi gagal: " . $db->connect_error);
}
?>
