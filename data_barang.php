<?php include 'header.php'; ?>
<div class="card">
    <h2 style="margin-bottom: 15px;">Data Produk (Barang)</h2>
    <a href="tambah_barang.php" class="btn" style="margin-bottom: 15px;">+ Tambah Barang Baru</a>
    <table>
        <tr><th>No</th><th>Nama Barang</th><th>Harga</th><th>Stok</th></tr>
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id_barang DESC");
        $no = 1;
        while ($row = mysqli_fetch_assoc($query)) {
            echo "<tr><td>".$no++."</td><td>".$row['nama_barang']."</td><td>Rp ".number_format($row['harga'], 0, ',', '.')."</td><td>".$row['stok']."</td></tr>";
        }
        ?>
    </table>
</div>
<?php include 'footer.php'; ?>