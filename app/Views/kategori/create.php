<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<h2>Tambah Kategori</h2>

<form action="/kategori/store" method="POST">
    <label>Nama Kategori</label>
    <input type="text" name="nama_kategori" required>

    <label>Deskripsi</label>
    <textarea name="deskripsi"></textarea>

    <button type="submit" class="btn-simpan">Simpan</button>
</form>

<?= $this->endSection() ?>
