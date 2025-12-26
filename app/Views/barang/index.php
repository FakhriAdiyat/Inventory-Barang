<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>

<div class="barang-header">
    <h1>Data Barang</h1>
    <a href="<?= base_url('barang/create') ?>" class="btn-tambahbarang">Tambah Barang</a>
</div>

<div class="table-container">
<table class="table-barang">
    <thead>
        <tr>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Satuan</th>
            <th>Lokasi</th>
            <th>Tanggal Masuk</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($barang as $b): ?>
        <tr>
            <td><?= $b['kode_barang']; ?></td>
            <td><?= $b['nama_barang']; ?></td>
            <td><?= $b['jumlah']; ?></td>
            <td><?= $b['satuan']; ?></td>
            <td><?= $b['lokasi']; ?></td>
            <td><?= $b['tanggal_masuk']; ?></td>
            <td>
                <a href="/barang/edit/<?= $b['id']; ?>" class="edit">Edit</a> |
                <a href="/barang/hapus/<?= $b['id']; ?>" class="hapus" onclick="return confirm('Hapus barang ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<?= $this->endSection(); ?>
