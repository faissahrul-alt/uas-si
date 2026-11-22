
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

// Nama pengguna
$namaPemilik = $_SESSION['nama'] ?? 'Pemilik';
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Pemilik | SEMBAKOMART</title>

    <script>
        (() => {
            'use strict';
            const root = document.documentElement;

            if (root.getAttribute('data-lte-color-mode') === 'off') {
                return;
            }

            const STORAGE_KEY = 'lte-theme';
            let stored = null;

            try {
                stored = localStorage.getItem(STORAGE_KEY);
            } catch {}

            const authored = root.getAttribute('data-bs-theme');
            let resolved = 'light';

            if (stored === 'dark' || stored === 'light') {
                resolved = stored;
            } else if (authored === 'dark' || authored === 'light') {
                resolved = authored;
            } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
                resolved = 'dark';
            }

            root.setAttribute('data-bs-theme', resolved);
            root.style.colorScheme = resolved;

            if (resolved !== authored) {
                root.setAttribute('data-lte-theme-resolved', '');
            }
        })();
    </script>

    <meta name="color-scheme" content="light dark">
    <meta name="theme-color" content="#528e53">

    <link rel="preload" href="../assest/css/adminlte.css" as="style">

    <!-- Font -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
    >

    <!-- OverlayScrollbars -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
    >

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    >

    <!-- AdminLTE -->
    <link rel="stylesheet" href="../assest/css/adminlte.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- HEADER -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link"
                       data-lte-toggle="sidebar"
                       href="#"
                       role="button">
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

                <!-- Mode warna -->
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

                <!-- Profil pengguna -->
                <li class="nav-item dropdown user-menu">
                    <a href="#"
                       class="nav-link dropdown-toggle"
                       data-bs-toggle="dropdown">

                        <img
                            src="../assest/img/user2-160x160.jpg"
                            class="user-image rounded-circle shadow"
                            alt="Foto Pemilik"
                        >

                        <span class="d-none d-md-inline">
                            <?= htmlspecialchars($namaPemilik) ?>
                        </span>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">

                        <li class="user-header text-bg-primary">
                            <img
                                src="../assest/img/user2-160x160.jpg"
                                class="rounded-circle shadow"
                                alt="Foto Pemilik"
                            >

                            <p>
                                <?= htmlspecialchars($namaPemilik) ?>
                                <small>Pemilik SEMBAKOMART</small>
                            </p>
                        </li>

                        <li class="user-footer">
                            <a href="./?page=profil"
                               class="btn btn-outline-secondary">
                                Profil Saya
                            </a>

                            <a href="../logout.php"
                               class="btn btn-outline-danger float-end">
                                Keluar
                            </a>
                        </li>

                    </ul>
                </li>

            </ul>
        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar bg-body-secondary shadow"
           data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="./index.php" class="brand-link">

                <img
                    src="../assest/img/AdminLTELogo.png"
                    alt="Logo"
                    class="brand-image opacity-75 shadow"
                >

                <span class="brand-text fw-light">
                    SEMBAKOMART
                </span>

            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    data-accordion="false"
                    id="navigation">

                    <!-- DASHBOARD -->
                    <li class="nav-item">
                        <a href="./index.php"
                           class="nav-link active">

                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>

                        </a>
                    </li>

                    <li class="nav-header">
                        MANAJEMEN DATA
                    </li>

                    <!-- KARYAWAN -->
                    <li class="nav-item">
                        <a href="./?page=karyawan" class="nav-link">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Data Karyawan</p>
                        </a>
                    </li>

                    <!-- KATEGORI -->
                    <li class="nav-item">
                        <a href="./?page=kategori" class="nav-link">
                            <i class="nav-icon bi bi-tags"></i>
                            <p>Data Kategori</p>
                        </a>
                    </li>

                    <!-- PRODUK -->
                    <li class="nav-item">
                        <a href="./?page=produk" class="nav-link">
                            <i class="nav-icon bi bi-box-seam"></i>
                            <p>Data Produk</p>
                        </a>
                    </li>

                    <li class="nav-header">
                        PERSEDIAAN BARANG
                    </li>

                    <!-- PERSEDIAAN -->
                    <li class="nav-item">
                        <a href="./?page=persediaan" class="nav-link">
                            <i class="nav-icon bi bi-boxes"></i>
                            <p>Persediaan Barang</p>
                        </a>
                    </li>

                    <!-- BARANG MASUK -->
                    <li class="nav-item">
                        <a href="./?page=barang-masuk" class="nav-link">
                            <i class="nav-icon bi bi-box-arrow-in-down"></i>
                            <p>Barang Masuk</p>
                        </a>
                    </li>

                    <!-- BARANG KELUAR -->
                    <li class="nav-item">
                        <a href="./?page=barang-keluar" class="nav-link">
                            <i class="nav-icon bi bi-box-arrow-up"></i>
                            <p>Barang Keluar</p>
                        </a>
                    </li>

                    <li class="nav-header">
                        TRANSAKSI
                    </li>

                    <!-- PENJUALAN -->
                    <li class="nav-item">
                        <a href="./?page=penjualan" class="nav-link">
                            <i class="nav-icon bi bi-cart-check"></i>
                            <p>Penjualan</p>
                        </a>
                    </li>

                    <li class="nav-header">
                        LAPORAN
                    </li>

                    <!-- LAPORAN -->
                    <li class="nav-item">
                        <a href="./?page=laporan" class="nav-link">
                            <i class="nav-icon bi bi-file-earmark-bar-graph"></i>
                            <p>Laporan</p>
                        </a>
                    </li>

                    <li class="nav-header">
                        PENGATURAN
                    </li>

                    <!-- PROFIL -->
                    <li class="nav-item">
                        <a href="./?page=profil" class="nav-link">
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
                        <h3 class="mb-0">Dashboard Pemilik</h3>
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

  <?php
  require_once 'route.php';
  ?>

    </main>

    <!-- FOOTER -->
    <footer class="app-footer">

        <div class="float-end d-none d-sm-inline">
            Sistem Informasi SembakoMart
        </div>

        <strong>
            Copyright &copy; 2026 SEMBAKOMART.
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
            globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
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
