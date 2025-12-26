<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>

<div class="form-container">
    <h2>Tambah Barang</h2>

    <form action="<?= base_url('barang/store') ?>" method="post">
        <div class="form-group">
            <label>Kode Barang</label>
            <input type="text" name="kode_barang" required>
        </div>

        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" required>
        </div>

        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="jumlah" required>
        </div>

        <div class="form-group">
            <label>Satuan</label>
            <input type="text" name="satuan" required>
        </div>

        <div class="form-group">
            <label>Lokasi</label>
            <input type="text" name="lokasi">
        </div>

        <div class="form-group">
            <label>Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" required>
        </div>

        <button type="submit" class="btn-main">Simpan</button>
    </form>
</div>

<?= $this->endSection(); ?>
