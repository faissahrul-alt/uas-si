
<?php
include_once __DIR__ . "/config.php";

// Menghitung total produk
$query_produk = mysqli_query($conn, "
    SELECT COUNT(*) AS total FROM produk
");
$total_produk = mysqli_fetch_assoc($query_produk)['total'] ?? 0;

// Menghitung stok keseluruhan
$query_stok = mysqli_query($conn, "
    SELECT COALESCE(SUM(stok), 0) AS total FROM produk
");
$total_stok = mysqli_fetch_assoc($query_stok)['total'] ?? 0;

// Menghitung produk dengan stok menipis
$query_menipis = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM produk
    WHERE stok <= stok_minimum
");
$stok_menipis = mysqli_fetch_assoc($query_menipis)['total'] ?? 0;

// Menghitung transaksi hari ini
$query_penjualan = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM penjualan
    WHERE DATE(tanggal_penjualan) = CURDATE()
");
$total_penjualan = mysqli_fetch_assoc($query_penjualan)['total'] ?? 0;
?>

<div class="container-fluid">

    <!-- JUDUL -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold mb-1">Dashboard</h3>
            <p class="text-secondary">
                Selamat datang di halaman karyawan Toko Mirasa Putra.
            </p>
        </div>
    </div>

    <!-- KARTU STATISTIK -->
    <div class="row">

        <div class="col-lg-3 col-md-6 col-12">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3><?= number_format($total_produk) ?></h3>
                    <p>Total Produk</p>
                </div>
                <div class="small-box-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
                <a href="index.php?page=produk" class="small-box-footer">
                    Lihat produk <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3><?= number_format($total_stok) ?></h3>
                    <p>Total Stok Barang</p>
                </div>
                <div class="small-box-icon">
                    <i class="bi bi-archive"></i>
                </div>
                <a href="index.php?page=produk" class="small-box-footer">
                    Lihat persediaan <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3><?= number_format($stok_menipis) ?></h3>
                    <p>Stok Menipis</p>
                </div>
                <div class="small-box-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <a href="index.php?page=produk" class="small-box-footer">
                    Periksa stok <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12">
            <div class="small-box text-bg-danger">
                <div class="inner">
                    <h3><?= number_format($total_penjualan) ?></h3>
                    <p>Transaksi Hari Ini</p>
                </div>
                <div class="small-box-icon">
                    <i class="bi bi-cart-check"></i>
                </div>
                <a href="index.php?page=penjualan" class="small-box-footer">
                    Lihat penjualan <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

    </div>

    <!-- MENU UTAMA -->
    <div class="row mt-3 mb-3">
        <div class="col-12">
            <h4 class="fw-bold">Menu Utama</h4>
            <p class="text-secondary">
                Pilih menu untuk mengelola aktivitas toko.
            </p>
        </div>

        <div class="col-md-4 col-12 mb-3">
            <a href="index.php?page=produk"
               class="card text-decoration-none shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-box-seam fs-1 text-success"></i>
                    <h5 class="fw-bold mt-3 text-dark">Produk & Persediaan</h5>
                    <p class="text-secondary mb-0">
                        Mengelola data produk dan jumlah stok.
                    </p>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-12 mb-3">
            <a href="index.php?page=mutasi"
               class="card text-decoration-none shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-arrow-left-right fs-1 text-primary"></i>
                    <h5 class="fw-bold mt-3 text-dark">Mutasi Stok</h5>
                    <p class="text-secondary mb-0">
                        Mencatat barang masuk dan barang keluar.
                    </p>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-12 mb-3">
            <a href="index.php?page=penjualan"
               class="card text-decoration-none shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-cart3 fs-1 text-warning"></i>
                    <h5 class="fw-bold mt-3 text-dark">Penjualan</h5>
                    <p class="text-secondary mb-0">
                        Mengelola transaksi dan laporan penjualan.
                    </p>
                </div>
            </a>
        </div>
    </div>

</div>
