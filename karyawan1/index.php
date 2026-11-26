
<?php
$page = $_GET['page'] ?? 'dashboard';

$halaman = [
    'dashboard' => 'dashboard.php',
    'produk' => 'karyawan/produk_persediaan.php',
    'tambah_produk' => 'karyawan/tambah_produk.php',
    'edit_produk' => 'karyawan/edit_produk.php',
    'mutasi' => 'karyawan/barang_keluar_masuk.php',
    'barang_masuk' => 'karyawan/barang_masuk.php',
    'barang_keluar' => 'karyawan/barang_keluar.php',
    'penjualan' => 'karyawan/penjualan.php',
    'transaksi_baru' => 'karyawan/transaksi_baru.php',
    'riwayat_penjualan' => 'karyawan/riwayat_penjualan.php',
    'laporan_penjualan' => 'karyawan/laporan_penjualan.php',
    'detail_penjualan' => 'karyawan/detail_penjualan.php'

];


$file = $halaman[$page] ?? 'dashboard.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Toko Mirasa Putra</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <!-- OverlayScrollbars -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.0/styles/overlayscrollbars.min.css">

    <!-- AdminLTE 4 -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.2/dist/css/adminlte.min.css">

    <!-- CSS Khusus Toko Mirasa Putra -->
    <link rel="stylesheet"
        href="assets/css/style.css?v=2">

</head>

<body class="sidebar-expand-lg sidebar-collapse" data-bs-theme="light">

<div class="app-wrapper">

    <!-- HEADER -->
    <nav class="app-header navbar navbar-expand bg-white shadow-sm">

        <div class="container-fluid">

            <ul class="navbar-nav align-items-center">

                <li class="nav-item">
                    <a class="nav-link"
                       data-lte-toggle="sidebar"
                       href="#"
                       role="button"
                       aria-label="Buka atau tutup menu">

                        <i class="bi bi-list fs-4"></i>

                    </a>
                </li>

                <li class="nav-item">
                    <span class="fw-bold text-success fs-5">
                        Toko Mirasa Putra
                    </span>
                </li>

            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link text-secondary">
                        <i class="bi bi-person-circle me-1"></i>
                        Karyawan
                    </span>
                </li>
            </ul>

        </div>

    </nav>


    <!-- SIDEBAR -->
    <aside class="app-sidebar shadow-sm" data-bs-theme="light">

        <div class="sidebar-brand">
            <a href="index.php?page=dashboard"
               class="brand-link">

                <span class="brand-image opacity-100">
                    <i class="bi bi-shop text-success fs-4"></i>
                </span>

                <span class="brand-text fw-bold">
                    MIRASA PUTRA
                </span>

            </a>
        </div>

        <div class="sidebar-wrapper">

            <nav class="mt-3">

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu">

                    <li class="nav-header">
                        MENU UTAMA
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=dashboard"
                           class="nav-link <?= $page == 'dashboard' ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>

                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=produk"
                           class="nav-link <?= in_array($page, ['produk', 'tambah_produk', 'edit_produk']) ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-box-seam"></i>
                            <p>Produk & Persediaan</p>

                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=mutasi"
                           class="nav-link <?= in_array($page, ['mutasi', 'barang_masuk', 'barang_keluar']) ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-arrow-left-right"></i>
                            <p>Mutasi Stok</p>

                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=penjualan"
                           class="nav-link <?= in_array($page, ['penjualan', 'transaksi_baru', 'riwayat_penjualan', 'laporan_penjualan', 'detail_penjualan']) ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-cart3"></i>
                            <p>Penjualan</p>

                        </a>
                    </li>

                </ul>

            </nav>

        </div>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="app-main">

        <div class="app-content">

            <div class="container-fluid content-area">

                <?php include $file; ?>

            </div>

        </div>

    </main>


    <!-- FOOTER -->
    <footer class="app-footer">

        <strong>Toko Mirasa Putra</strong>

        <span class="ms-auto">
            Sistem Pengelolaan Toko
        </span>

    </footer>

</div>


<!-- JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.0/browser/overlayscrollbars.browser.es6.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.10.2/dist/js/adminlte.min.js"></script>

</body>
</html>
