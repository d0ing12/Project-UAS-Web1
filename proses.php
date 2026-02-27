<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_barang    = $_POST['id_barang'];
    $qty          = $_POST['qty'];

    // 1. Cek harga dan stok barang dari database
    $cek_barang = mysqli_query($koneksi, "SELECT harga, stok FROM barang WHERE id_barang = '$id_barang'");
    $data_barang = mysqli_fetch_assoc($cek_barang);

    // 2. Validasi stok: Jika yang dibeli lebih banyak dari stok, tolak transaksi
    if ($qty > $data_barang['stok']) {
        echo "<script>alert('Gagal! Stok barang tidak cukup.'); window.location='kasir.php';</script>";
        exit;
    }

    // 3. Hitung grand total
    $total = $qty * $data_barang['harga'];

    // 4. Simpan data ke tabel transaksi
    $insert = mysqli_query($koneksi, "INSERT INTO transaksi (id_pelanggan, id_barang, qty, total) VALUES ('$id_pelanggan', '$id_barang', '$qty', '$total')");

    if ($insert) {
        // 5. Jika transaksi berhasil, otomatis kurangi stok barang di gudang
        $stok_baru = $data_barang['stok'] - $qty;
        mysqli_query($koneksi, "UPDATE barang SET stok = '$stok_baru' WHERE id_barang = '$id_barang'");
        
        echo "<script>alert('Berhasil! Transaksi tersimpan dan stok telah dipotong.'); window.location='index.php';</script>";
    } else {
        // Jika gagal insert ke database, tampilkan pesan error
        $error = mysqli_error($koneksi);
        echo "<script>alert('Gagal memproses transaksi! Penyebab: $error'); window.location='index.php';</script>";
    }
}
?>