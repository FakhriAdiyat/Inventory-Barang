<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>

<div class="stok-container">
    <h1>Stok Keluar</h1>

    <!-- FORM INPUT STOK KELUAR -->
    <div class="form-box">
        <h3>Input Stok Keluar</h3>

        <form action="<?= base_url('stok/saveKeluar') ?>" method="post">
            <label>Barang</label>
            <select name="barang_id" required>
                <option value="">-- Pilih Barang --</option>
                <?php foreach ($barang as $b): ?>
                    <option value="<?= $b['id']; ?>">
                        <?= $b['nama_barang']; ?> (Stok: <?= $b['stok']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Jumlah Keluar</label>
            <input type="number" name="jumlah" required min="1">

            <label>Keterangan</label>
            <input type="text" name="keterangan" placeholder="Contoh: Barang terjual" required>

            <button type="submit" class="btn-submit">Tambah Stok Keluar</button>
        </form>
    </div>

    <!-- RIWAYAT STOK KELUAR -->
    <h3>Riwayat Stok Keluar</h3>

    <table class="table-stok">
        <thead>
            <tr>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($stok_keluar as $s): ?>
                <tr>
                    <td><?= $s['nama_barang']; ?></td>
                    <td><?= $s['jumlah']; ?></td>
                    <td><?= $s['tanggal']; ?></td>
                    <td><?= $s['keterangan']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection(); ?>
