<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistem Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .nav { margin-bottom: 20px; background-color: #f4f4f4; padding: 15px; border-radius: 5px; border: 1px solid #ddd; }
        .nav a { margin-right: 15px; text-decoration: none; font-weight: bold; padding: 5px; }
        .nav a:hover { text-decoration: underline; background-color: #eaeaea; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        select, input { padding: 8px; width: 100%; max-width: 300px; box-sizing: border-box; }
        button { padding: 10px 15px; background: #007bff; color: white; border: none; cursor: pointer; border-radius: 4px; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>

    <div class="nav">
        <strong style="display:inline-block; margin-bottom:10px;">Menu Aplikasi:</strong><br>
        <a href="index.php" style="color: blue;">[🛒 Kasir]</a>
        <a href="data_barang.php" style="color: orange;">[📋 Data Barang]</a>
        <a href="data_pelanggan.php" style="color: teal;">[👥 Data Pelanggan]</a>
        <a href="tambah_barang.php" style="color: green;">[➕ Tambah Barang]</a>
        <a href="tambah_pelanggan.php" style="color: purple;">[➕ Tambah Pelanggan]</a>
        <a href="laporan.php" style="color: red;">[📊 Laporan Penjualan]</a>
    </div>
    <hr style="margin-bottom: 20px;">

    <h2>Kasir Penjualan</h2>
    <form action="proses.php" method="POST">
        <div class="form-group">
            <label>Pelanggan:</label>
            <select name="id_pelanggan" required>
                <option value="">-- Pilih Pelanggan --</option>
                <?php
                $pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
                while ($p = mysqli_fetch_assoc($pelanggan)) {
                    echo "<option value='{$p['id_pelanggan']}'>{$p['nama_pelanggan']}</option>";
                }
                ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Barang:</label>
            <select name="id_barang" required>
                <option value="">-- Pilih Barang --</option>
                <?php
                $barang = mysqli_query($koneksi, "SELECT * FROM barang WHERE stok > 0");
                while ($b = mysqli_fetch_assoc($barang)) {
                    // Format angka rupiah biar lebih rapi
                    $harga_rp = number_format($b['harga'], 0, ',', '.');
                    echo "<option value='{$b['id_barang']}'>{$b['nama_barang']} - Rp {$harga_rp} (Stok: {$b['stok']})</option>";
                }
                ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Jumlah Beli (Qty):</label>
            <input type="number" name="qty" min="1" required placeholder="Contoh: 2">
        </div>
        
        <button type="submit" name="simpan">Proses Transaksi</button>
    </form>

</body>
</html>