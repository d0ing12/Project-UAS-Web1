<?php include 'header.php'; ?>
<div class="card">
    <h2 style="margin-bottom: 20px;">Kasir Penjualan</h2>
    <form action="proses.php" method="POST">
        <div class="form-group">
            <label>Pilih Pelanggan:</label>
            <select name="id_pelanggan" required>
                <option value="">-- Pilih Customer --</option>
                <?php
                $pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
                while ($p = mysqli_fetch_assoc($pelanggan)) { echo "<option value='{$p['id_pelanggan']}'>{$p['nama_pelanggan']}</option>"; }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label>Pilih Barang:</label>
            <select name="id_barang" required>
                <option value="">-- Pilih Produk --</option>
                <?php
                $barang = mysqli_query($koneksi, "SELECT * FROM barang WHERE stok > 0");
                while ($b = mysqli_fetch_assoc($barang)) {
                    echo "<option value='{$b['id_barang']}'>{$b['nama_barang']} - Rp " . number_format($b['harga'], 0, ',', '.') . " (Stok: {$b['stok']})</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label>Jumlah Beli (Qty):</label>
            <input type="number" name="qty" min="1" required placeholder="Contoh: 2">
        </div>
        <button type="submit" name="simpan" class="btn btn-success">Proses Transaksi</button>
    </form>
</div>
<?php include 'footer.php'; ?>