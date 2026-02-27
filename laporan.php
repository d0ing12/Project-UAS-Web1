<?php include 'header.php'; ?>
<div class="card">
    <h2 style="margin-bottom: 15px;">Laporan Riwayat Transaksi</h2>
    <table>
        <tr><th>No</th><th>Tanggal</th><th>Customer</th><th>Produk</th><th>Qty</th><th>Total</th></tr>
        <?php
        $query = "SELECT t.id_transaksi, t.tanggal, p.nama_pelanggan, b.nama_barang, t.qty, t.total 
                  FROM transaksi t JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan JOIN barang b ON t.id_barang = b.id_barang ORDER BY t.tanggal DESC";
        $result = mysqli_query($koneksi, $query); $no = 1; $grand = 0;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr><td>".$no++."</td><td>".date('d-m-Y H:i', strtotime($row['tanggal']))."</td><td>".$row['nama_pelanggan']."</td><td>".$row['nama_barang']."</td><td>".$row['qty']."</td><td>Rp ".number_format($row['total'], 0, ',', '.')."</td></tr>";
                $grand += $row['total'];
            }
        } else { echo "<tr><td colspan='6' style='text-align:center;'>Belum ada transaksi</td></tr>"; }
        ?>
        <tr style="font-weight: bold; background: #f8f9fa;"><td colspan="5" style="text-align: right;">Grand Total:</td><td>Rp <?= number_format($grand, 0, ',', '.') ?></td></tr>
    </table>
</div>
<?php include 'footer.php'; ?>