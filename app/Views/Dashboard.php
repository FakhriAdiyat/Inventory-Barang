<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>

<section class="dashboard">

    <h1>Dashboard Inventori</h1>
    <p>Halo <strong><?= session()->get('username'); ?></strong>! Selamat datang 👋</p>

    <div class="dashboard-cards">

        <div class="card">
            <h3>Total Barang</h3>
            <p><?= $totalBarang ?? 0; ?></p>
        </div>

        <div class="card">
            <h3>Stok Menipis</h3>
            <p><?= $stokMenipis ?? 0; ?></p>
        </div>

    </div>

    <a href="<?= base_url('barang') ?>" class="btn-kelolabarang">Kelola Barang</a>

</section>

<?= $this->endSection(); ?>
