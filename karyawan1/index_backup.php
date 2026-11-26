
<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Kuliner</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <div class="container">
        <?php include 'includes/sidebar.php'; ?>

        <main class="content">
            <?php
            if ($page == 'dashboard') {
    include 'dashboard.php';
    } elseif ($page == 'produk') {
        include 'karyawan/produk_persediaan.php';
    } elseif ($page == 'tambah_produk') {
        include 'karyawan/tambah_produk.php';
    } elseif ($page == 'edit_produk') {
        include 'karyawan/edit_produk.php';
    } elseif ($page == 'mutasi') {
        include 'karyawan/barang_keluar_masuk.php';
    } elseif ($page == 'barang_masuk') {
        include 'karyawan/barang_masuk.php';
    } elseif ($page == 'barang_keluar') {
        include 'karyawan/barang_keluar.php';
    } elseif ($page == 'penjualan') {
        include 'karyawan/penjualan.php';
    } elseif ($page == 'transaksi_baru') {
        include 'karyawan/transaksi_baru.php';
    } elseif ($page == 'riwayat_penjualan') {
        include 'karyawan/riwayat_penjualan.php';
    } elseif ($page == 'laporan_penjualan') {
        include 'karyawan/laporan_penjualan.php';
    } elseif ($page == 'detail_penjualan') {
        include 'karyawan/detail_penjualan.php';
        } else {
            include 'dashboard.php';
            }
            ?>
        </main>
      </div>


<script>
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');

    // Setiap halaman dibuka, sidebar langsung tersembunyi
    sidebar.classList.add('sidebar-hidden');

    menuToggle.addEventListener('click', function () {
        sidebar.classList.toggle('sidebar-hidden');
    });
</script>


</body>
</html>