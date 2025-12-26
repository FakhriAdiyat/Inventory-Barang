<h2>Stok Masuk</h2>

<form action="<?= base_url('pembelian/store') ?>" method="post">
    <label>Pilih Barang</label>
    <select name="id_barang" required>
        <option value="">-- pilih barang --</option>
        <?php foreach ($barang as $b): ?>
            <option value="<?= $b['id'] ?>"><?= $b['nama_barang'] ?></option>
        <?php endforeach ?>
    </select>

    <label>Jumlah Masuk</label>
    <input type="number" name="jumlah_masuk" required>

    <button type="submit" class="btn-main">Simpan</button>
</form>
