
<?php
include_once(__DIR__ . "/../config.php");

// Folder penyimpanan foto
$folderFoto = __DIR__ . "/../../uploads/produk/";

if (!is_dir($folderFoto)) {
    mkdir($folderFoto, 0775, true);
}

if (isset($_POST['update'])) {

    $id_produk = (int) $_POST['id_produk'];
    $nama_produk = trim($_POST['nama_produk']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga = (float) $_POST['harga'];

    // Ambil foto lama
    $stmtLama = mysqli_prepare(
        $conn,
        "SELECT foto FROM produk WHERE id_produk = ?"
    );
    mysqli_stmt_bind_param($stmtLama, "i", $id_produk);
    mysqli_stmt_execute($stmtLama);
    $resultLama = mysqli_stmt_get_result($stmtLama);
    $dataLama = mysqli_fetch_assoc($resultLama);

    if (!$dataLama) {
        die("Produk tidak ditemukan.");
    }

    $foto = $dataLama['foto_produk'];

    // Jika ada foto baru yang diunggah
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

        $infoGambar = getimagesize($tmpFile);

        if ($infoGambar === false) {
            die("File yang diunggah bukan gambar yang valid.");
        }

        $namaFile = bin2hex(random_bytes(16)) . "." . $ekstensi;

        if (!move_uploaded_file($tmpFile, $folderFoto . $namaFile)) {
            die("Gagal menyimpan foto ke folder.");
        }

        $foto = $namaFile;
    }

    // Update data produk
    $query = "UPDATE produk
              SET nama_produk = ?,
                  deskripsi = ?,
                  harga = ?,
                  foto = ?
              WHERE id_produk = ?";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "ssdsi",
        $nama_produk,
        $deskripsi,
        $harga,
        $foto,
        $id_produk
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: ../index.php?page=produk");
        exit;
    } else {
        echo "Gagal mengubah produk: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
    mysqli_stmt_close($stmtLama);
}
?>
