
<?php

// Menghitung jumlah seluruh data
$jumlahKaryawan = $db->countWhere('karyawan', []);
$jumlahProduk = $db->countWhere('produk', []);
$jumlahKategori = $db->countWhere('kategori', []);
$jumlahBarangMasuk = $db->countWhere('barang_masuk', []);
$jumlahBarangKeluar = $db->countWhere('barang_keluar', []);
$jumlahPenjualan = $db->countWhere('penjualan', []);

?>

<div class="app-content">
    <div class="container-fluid">

        <div class="row mb-3">
            <div class="col-12">
                <h3>Dashboard Pemilik</h3>
                <p>Selamat datang di halaman dashboard pemilik SembakoMart.</p>
            </div>
        </div>

        <div class="row">

            <!-- Jumlah Karyawan -->
            <div class="col-lg-4 col-md-6 col-12 mb-3">
                <div class="small-box text-bg-primary">
                    <div class="inner">
                        <h3><?= $jumlahKaryawan ?></h3>
                        <p>Jumlah Karyawan</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>

            <!-- Jumlah Produk -->
            <div class="col-lg-4 col-md-6 col-12 mb-3">
                <div class="small-box text-bg-success">
                    <div class="inner">
                        <h3><?= $jumlahProduk ?></h3>
                        <p>Jumlah Produk</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>

            <!-- Jumlah Kategori -->
            <div class="col-lg-4 col-md-6 col-12 mb-3">
                <div class="small-box text-bg-warning">
                    <div class="inner">
                        <h3><?= $jumlahKategori ?></h3>
                        <p>Jumlah Kategori</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-tags"></i>
                    </div>
                </div>
            </div>

            <!-- Barang Keluar -->
            <div class="col-lg-4 col-md-6 col-12 mb-3">
                <div class="small-box text-bg-danger">
                    <div class="inner">
                        <h3><?= $jumlahBarangKeluar ?></h3>
                        <p>Transaksi Barang Keluar</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-box-arrow-up"></i>
                    </div>
                </div>
            </div>

            <!-- Barang Masuk -->
            <div class="col-lg-4 col-md-6 col-12 mb-3">
                <div class="small-box text-bg-info">
                    <div class="inner">
                        <h3><?= $jumlahBarangMasuk ?></h3>
                        <p>Transaksi Barang Masuk</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-box-arrow-in-down"></i>
                    </div>
                </div>
            </div>

            <!-- Penjualan -->
            <div class="col-lg-4 col-md-6 col-12 mb-3">
                <div class="small-box text-bg-secondary">
                    <div class="inner">
                        <h3><?= $jumlahPenjualan ?></h3>
                        <p>Jumlah Penjualan</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-cart-check"></i>
                    </div>
                </div>
            </div>

        </div>

        <!-- Informasi -->
        <div class="card mt-3">
            <div class="card-body">
                <h5>Dashboard Pemilik SembakoMart</h5>
                <p class="mb-0">
                    Halaman ini digunakan untuk melihat ringkasan data
                    karyawan, produk, kategori, barang masuk, barang keluar,
                    dan penjualan.
                </p>
            </div>
        </div>

    </div>
</div>
