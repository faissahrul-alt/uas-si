<?php
include_once(__DIR__ . "/../config.php");

if (isset($_POST['simpan'])) {

    // Waktu dicatat otomatis saat penyimpanan
    $tanggal_keluar = date('Y-m-d H:i:s');

    $alasan = trim($_POST['alasan']);
    $keterangan = trim($_POST['keterangan']);

    $id_produk = $_POST['id_produk'];
    $jumlah = $_POST['jumlah'];

    // Validasi data
    if (
        empty($alasan) ||
        !is_array($id_produk) ||
        count($id_produk) == 0 ||
        count($id_produk) != count($jumlah)
    ) {
        die("Data barang keluar tidak lengkap.");
    }

    // ID karyawan sementara menggunakan id_user 1
    $id_user = 1;

    mysqli_begin_transaction($conn);

    try {

        // Menyimpan data barang keluar
        $query_keluar = "INSERT INTO barang_keluar
                         (id_user, tanggal_keluar, alasan, keterangan)
                         VALUES (?, ?, ?, ?)";

        $stmt_keluar = mysqli_prepare($conn, $query_keluar);

        if (!$stmt_keluar) {
            throw new Exception(mysqli_error($conn));
        }

        mysqli_stmt_bind_param(
            $stmt_keluar,
            "isss",
            $id_user,
            $tanggal_keluar,
            $alasan,
            $keterangan
        );

        if (!mysqli_stmt_execute($stmt_keluar)) {
            throw new Exception(mysqli_stmt_error($stmt_keluar));
        }

        $id_keluar = mysqli_insert_id($conn);

        // Menyimpan detail barang keluar
        $query_detail = "INSERT INTO detail_barang_keluar
                         (id_keluar, id_produk, jumlah)
                         VALUES (?, ?, ?)";

        $stmt_detail = mysqli_prepare($conn, $query_detail);

        if (!$stmt_detail) {
            throw new Exception(mysqli_error($conn));
        }

        // Mengurangi stok produk
        $query_stok = "UPDATE produk
                       SET stok = stok - ?
                       WHERE id_produk = ?
                       AND status_produk = 1
                       AND stok >= ?";

        $stmt_stok = mysqli_prepare($conn, $query_stok);

        if (!$stmt_stok) {
            throw new Exception(mysqli_error($conn));
        }

        foreach ($id_produk as $i => $produk) {

            $produk = (int) $produk;
            $qty = (int) $jumlah[$i];

            if ($produk <= 0 || $qty <= 0) {
                throw new Exception("Data produk atau jumlah tidak valid.");
            }

            // Menyimpan detail
            mysqli_stmt_bind_param(
                $stmt_detail,
                "iii",
                $id_keluar,
                $produk,
                $qty
            );

            if (!mysqli_stmt_execute($stmt_detail)) {
                throw new Exception(mysqli_stmt_error($stmt_detail));
            }

            // Mengurangi stok dengan validasi stok tersedia
            mysqli_stmt_bind_param(
                $stmt_stok,
                "iii",
                $qty,
                $produk,
                $qty
            );

            if (!mysqli_stmt_execute($stmt_stok)) {
                throw new Exception(mysqli_stmt_error($stmt_stok));
            }

            if (mysqli_stmt_affected_rows($stmt_stok) != 1) {
                throw new Exception(
                    "Stok tidak cukup, produk tidak aktif, atau produk tidak ditemukan."
                );
            }
        }

        // Jika semua berhasil
        mysqli_commit($conn);

        header("Location: ../index.php?page=mutasi");
        exit;

    } catch (Exception $e) {

        mysqli_rollback($conn);

        die("Gagal menyimpan barang keluar: " . $e->getMessage());
    }

} else {

    header("Location: ../index.php?page=mutasi");
    exit;
}
?>