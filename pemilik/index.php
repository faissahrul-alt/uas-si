<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Cek login pemilik
if (!isset($_SESSION['pemilik'])) {
    header("Location: ../index.php");
    exit;
}

date_default_timezone_set("Asia/Jakarta");

// Koneksi database
require_once __DIR__ . '/../config.php';
$db = new Database();

// Ambil data pemilik dari database
$idUser = $_SESSION['id_user'] ?? 0;
$dataNavbar = $db->get('users', ['id_user' => $idUser]);

$namaNavbar = $dataNavbar['nama'] ?? 'Pemilik';
$usernameNavbar = $dataNavbar['user'] ?? '';

$fotoNavbar = !empty($dataNavbar['foto_profil'])
    ? '../uploads/profil/' . $dataNavbar['foto_profil']
    : '../assest/img/user2-160x160.jpg';

// Halaman aktif
$p = $_GET['page'] ?? 'dashboard';
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Pemilik | Mirasa Putra</title>

    <meta name="color-scheme" content="light dark">
    <meta name="theme-color" content="#172B4D">

    <!-- Font Lora -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- OverlayScrollbars -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="../assest/css/adminlte.css">

    <style>
        /* Animasi sidebar lebih halus */
        .app-sidebar {
            transition: margin-left 0.5s ease-in-out,
                transform 0.5s ease-in-out !important;
        }

        /* Animasi konten mengikuti sidebar */
        .app-main,
        .app-footer,
        .app-header {
            transition: margin-left 0.5s ease-in-out,
                width 0.5s ease-in-out !important;
        }
        /* FONT */
        body,
        .app-wrapper,
        .app-main,
        .app-header,
        .app-sidebar,
        .app-footer,
        .dropdown-menu {
            font-family: 'Lora', serif;
        }

        /* BRAND */
        .brand-text {
            font-weight: 700 !important;
            letter-spacing: 0.5px;
        }

        .sidebar-brand .brand-link {
            justify-content: center;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }

        /* SIDEBAR NAVY */
        .app-sidebar {
            background-color: #172B4D !important;
            color: #ffffff !important;
        }

        .app-sidebar .sidebar-brand {
            background-color: #172B4D !important;
        }

        .app-sidebar .brand-link {
            color: #ffffff !important;
        }

        .app-sidebar .nav-link {
            color: #dce6f5 !important;
            border-radius: 8px;
            margin: 3px 10px;
            transition: all 0.2s ease;
        }

        .app-sidebar .nav-link:hover {
            background-color: #2589D8 !important;
            color: #ffffff !important;
        }

        .app-sidebar .nav-link.active {
            background-color: #2589D8 !important;
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }

        .app-sidebar .nav-icon {
            color: inherit !important;
        }

        /* NAVBAR ATAS */
        .app-header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e5eaf0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.04);
        }

        .app-header .nav-link {
            color: #172B4D !important;
        }

        .app-header .nav-link:hover {
            color: #2589D8 !important;
        }

        /* TOMBOL GARIS TIGA */
        .app-header [data-lte-toggle="sidebar"] {
            font-size: 22px;
            padding-left: 12px;
            padding-right: 12px;
        }

        /* DROPDOWN PROFIL */
        .user-header p {
            margin-bottom: 0;
            line-height: 1.7;
        }

        .user-header small {
            display: block;
            margin-top: 5px;
        }

        .user-footer {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 12px;
        }

        .user-footer a {
            flex: 1;
            text-align: center;
        }

        /* LOGO */
        .brand-image {
            object-fit: cover;
            border-radius: 50%;
        }

        /* FOOTER */
        .app-footer {
            background-color: #ffffff;
        }

        /* DARK MODE */
        [data-bs-theme="dark"] .app-header,
        [data-bs-theme="dark"] .app-footer {
            background-color: #212529 !important;
            border-color: #343a40;
        }

        [data-bs-theme="dark"] .app-header .nav-link {
            color: #ffffff !important;
        }
        /* Animasi sidebar saat menutup */
        .app-sidebar {
            transition: margin-left 0.7s ease-in-out,
                transform 0.7s ease-in-out,
                width 0.7s ease-in-out !important;
        }
        /* Animasi konten mengikuti sidebar */
        .app-main,
        .app-footer {
            transition: margin-left 0.7s ease-in-out !important;
        }
    </style>

    <!-- Pengaturan tema AdminLTE -->
    <script>
        (() => {
            'use strict';

            const root = document.documentElement;
            const STORAGE_KEY = 'lte-theme';

            let stored = null;

            try {
                stored = localStorage.getItem(STORAGE_KEY);
            } catch (e) {}

            const authored = root.getAttribute('data-bs-theme');
            let resolved = 'light';

            if (stored === 'dark' || stored === 'light') {
                resolved = stored;
            } else if (authored === 'dark' || authored === 'light') {
                resolved = authored;
            } else if (
                window.matchMedia &&
                window.matchMedia('(prefers-color-scheme: dark)').matches
            ) {
                resolved = 'dark';
            }

            root.setAttribute('data-bs-theme', resolved);
            root.style.colorScheme = resolved;
        })();
    </script>
    <script>
    // Ingat kondisi sidebar saat halaman dibuka
    (function () {
        try {
            const sidebarOpen = localStorage.getItem('mirasa-sidebar');

            if (sidebarOpen === 'open') {
                document.body?.classList.remove('sidebar-collapse');
            }
        } catch (e) {}
    })();
