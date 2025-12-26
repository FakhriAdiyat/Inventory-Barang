<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>

<div class="stok-container">
    <h1>Stok Masuk</h1>

    <!-- FORM INPUT STOK MASUK -->
    <div class="form-stok">
        <h3>Input Stok Masuk</h3>

        <form action="<?= base_url('stok/masuk') ?>" method="post">

            <!-- Pilih Barang -->
            <label for="barang_id">Pilih Barang</label>
            <select name="barang_id" id="barang_id" required>
                <option value="">-- Pilih Barang --</option>
                <?php foreach ($barang as $b): ?>
                    <option value="<?= $b['id'] ?>">
                        <?= $b['nama_barang'] ?> (Stok: <?= $b['stok'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Jumlah Masuk -->
            <label for="jumlah">Jumlah Masuk</label>
            <input type="number" name="jumlah" required>

            <!-- Keterangan -->
            <label for="keterangan">Keterangan</label>
            <input type="text" name="keterangan" placeholder="Contoh: barang baru datang">

            <!-- Tombol -->
            <button type="submit" class="btn-simpan">Simpan</button>
        </form>
    </div>

    <hr>

    <!-- RIWAYAT STOK MASUK -->
    <h3>Riwayat Stok Masuk</h3>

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
            <?php foreach ($stok_masuk as $row): ?>
                <tr>
                    <td><?= $row['nama_barang'] ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td><?= $row['tanggal'] ?></td>
                    <td><?= $row['keterangan'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection(); ?>