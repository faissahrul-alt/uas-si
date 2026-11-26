
<?php
include_once(__DIR__ . "/../config.php");

if (isset($_POST['simpan'])) {

    // Waktu dicatat otomatis saat proses penyimpanan
    $tanggal_masuk = date('Y-m-d H:i:s');

    $keterangan = trim($_POST['keterangan']);

    $id_produk = $_POST['id_produk'];
    $jumlah = $_POST['jumlah'];
    $harga_beli = $_POST['harga_beli'];

    if (
        empty($tanggal_masuk) ||
        !is_array($id_produk) ||
        count($id_produk) == 0 ||
        count($id_produk) != count($jumlah) ||
        count($id_produk) != count($harga_beli)
    ) {
        die("Data barang masuk tidak lengkap.");
    }

    // ID karyawan sementara menggunakan id_user 1
    $id_user = 1;

    mysqli_begin_transaction($conn);

    try {

        $query_masuk = "INSERT INTO barang_masuk
                        (id_user, tanggal_masuk, keterangan)
                        VALUES (?, ?, ?)";

        $stmt_masuk = mysqli_prepare($conn, $query_masuk);

        if (!$stmt_masuk) {
            throw new Exception(mysqli_error($conn));
        }

        mysqli_stmt_bind_param(
            $stmt_masuk,
            "iss",
            $id_user,
            $tanggal_masuk,
            $keterangan
        );

        if (!mysqli_stmt_execute($stmt_masuk)) {
            throw new Exception(mysqli_stmt_error($stmt_masuk));
        }

        $id_masuk = mysqli_insert_id($conn);

        $query_detail = "INSERT INTO detail_barang_masuk
                         (id_masuk, id_produk, jumlah, harga_beli)
                         VALUES (?, ?, ?, ?)";

        $stmt_detail = mysqli_prepare($conn, $query_detail);

        if (!$stmt_detail) {
            throw new Exception(mysqli_error($conn));
        }

        $query_stok = "UPDATE produk
                       SET stok = stok + ?
                       WHERE id_produk = ?
                       AND status_produk = 1";

        $stmt_stok = mysqli_prepare($conn, $query_stok);

        if (!$stmt_stok) {
            throw new Exception(mysqli_error($conn));
        }

        foreach ($id_produk as $i => $produk) {

            $produk = (int) $produk;
            $qty = (int) $jumlah[$i];
            $harga = (float) $harga_beli[$i];

            if ($produk <= 0 || $qty <= 0 || $harga < 0) {
                throw new Exception("Data produk tidak valid.");
            }

            mysqli_stmt_bind_param(
                $stmt_detail,
                "iiid",
                $id_masuk,
                $produk,
                $qty,
                $harga
            );

            if (!mysqli_stmt_execute($stmt_detail)) {
                throw new Exception(mysqli_stmt_error($stmt_detail));
            }

            mysqli_stmt_bind_param(
                $stmt_stok,
                "ii",
                $qty,
                $produk
            );

            if (!mysqli_stmt_execute($stmt_stok)) {
                throw new Exception(mysqli_stmt_error($stmt_stok));
            }

            if (mysqli_stmt_affected_rows($stmt_stok) != 1) {
                throw new Exception("Produk tidak ditemukan atau tidak aktif.");
            }
        }

        mysqli_commit($conn);

        header("Location: ../index.php?page=mutasi");
        exit;

    } catch (Exception $e) {

        mysqli_rollback($conn);

        die("Gagal menyimpan barang masuk: " . $e->getMessage());
    }

} else {
    header("Location: ../index.php?page=mutasi");
    exit;
}
?>
