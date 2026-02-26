<?php
// Ubah nama database di parameter ke-4 menjadi db_uas_penjualan
$koneksi = mysqli_connect("localhost", "root", "", "db_uas_penjualan");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
