<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>


<h2>Laporan Stok Barang</h2>
<table border="1" width="100%">
<tr>
    <th>Nama Barang</th>
    <th>Stok</th>
</tr>
<?php foreach ($barang as $b): ?>
<tr>
    <td><?= $b['nama_barang'] ?></td>
    <td><?= $b['stok'] ?></td>
</tr>
<?php endforeach ?>
</table>

<hr>

<h2>Laporan Stok Masuk</h2>
<table border="1" width="100%">
<tr>
    <th>Barang</th>
    <th>Jumlah</th>
    <th>Tanggal</th>
</tr>
<?php foreach ($stok_masuk as $s): ?>
<tr>
    <td><?= $s['nama_barang'] ?></td>
    <td><?= $s['jumlah'] ?></td>
    <td><?= $s['tanggal'] ?></td>
</tr>
<?php endforeach ?>
</table>

<hr>

<h2>Laporan Stok Keluar</h2>
<table border="1" width="100%">
<tr>
    <th>Barang</th>
    <th>Jumlah</th>
    <th>Tanggal</th>
</tr>
<?php foreach ($stok_keluar as $s): ?>
<tr>
    <td><?= $s['nama_barang'] ?></td>
    <td><?= $s['jumlah'] ?></td>
    <td><?= $s['tanggal'] ?></td>
</tr>
<?php endforeach ?>
</table>

<?= $this->endSection() ?>