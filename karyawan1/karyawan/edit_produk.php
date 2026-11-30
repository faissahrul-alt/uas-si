
<?php
include_once(__DIR__ . "/../config.php");

// Folder penyimpanan foto
$folderFoto = __DIR__ . "/../uploads/produk/";

if (!is_dir($folderFoto)) {
    mkdir($folderFoto, 0775, true);
}

// Ambil ID produk
$id_produk = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Ambil data produk
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM produk WHERE id_produk = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id_produk);
mysqli_stmt_execute($stmt);

$query = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Produk tidak ditemukan.");
}

// Ambil semua nama produk, aktif maupun tidak aktif
$queryProduk = mysqli_query(
    $conn,
    "SELECT DISTINCT nama_produk FROM produk ORDER BY nama_produk ASC"
);
?>

<style>
.edit-produk-container {
    max-width: 850px;
    margin: 20px auto;
    padding: 0 15px;
    font-family: Arial, sans-serif;
}

.edit-produk-header {
    margin-bottom: 25px;
}

.edit-produk-header h1 {
    font-size: 26px;
    font-weight: 700;
    color: #172B4D;
    margin-bottom: 8px;
}

.edit-produk-header p {
    color: #718096;
    font-size: 14px;
    margin: 0;
}

.edit-produk-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 30px;
    box-shadow: 0 4px 18px rgba(23, 43, 77, 0.07);
    border: 1px solid #edf0f5;
}

.edit-produk-card h3 {
    color: #172B4D;
    font-size: 18px;
    font-weight: 700;
    margin: 0 0 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid #edf0f5;
}

.form-group {
    margin-bottom: 22px;
}

.form-group label {
    display: block;
    color: #344563;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 9px;
}

.form-control-custom {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #dce3ed;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
    color: #26364a;
    background: #fff;
    box-sizing: border-box;
    transition: 0.2s;
}

.form-control-custom:focus {
    border-color: #2589D8;
    box-shadow: 0 0 0 3px rgba(37, 137, 216, 0.12);
}

textarea.form-control-custom {
    min-height: 120px;
    resize: vertical;
}

.foto-preview {
    width: 160px;
    height: 160px;
    object-fit: cover;
    border-radius: 12px;
    border: 2px solid #dce3ed;
    display: block;
    margin-bottom: 12px;
}

.info-upload {
    font-size: 12px;
    color: #718096;
    margin-top: 8px;
}

.form-action {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #edf0f5;
}

.btn-custom {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 20px;
    border-radius: 8px;
    border: none;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: 0.2s;
}

.btn-simpan {
    background: #2589D8;
    color: white;
}

.btn-simpan:hover {
    background: #1875BD;
    color: white;
}

.btn-kembali {
    background: #edf1f7;
    color: #344563;
}

.btn-kembali:hover {
    background: #dce3ed;
    color: #172B4D;
}

@media (max-width: 576px) {
    .edit-produk-card {
        padding: 20px;
    }

    .form-action {
        flex-direction: column-reverse;
    }

    .btn-custom {
        width: 100%;
        box-sizing: border-box;
    }
}
</style>

<div class="edit-produk-container">

    <div class="edit-produk-header">
        <h1>Edit Produk</h1>
        <p>Ubah informasi dan foto produk toko Mirasa Putra.</p>
    </div>

    <div class="edit-produk-card">

        <h3>Formulir Informasi Produk</h3>

        <form action="proses/update_produk.php"
              method="POST"
              enctype="multipart/form-data">

            <input type="hidden" name="id_produk"
                   value="<?php echo htmlspecialchars($data['id_produk']); ?>">

            <!-- Nama Produk -->
            <div class="form-group">
                <label>Nama Produk</label>

                <select name="nama_produk"
                        class="form-control-custom"
                        required>

                    <option value="">-- Pilih Nama Produk --</option>

                    <?php while ($produk = mysqli_fetch_assoc($queryProduk)) : ?>

                        <option
                            value="<?php echo htmlspecialchars($produk['nama_produk']); ?>"
                            <?php echo ($data['nama_produk'] === $produk['nama_produk']) ? 'selected' : ''; ?>>

                            <?php echo htmlspecialchars($produk['nama_produk']); ?>

                        </option>

                    <?php endwhile; ?>

                </select>
            </div>

            <!-- Foto Produk -->
            <div class="form-group">
                <label>Foto Produk</label>

                <?php if (!empty($data['foto'])) : ?>

                    <img
                        src="../uploads/produk/<?php echo rawurlencode($data['foto']); ?>"
                        class="foto-preview"
                        alt="Foto Produk"
                    >

                <?php else : ?>

                    <p class="info-upload">Belum ada foto produk.</p>

                <?php endif; ?>

                <input
                    type="file"
                    name="foto_produk"
                    class="form-control-custom"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <p class="info-upload">
                    Format JPG, JPEG, PNG, WEBP. Maksimal ukuran 10 MB.
                    Kosongkan jika tidak ingin mengganti foto.
                </p>
            </div>

            <!-- Deskripsi -->
            <div class="form-group">
                <label>Deskripsi Produk</label>

                <textarea
                    name="deskripsi"
                    class="form-control-custom"
                    placeholder="Masukkan deskripsi produk"
                ><?php echo htmlspecialchars($data['deskripsi'] ?? ''); ?></textarea>
            </div>

            <!-- Harga -->
            <div class="form-group">
                <label>Harga Produk (Rp)</label>

                <input
                    type="number"
                    name="harga"
                    class="form-control-custom"
                    placeholder="Masukkan harga produk"
                    min="0"
                    value="<?php echo htmlspecialchars($data['harga']); ?>"
                    required
                >
            </div>

            <!-- Tombol -->
            <div class="form-action">

                <a href="index.php?page=produk"
                   class="btn-custom btn-kembali">
                    Kembali
                </a>

                <button type="submit"
                        name="update"
                        class="btn-custom btn-simpan">

                    <i class="bi bi-save me-1"></i>
                    Simpan Perubahan

                </button>

            </div>

        </form>

    </div>
</div>
