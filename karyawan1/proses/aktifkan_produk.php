```php
<?php
include_once(__DIR__ . "/../config.php");

if (isset($_POST['aktifkan'])) {

    $id_produk = (int) $_POST['id_produk'];

    $query = mysqli_query($conn,
        "UPDATE produk
         SET status_produk = 1
         WHERE id_produk = $id_produk"
    );

    if ($query) {
        header("Location: ../index.php?page=produk");
        exit;
    } else {
        echo "Gagal mengaktifkan produk: " . mysqli_error($conn);
    }
}
?>
```