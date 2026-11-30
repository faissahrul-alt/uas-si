
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek login karyawan
if (!isset($_SESSION['karyawan'])) {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . '/config.php';

// Ambil foto profil karyawan
$idUser = (int)($_SESSION['id_user'] ?? 0);

$stmtFoto = mysqli_prepare(
    $conn,
    "SELECT foto_profil FROM users WHERE id_user = ? AND role = 'karyawan'"
);

mysqli_stmt_bind_param($stmtFoto, "i", $idUser);
mysqli_stmt_execute($stmtFoto);

$resultFoto = mysqli_stmt_get_result($stmtFoto);
$dataFoto = mysqli_fetch_assoc($resultFoto);

$fotoNavbar = !empty($dataFoto['foto_profil'])
    ? '../uploads/profil/' . rawurlencode($dataFoto['foto_profil'])
    : '../assest/img/user2-160x160.jpg';

// Routing halaman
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
    'detail_penjualan' => 'karyawan/detail_penjualan.php',
    'profil' => 'karyawan/profil.php',
    'edit_profil' => 'karyawan/edit_profil.php',
    'ubah_username' => 'karyawan/ubah_username.php',
    'ganti_password' => 'karyawan/ganti_password.php'
];

$file = $halaman[$page] ?? 'dashboard.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Toko Mirasa Putra</title>

    <!-- Google Font Lora -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <!-- OverlayScrollbars -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.0/styles/overlayscrollbars.min.css">

    <!-- AdminLTE 4 -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.2/dist/css/adminlte.min.css">

    <!-- CSS LANGSUNG DI SINI -->
    <style>
        :root {
            --warna-utama: #172B4D;
            --warna-biru: #2589D8;
            --warna-background: #F4F7FB;
            --warna-putih: #FFFFFF;
            --warna-teks: #26364A;
            --warna-sidebar-teks: #DCE6F5;
        }

        /* FONT DAN DASAR */
        body,
        button,
        input,
        select,
        textarea {
            font-family: 'Lora', serif !important;
            color: var(--warna-teks);
        }

        .app-wrapper {
            background: var(--warna-background);
        }

        /* NAVBAR */
        .app-header {
            background: var(--warna-putih) !important;
            border-bottom: 1px solid #E5EAF1;
        }

        .app-header .nav-link,
        .app-header .fw-bold {
            color: var(--warna-utama);
        }

        .navbar-profile {
            width: 38px;
            height: 38px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #DCE6F5;
        }

        .dropdown-menu {
            border: none;
            border-radius: 10px;
            padding: 8px;
            min-width: 180px;
            box-shadow: 0 5px 20px rgba(23, 43, 77, 0.12);
        }

        .dropdown-item {
            border-radius: 7px;
            padding: 10px 12px;
            font-size: 14px;
        }

        .dropdown-item:hover {
            background: #F0F4FA;
        }

        /* SIDEBAR */
        .app-sidebar,
        .sidebar-brand {
            background: var(--warna-utama) !important;
        }

        .brand-link {
            color: var(--warna-putih) !important;
        }

        .brand-link .bi-shop {
            color: var(--warna-biru) !important;
        }

        .sidebar-menu .nav-header {
            color: #AFC2DD !important;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .sidebar-menu .nav-link {
            color: var(--warna-sidebar-teks) !important;
            border-radius: 8px;
            margin: 3px 10px;
            transition: 0.2s;
        }

        .sidebar-menu .nav-link:hover {
            background: rgba(255, 255, 255, 0.10) !important;
            color: var(--warna-putih) !important;
        }

        .sidebar-menu .nav-link.active {
            background: var(--warna-biru) !important;
            color: var(--warna-putih) !important;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
        }

        .sidebar-menu .nav-icon {
            color: inherit !important;
        }

        .sidebar-menu .nav-treeview {
            padding-left: 8px;
        }

        .sidebar-menu .nav-treeview .nav-link {
            font-size: 13px;
        }

        /* KONTEN */
        .app-main {
            background: var(--warna-background);
        }

        .content-area {
            padding-top: 20px;
            padding-bottom: 25px;
        }

        /* CARD */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(23, 43, 77, 0.06);
        }

        .card-header {
            background: var(--warna-putih);
            border-bottom: 1px solid #EDF0F5;
            border-radius: 12px 12px 0 0 !important;
        }

        .card-title {
            font-weight: 600;
            color: var(--warna-utama);
        }

        /* BUTTON */
        .btn {
            border-radius: 7px;
            font-weight: 500;
        }

        .btn-primary {
            background: var(--warna-biru);
            border-color: var(--warna-biru);
        }

        .btn-primary:hover {
            background: #1875BD;
            border-color: #1875BD;
        }

        /* TABEL */
        .table {
            vertical-align: middle;
        }

        .table thead th {
            background: #F0F4FA;
            color: var(--warna-utama);
            font-weight: 600;
            white-space: nowrap;
        }

        /* FOOTER */
        .app-footer {
            background: var(--warna-putih);
            border-top: 1px solid #E5EAF1;
            color: #64748B;
            font-size: 13px;
        }
    </style>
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
                    <span class="fw-bold fs-5">
                        Toko Mirasa Putra
                    </span>
                </li>
            </ul>

            <!-- MENU AKUN -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link"
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false"
                       title="Menu Akun">

                        <img
                            src="<?= htmlspecialchars($fotoNavbar) ?>?v=<?= time() ?>"
                            alt="Foto Profil"
                            class="navbar-profile">
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li>
                            <a class="dropdown-item" href="index.php?page=profil">
                                <i class="bi bi-person me-2"></i>
                                Profil Saya
                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item text-danger" href="../logout.php">
                                <i class="bi bi-box-arrow-right me-2"></i>
                                Keluar
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>

        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar shadow-sm" data-bs-theme="light">

        <div class="sidebar-brand">
            <a href="index.php?page=dashboard" class="brand-link">
                <span class="brand-image opacity-100">
                    <img src="../assest/img/logo.jfif"
     alt="Logo"
     width="35"
     height="35"
      class="rounded-circle"
     style="object-fit: cover;">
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

                    <li class="nav-header">MENU UTAMA</li>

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

                    <!-- PENJUALAN -->
                    <li class="nav-item <?= in_array($page, ['penjualan', 'transaksi_baru', 'riwayat_penjualan', 'laporan_penjualan', 'detail_penjualan']) ? 'menu-open' : '' ?>">

                        <a href="#"
                           class="nav-link <?= in_array($page, ['penjualan', 'transaksi_baru', 'riwayat_penjualan', 'laporan_penjualan', 'detail_penjualan']) ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-cart3"></i>
                            <p>
                                Penjualan
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="index.php?page=transaksi_baru"
                                   class="nav-link <?= $page == 'transaksi_baru' ? 'active' : '' ?>">
                                    <i class="nav-icon bi bi-plus-circle"></i>
                                    <p>Transaksi Baru</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="index.php?page=riwayat_penjualan"
                                   class="nav-link <?= $page == 'riwayat_penjualan' ? 'active' : '' ?>">
                                    <i class="nav-icon bi bi-clock-history"></i>
                                    <p>Riwayat Penjualan</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="index.php?page=laporan_penjualan"
                                   class="nav-link <?= $page == 'laporan_penjualan' ? 'active' : '' ?>">
                                    <i class="nav-icon bi bi-file-earmark-bar-graph"></i>
                                    <p>Laporan Penjualan</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="index.php?page=detail_penjualan"
                                   class="nav-link <?= $page == 'detail_penjualan' ? 'active' : '' ?>">
                                    <i class="nav-icon bi bi-receipt"></i>
                                    <p>Detail Transaksi</p>
                                </a>
                            </li>

                        </ul>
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
        <span class="ms-auto">Sistem Pengelolaan Toko</span>
    </footer>

</div>

<!-- JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.0/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.10.2/dist/js/adminlte.min.js"></script>

</body>
</html>
