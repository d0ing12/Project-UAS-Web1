<?php include 'header.php'; ?>
<div class="card">
    <h2 style="margin-bottom: 15px;">Data Customer</h2>
    <a href="tambah_pelanggan.php" class="btn" style="margin-bottom: 15px;">+ Tambah Customer Baru</a>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Customer</th>
        </tr>
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
        $no = 1;
        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . $row['nama_pelanggan'] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='2' style='text-align:center;'>Belum ada data customer</td></tr>";
        }
        ?>
    </table>
</div>
<?php include 'footer.php'; ?>