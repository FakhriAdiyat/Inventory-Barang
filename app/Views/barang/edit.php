<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>

<h2>Edit Barang</h2>

<form action="<?= base_url('barang/update/'.$barang['id']) ?>" method="post">
    <label>Kode Barang</label>
    <input type="text" name="kode_barang" value="<?= $barang['kode_barang'] ?>" required><br>

    <label>Nama Barang</label>
    <input type="text" name="nama_barang" value="<?= $barang['nama_barang'] ?>" required><br>

    <label>Jumlah</label>
    <input type="number" name="jumlah" value="<?= $barang['jumlah'] ?>" required><br>

    <label>Satuan</label>
    <input type="text" name="satuan" value="<?= $barang['satuan'] ?>" required><br>

    <label>Lokasi</label>
    <input type="text" name="lokasi" value="<?= $barang['lokasi'] ?>"><br>

    <label>Tanggal Masuk</label>
    <input type="date" name="tanggal_masuk" value="<?= $barang['tanggal_masuk'] ?>" required><br>

    <button type="submit" class="btn-main">Update</button>
</form>

<?= $this->endSection(); ?>
