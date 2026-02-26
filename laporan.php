<?php 
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .nav { margin-bottom: 20px; }
        .nav a { text-decoration: none; padding: 8px 15px; background: #007bff; color: white; border-radius: 4px; }
    </style>
</head>
<body>

    <div class="nav">
        <a href="index.php">&laquo; Kembali ke Kasir</a>
    </div>

    <h2>Laporan Riwayat Transaksi</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Pelanggan</th>
                <th>Nama Barang</th>
                <th>Qty</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query JOIN untuk menggabungkan tabel transaksi, pelanggan, dan barang
            $query = "SELECT t.id_transaksi, t.tanggal, p.nama_pelanggan, b.nama_barang, t.qty, t.total 
                      FROM transaksi t
                      JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
                      JOIN barang b ON t.id_barang = b.id_barang
                      ORDER BY t.tanggal DESC";
            
            $result = mysqli_query($koneksi, $query);
            $no = 1;
            $grand_total = 0;

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . date('d-m-Y H:i', strtotime($row['tanggal'])) . "</td>";
                    echo "<td>" . $row['nama_pelanggan'] . "</td>";
                    echo "<td>" . $row['nama_barang'] . "</td>";
                    echo "<td>" . $row['qty'] . "</td>";
                    echo "<td>Rp " . number_format($row['total'], 0, ',', '.') . "</td>";
                    echo "</tr>";
                    
                    $grand_total += $row['total'];
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center;'>Belum ada transaksi</td></tr>";
            }
            ?>
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background-color: #f4f4f4;">
                <td colspan="5" style="text-align: right;">Grand Total Pendapatan:</td>
                <td>Rp <?= number_format($grand_total, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>

</body>
</html>