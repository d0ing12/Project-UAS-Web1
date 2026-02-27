<?php include 'header.php'; ?>

<?php
// Proses simpan data
if (isset($_POST['simpan'])) {
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $insert = mysqli_query($koneksi, "INSERT INTO pelanggan (nama_pelanggan) VALUES ('$nama_pelanggan')");
    
    if ($insert) {
        // Setelah berhasil, arahkan kembali ke data_pelanggan.php
        echo "<script>alert('Customer berhasil ditambahkan!'); window.location='data_pelanggan.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan customer!');</script>";
    }
}
?>

<div class="card">
    <h2 style="margin-bottom: 20px;">Tambah Customer Baru</h2>
    <form action="" method="POST">
        <div class="form-group">
            <label>Nama Customer:</label>
            <input type="text" name="nama_pelanggan" required placeholder="Masukkan nama lengkap customer...">
        </div>
        <button type="submit" name="simpan" class="btn btn-success">Simpan Customer</button>
        <a href="data_pelanggan.php" class="btn" style="background-color: #95a5a6; margin-left: 10px;">Batal</a>
    </form>
</div>

<?php include 'footer.php'; ?>