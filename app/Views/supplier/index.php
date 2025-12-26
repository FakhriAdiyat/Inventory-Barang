<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<h2>Data Supplier</h2>

<form action="<?= base_url('supplier/store') ?>" method="post">
    <input type="text" name="nama_supplier" placeholder="Nama Supplier" required>
    <input type="text" name="telepon" placeholder="Telepon">
    <input type="text" name="alamat" placeholder="Alamat">
    <input type="text" name="keterangan" placeholder="Keterangan">
    <button type="submit">Simpan</button>
</form>

<hr>

<table border="1" width="100%">
<tr>
    <th>Nama</th>
    <th>Telepon</th>
    <th>Alamat</th>
    <th>Keterangan</th>
    <th>Aksi</th>
</tr>

<?php foreach ($supplier as $s): ?>
<tr>
    <td><?= $s['nama_supplier'] ?></td>
    <td><?= $s['telepon'] ?></td>
    <td><?= $s['alamat'] ?></td>
    <td><?= $s['keterangan'] ?></td>
    <td>
        <a href="<?= base_url('supplier/delete/'.$s['id']) ?>"
           onclick="return confirm('Hapus?')">Hapus</a>
    </td>
</tr>
<?php endforeach ?>
</table>

<?= $this->endSection() ?>