<?php
include_once __DIR__ . "/../config.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: ../index.php?page=penjualan");
    exit;
}

$id_user = 1; // sementara, sebelum login dibuat
$metode = $_POST['metode_pembayaran'] ?? '';
$id_produk = $_POST['id_produk'] ?? [];
$jumlah = $_POST['jumlah'] ?? [];

$metode_valid = ['Tunai', 'QRIS', 'Transfer'];

if (!in_array($metode, $metode_valid)) {
    die("Metode pembayaran tidak valid.");
}

if (empty($id_produk) || empty($jumlah) || count($id_produk) != count($jumlah)) {
    die("Data transaksi tidak lengkap.");
}

mysqli_begin_transaction($conn);

try {
    $data_transaksi = [];
    $total_harga = 0;

    // Memeriksa produk dan jumlah
    foreach ($id_produk as $i => $id) {

        $id = (int) $id;
        $qty = (int) $jumlah[$i];

        if ($id <= 0 || $qty <= 0) {
            throw new Exception("Produk atau jumlah tidak valid.");
        }

        // Mengambil data produk dan mengunci stok
        $stmt = mysqli_prepare($conn,
            "SELECT nama_produk, harga, stok, status_produk
             FROM produk
             WHERE id_produk = ?
             FOR UPDATE"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $produk = mysqli_fetch_assoc($hasil);

        if (!$produk) {
            throw new Exception("Produk tidak ditemukan.");
        }

        if ($produk['status_produk'] != 1) {
            throw new Exception("Produk sudah tidak aktif.");
        }

        if ($produk['stok'] < $qty) {
            throw new Exception(
                "Stok {$produk['nama_produk']} tidak mencukupi."
            );
        }

        $subtotal = $produk['harga'] * $qty;
        $total_harga += $subtotal;

        $data_transaksi[] = [
            'id_produk' => $id,
            'jumlah' => $qty,
            'harga' => $produk['harga'],
            'subtotal' => $subtotal
        ];
    }

    // Menyimpan transaksi utama
    $stmt = mysqli_prepare($conn,
        "INSERT INTO penjualan
        (id_user, tanggal_penjualan, total_harga, metode_pembayaran)
        VALUES (?, NOW(), ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ids",
        $id_user,
        $total_harga,
        $metode
    );

    mysqli_stmt_execute($stmt);

    $id_penjualan = mysqli_insert_id($conn);

    // Menyimpan detail transaksi dan mengurangi stok
    foreach ($data_transaksi as $item) {

        $stmt_detail = mysqli_prepare($conn,
            "INSERT INTO detail_penjualan
            (id_penjualan, id_produk, jumlah, harga_satuan, subtotal)
            VALUES (?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt_detail,
            "iiidd",
            $id_penjualan,
            $item['id_produk'],
            $item['jumlah'],
            $item['harga'],
            $item['subtotal']
        );

        mysqli_stmt_execute($stmt_detail);

        // Mengurangi stok produk
        $stmt_stok = mysqli_prepare($conn,
            "UPDATE produk
             SET stok = stok - ?
             WHERE id_produk = ? AND stok >= ?"
        );

        mysqli_stmt_bind_param(
            $stmt_stok,
            "iii",
            $item['jumlah'],
            $item['id_produk'],
            $item['jumlah']
        );

mysqli_stmt_execute($stmt_stok);

if (mysqli_stmt_affected_rows($stmt_stok) != 1) {
    throw new Exception("Gagal memperbarui stok produk.");

        }
    }

    mysqli_commit($conn);

    header("Location: ../index.php?page=penjualan");
    exit;

} catch (Throwable $e) {

    mysqli_rollback($conn);

    die("Transaksi gagal: " . $e->getMessage());
}
?>