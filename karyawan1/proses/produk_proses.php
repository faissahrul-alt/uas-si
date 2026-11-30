
<?php
include_once(__DIR__ . "/../config.php");

if (isset($_POST['tambah'])) {

    $id_kategori = (int) $_POST['id_kategori'];
    $nama_produk = trim($_POST['nama_produk']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga = (float) $_POST['harga'];
    $stok = (int) $_POST['stok'];

    // Folder foto bersama di root project uas-si
    $folderFoto = __DIR__ . "/../../uploads/produk/";

    if (!is_dir($folderFoto)) {
        mkdir($folderFoto, 0775, true);
    }

    // Proses upload foto
    $namaFile = null;

    if (
        isset($_FILES['foto_produk']) &&
        $_FILES['foto_produk']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['foto_produk']['error'] !== UPLOAD_ERR_OK) {
            die("Upload foto gagal. Kode error: " . $_FILES['foto_produk']['error']);
        }

        if ($_FILES['foto_produk']['size'] > 10 * 1024 * 1024) {
            die("Ukuran foto maksimal 10 MB.");
        }

        $tmpFile = $_FILES['foto_produk']['tmp_name'];

        $ekstensi = strtolower(pathinfo(
            $_FILES['foto_produk']['name'],
            PATHINFO_EXTENSION
        ));

        $ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ekstensi, $ekstensiDiizinkan, true)) {
            die("Format foto tidak diizinkan.");
        }

        if (getimagesize($tmpFile) === false) {
            die("File yang diunggah bukan gambar yang valid.");
        }

        $namaFile = bin2hex(random_bytes(16)) . "." . $ekstensi;

        if (!move_uploaded_file($tmpFile, $folderFoto . $namaFile)) {
            die("Gagal menyimpan foto produk.");
        }
    }

    // Menentukan awalan kode berdasarkan kategori
    $kategori = mysqli_query(
        $conn,
        "SELECT nama_kategori FROM kategori
         WHERE id_kategori = $id_kategori"
    );

    $data_kategori = mysqli_fetch_assoc($kategori);

    if (!$data_kategori) {
        die("Kategori tidak ditemukan.");
    }

    $nama_kategori = strtolower($data_kategori['nama_kategori']);

    if ($nama_kategori == "makanan") {
        $awalan = "MK";
    } elseif ($nama_kategori == "minuman") {
        $awalan = "MN";
    } elseif ($nama_kategori == "camilan") {
        $awalan = "CM";
    } else {
        die("Kategori belum memiliki format kode.");
    }

    // Mengambil kode terakhir berdasarkan awalan kategori
    $query_kode = mysqli_query(
        $conn,
        "SELECT kode_produk FROM produk
         WHERE kode_produk LIKE '$awalan%'
         ORDER BY kode_produk DESC
         LIMIT 1"
    );

    $data_kode = mysqli_fetch_assoc($query_kode);

    if ($data_kode) {
        $nomor = (int) substr($data_kode['kode_produk'], 2);
        $nomor++;
    } else {
        $nomor = 1;
    }

    $kode_produk = $awalan . str_pad($nomor, 3, "0", STR_PAD_LEFT);

    // Menyimpan produk beserta nama foto ke kolom foto
    $query = "INSERT INTO produk
        (id_kategori, kode_produk, nama_produk, deskripsi, harga, stok, foto)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "isssdis",
        $id_kategori,
        $kode_produk,
        $nama_produk,
        $deskripsi,
        $harga,
        $stok,
        $namaFile
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: ../index.php?page=produk");
        exit;
    } else {
        echo "Gagal menambahkan produk: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}
?>
