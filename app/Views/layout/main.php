<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'inventory' ?></title>

    


    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="<?= base_url('js/navbar.js'); ?>"></script>

    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>
    
    <!-- Global CSS -->
    <link rel="stylesheet" href="<?= base_url('css/styles.css'); ?>">

</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="#" class="navbar-logo">Inventory</a>

        <div class="navbar-nav">
        <a href="<?= base_url('dashboard') ?>">Dashboard</a>
        <a href="<?= base_url('barang') ?>">Data Barang</a>
        <a href="<?= base_url('kategori') ?>">Kategori</a>
        <a href="<?= base_url('stok/masuk') ?>">Stok Masuk</a>
        <a href="<?= base_url('stok/keluar') ?>">Stok Keluar</a>
        <a href="<?= base_url('supplier') ?>">Supplier</a>
        <a href="<?= base_url('laporan') ?>">Laporan</a>
    </div>

        <div class="navbar-extra">
            <!-- <a href="#" id="search-button"><i data-feather="search"></i></a> -->
            <a href="#" id="navbar-menu"><i data-feather="menu"></i></a>
        </div>
    </nav>

    <!-- MAIN CONTENT HALAMAN -->
    <?= $this->renderSection('content'); ?>

    <!-- Footer -->
    <footer>
        <p>© 2025 Amezora Store | All Rights Reserved</p>
    </footer>

    <script>
      feather.replace();
    </script>

    <script src="<?= base_url('js/script.js'); ?>"></script>
</body>
</html>
