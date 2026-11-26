```php
<?php
include_once(__DIR__ . "/../config.php");

$id_produk = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$query = mysqli_query(
    $conn,
    "SELECT * FROM produk WHERE id_produk = $id_produk"
);

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Produk tidak ditemukan.");
}
?>

<h1>Edit Produk</h1>
<p>Ubah informasi produk.</p>

<form action="proses/update_produk.php" method="POST">

    <input type="hidden" name="id_produk"
           value="<?php echo $data['id_produk']; ?>">

    <label>Nama Produk</label><br>
    <input type="text" name="nama_produk"
           value="<?php echo htmlspecialchars($data['nama_produk']); ?>"
           required>

    <br><br>

    <label>Deskripsi</label><br>
    <textarea name="deskripsi"><?php echo htmlspecialchars($data['deskripsi'] ?? ''); ?></textarea>

    <br><br>

    <label>Harga</label><br>
    <input type="number" name="harga" min="0"
           value="<?php echo $data['harga']; ?>"
           required>

    <br><br>

    <button type="submit" name="update">Simpan Perubahan</button>

    <a href="index.php?page=produk">Kembali</a>

</form>
```