</script>

</head>

<body class="layout-fixed sidebar-expand-lg sidebar-collapse bg-body-tertiary">

<div class="app-wrapper">

    <!-- HEADER -->
    <nav class="app-header navbar navbar-expand bg-body">

        <div class="container-fluid">

            <ul class="navbar-nav">

                <!-- TOMBOL SIDEBAR -->
                <li class="nav-item">
                    <a class="nav-link"
                       data-lte-toggle="sidebar"
                       href="#"
                       role="button"
                       aria-label="Buka atau tutup menu">

                        <i class="bi bi-list"></i>

                    </a>
                </li>

                <li class="nav-item d-none d-md-block">
                    <a href="./index.php" class="nav-link">
                        Dashboard
                    </a>
                </li>

            </ul>

            <ul class="navbar-nav ms-auto">

                <!-- PILIH TEMA -->
                <li class="nav-item dropdown">

                    <a class="nav-link"
                       href="#"
                       id="bd-theme"
                       data-bs-toggle="dropdown">

                        <i class="bi bi-circle-half"></i>

                    </a>

                    <ul class="dropdown-menu dropdown-menu-end"
                        aria-labelledby="bd-theme">

                        <li>
                            <button type="button"
                                class="dropdown-item"
                                data-bs-theme-value="light">
                                <i class="bi bi-sun-fill me-2"></i>
                                Light
                            </button>
                        </li>

                        <li>
                            <button type="button"
                                class="dropdown-item"
                                data-bs-theme-value="dark">
                                <i class="bi bi-moon-fill me-2"></i>
                                Dark
                            </button>
                        </li>

                        <li>
                            <button type="button"
                                class="dropdown-item"
                                data-bs-theme-value="auto">
                                <i class="bi bi-circle-half me-2"></i>
                                Auto
                            </button>
                        </li>

                    </ul>

                </li>

                <!-- DROPDOWN PROFIL -->
                <li class="nav-item dropdown user-menu">

                    <a href="#"
                       class="nav-link dropdown-toggle"
                       data-bs-toggle="dropdown">

                        <img
                            src="<?= htmlspecialchars($fotoNavbar) ?>"
                            class="user-image rounded-circle shadow"
                            alt="Foto Pemilik">

                        <span class="d-none d-md-inline">
                            <?= htmlspecialchars($namaNavbar) ?>
                        </span>

                    </a>

                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">

                        <li class="user-header text-bg-primary">

                            <img
                                src="<?= htmlspecialchars($fotoNavbar) ?>"
                                class="rounded-circle shadow"
                                alt="Foto Pemilik">

                            <p>
                                <?= htmlspecialchars($namaNavbar) ?>

                                <small>
                                    @<?= htmlspecialchars($usernameNavbar) ?>
                                </small>

                                <small>
                                    Pemilik Mirasa Putra
                                </small>
                            </p>

                        </li>

                        <li class="user-footer">

                            <a href="index.php?page=profil"
                               class="btn btn-default btn-flat">

                                <i class="bi bi-person-circle me-1"></i>
                                Profil Saya

                            </a>

                            <a href="../logout.php"
                               class="btn btn-default btn-flat">

                                <i class="bi bi-box-arrow-right me-1"></i>
                                Keluar

                            </a>

                        </li>

                    </ul>

                </li>

            </ul>

        </div>

    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar shadow"
           data-bs-theme="dark">

        <!-- LOGO DAN NAMA TOKO -->
        <div class="sidebar-brand">

            <a href="./index.php" class="brand-link">

                <img
                    src="../assest/img/logo-mirasa-putra.jpg"
                    alt="Logo Mirasa Putra"
                    class="brand-image shadow"
                    style="
                        width: 40px;
                        height: 40px;
                        object-fit: cover;
                        border-radius: 50%;
                    ">

                <span class="brand-text fw-bold">
                    Mirasa Putra
                </span>

            </a>

        </div>

        <!-- MENU SIDEBAR -->
        <div class="sidebar-wrapper">

            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    data-accordion="false"
                    id="navigation">

                    <li class="nav-item">

                        <a href="./?page=dashboard"
                           class="nav-link <?= $p == 'dashboard' ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="./?page=karyawan"
                           class="nav-link <?= in_array($p, ['karyawan', 'tambah-karyawan']) ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-people"></i>
                            <p>Data Karyawan</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="./?page=produk"
                           class="nav-link <?= in_array($p, ['produk', 'tambah_produk', 'edit_produk']) ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-box-seam"></i>
                            <p>Data Produk</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="./?page=persediaan"
                           class="nav-link <?= $p == 'persediaan' ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-boxes"></i>
                            <p>Persediaan Barang</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="./?page=barang-masuk"
                           class="nav-link <?= $p == 'barang-masuk' ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-box-arrow-in-down"></i>
                            <p>Barang Masuk</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="./?page=barang-keluar"
                           class="nav-link <?= $p == 'barang-keluar' ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-box-arrow-up"></i>
                            <p>Barang Keluar</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="./?page=penjualan"
                           class="nav-link <?= $p == 'penjualan' ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-cart-check"></i>
                            <p>Penjualan</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="./?page=laporan"
                           class="nav-link <?= $p == 'laporan' ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-file-earmark-bar-graph"></i>
                            <p>Laporan</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="./?page=profil"
                           class="nav-link <?= $p == 'profil' ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-person-circle"></i>
                            <p>Profil Saya</p>

                        </a>

                    </li>

                </ul>

            </nav>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="app-main">

        <div class="app-content-header">

            <div class="container-fluid">

                <div class="row">

                    <div class="col-sm-6">
                        <h3 class="mb-0">
                            Dashboard Pemilik
                        </h3>
                    </div>

                    <div class="col-sm-6">

                        <ol class="breadcrumb float-sm-end">

                            <li class="breadcrumb-item active">
                                Dashboard
                            </li>

                        </ol>

                    </div>

                </div>

            </div>

        </div>

        <!-- ROUTING HALAMAN -->
        <?php
        require_once __DIR__ . '/route.php';
        ?>

    </main>

    <!-- FOOTER -->
    <footer class="app-footer">

        <div class="float-end d-none d-sm-inline">
            Sistem Informasi Mirasa Putra
        </div>

        <strong>
            Copyright &copy; 2026 Mirasa Putra.
        </strong>

        All rights reserved.

    </footer>

</div>

<!-- JAVASCRIPT -->

<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>

<script src="../assest/js/adminlte.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const toggle = document.querySelector(
            '[data-lte-toggle="sidebar"]'
        );

        const body = document.body;

        // Simpan kondisi sidebar setiap kali berubah
        const observer = new MutationObserver(function () {
            try {
                if (body.classList.contains('sidebar-collapse')) {
                    localStorage.setItem('mirasa-sidebar', 'closed');
                } else {
                    localStorage.setItem('mirasa-sidebar', 'open');
                }
            } catch (e) {}
        });

        observer.observe(body, {
            attributes: true,
            attributeFilter: ['class']
        });

    });
</script>

<!-- OverlayScrollbars -->
<script>
    const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';

    const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
    };

    document.addEventListener('DOMContentLoaded', function () {

        const sidebarWrapper = document.querySelector(
            SELECTOR_SIDEBAR_WRAPPER
        );

        const isMobile = window.innerWidth <= 992;

        if (
            sidebarWrapper &&
            window.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
            !isMobile
        ) {

            OverlayScrollbarsGlobal.OverlayScrollbars(
                sidebarWrapper,
                {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                }
            );

        }

    });
</script>

</body>
</html>