```php
<?php
include_once(__DIR__ . "/../config.php");

if (isset($_POST['update'])) {

    $id_produk = (int) $_POST['id_produk'];
    $nama_produk = trim($_POST['nama_produk']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga = (float) $_POST['harga'];

    $query = "UPDATE produk
              SET nama_produk = ?,
                  deskripsi = ?,
                  harga = ?
              WHERE id_produk = ?";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "ssdi",
        $nama_produk,
        $deskripsi,
        $harga,
        $id_produk
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: ../index.php?page=produk");
        exit;
    } else {
        echo "Gagal mengubah produk: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}
?>
```