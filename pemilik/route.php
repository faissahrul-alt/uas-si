
<?php

$p = $_GET['page'] ?? 'dashboard';

switch ($p) {

    case 'dashboard':
        require_once 'dasbord.php';
        break;

    case 'karyawan':
        require_once 'datakaryawan.php';
        break;

    case 'tambah-karyawan':
        require_once 'tambah-karyawan.php';
        break;

    case 'produk':
        require_once 'dataproduk.php';
        break;

    case 'tambah_produk':
        require_once 'form_produk.php';
        break;

    case 'edit_produk':
        require_once 'form_produk.php';
        break;

    case 'persediaan':
        require_once __DIR__ . '/persediaan.php';
        break;

    case 'barang-masuk':
        require_once __DIR__ . '/barang_masuk.php';
        break;

    case 'barang-keluar':
        require_once __DIR__ . '/barang_keluar.php';
        break;
    case 'penjualan':
        require_once __DIR__ . '/penjualan.php';
        break;
    case 'laporan':
        require_once __DIR__ . '/laporan.php';
        break;
    case 'profil':
        require_once __DIR__ . '/profil.php';
        break;
    case 'form-profil':
        require_once 'form_profil.php';
        break;
    case 'ubah-username':
        require_once __DIR__ . '/ubah_username.php';
        break;
    case 'ganti-password':
        require_once __DIR__ . '/ganti_password.php';
        break;
    default:
        require_once 'dasbord.php';
        break;
}
?>