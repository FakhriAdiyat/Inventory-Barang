<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<h2>Edit Kategori</h2>

<form action="/kategori/update/<?= $kategori['id'] ?>" method="POST">

    <label>Nama Kategori</label>
    <input type="text" name="nama_kategori" value="<?= $kategori['nama_kategori'] ?>" required>

    <label>Deskripsi</label>
    <textarea name="deskripsi"><?= $kategori['deskripsi'] ?></textarea>

    <button type="submit" class="btn-simpan">Update</button>
</form>

<?= $this->endSection() ?>
