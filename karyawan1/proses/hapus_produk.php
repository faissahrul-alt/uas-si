```php
<?php
include_once(__DIR__ . "/../config.php");

if (isset($_POST['hapus'])) {

    $id_produk = (int) $_POST['id_produk'];

    // Cek riwayat barang masuk
    $masuk = mysqli_query($conn,
        "SELECT COUNT(*) AS total FROM detail_barang_masuk
         WHERE id_produk = $id_produk"
    );
    $data_masuk = mysqli_fetch_assoc($masuk);

    // Cek riwayat barang keluar
    $keluar = mysqli_query($conn,
        "SELECT COUNT(*) AS total FROM detail_barang_keluar
         WHERE id_produk = $id_produk"
    );
    $data_keluar = mysqli_fetch_assoc($keluar);

    // Cek riwayat penjualan
    $jual = mysqli_query($conn,
        "SELECT COUNT(*) AS total FROM detail_penjualan
         WHERE id_produk = $id_produk"
    );
    $data_jual = mysqli_fetch_assoc($jual);

    if (
        $data_masuk['total'] > 0 ||
        $data_keluar['total'] > 0 ||
        $data_jual['total'] > 0
    ) {

        // Produk yang punya riwayat dinonaktifkan
        $query = mysqli_query($conn,
            "UPDATE produk
             SET status_produk = 0
             WHERE id_produk = $id_produk"
        );

    } else {

        // Produk tanpa riwayat dihapus permanen
        $query = mysqli_query($conn,
            "DELETE FROM produk
             WHERE id_produk = $id_produk"
        );
    }

    if ($query) {
        header("Location: ../index.php?page=produk");
        exit;
    } else {
        echo "Gagal menghapus atau menonaktifkan produk: "
             . mysqli_error($conn);
    }
}
?>
```