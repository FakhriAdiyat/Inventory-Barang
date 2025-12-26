<h2>Stok Keluar</h2>

<form action="<?= base_url('penjualan/store') ?>" method="post">
    <label>Pilih Barang</label>
    <select name="id_barang" required>
        <option value="">-- pilih barang --</option>
        <?php foreach ($barang as $b): ?>
            <option value="<?= $b['id'] ?>"><?= $b['nama_barang'] ?> (Stok: <?= $b['stok'] ?>)</option>
        <?php endforeach ?>
    </select>

    <label>Jumlah Keluar</label>
    <input type="number" name="jumlah_keluar" required>

    <button type="submit" class="btn-main">Simpan</button>
</form>
