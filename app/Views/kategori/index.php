<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<h2>Daftar Kategori</h2>

    <div class="btn-center">
        <a href="/kategori/create" class="btn-tambahkategori">Tambah Kategori</a>
    </div>

<table class="table-barang">
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Deskripsi</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($kategori as $i => $k): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= $k['nama_kategori'] ?></td>
        <td><?= $k['deskripsi'] ?></td>
        <td>
            <a href="/kategori/edit/<?= $k['id'] ?>" class="btn-edit">Edit</a>
            <a href="/kategori/delete/<?= $k['id'] ?>" class="btn-hapus" onclick="return confirm('Hapus kategori?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?= $this->endSection() ?>
