
<?php

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$edit = ($id > 0);

$data = [
    'id_kategori' => '',
    'kode_produk' => '',
    'nama_produk' => '',
    'deskripsi' => '',
    'harga' => '',
    'stok' => '',
    'stok_minimum' => 10,
    'foto' => ''
];

$pesanError = '';

// Nama foto baru yang berhasil di-upload
$fotoBaru = null;

$folderUpload = __DIR__ . '/../uploads/produk/';


// =====================================
// AMBIL DATA PRODUK SAAT EDIT
// =====================================

if ($edit) {

    $hasil = $db->get("produk", ['id_produk' => $id]);

    if (!$hasil) {
        echo "<script>
            alert('Data produk tidak ditemukan!');
            window.location.href='./?page=produk';
        </script>";
        exit;
    }

    $data = $hasil;
}


// =====================================
// PROSES SIMPAN PRODUK
// =====================================

if (isset($_POST['csimpan'])) {

    $foto = $data['foto'] ?? null;

    // =====================================
    // PROSES UPLOAD FOTO
    // =====================================

    if (
        isset($_FILES['foto']) &&
        $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {

            $pesanError = 'Foto gagal diunggah!';

        } elseif ($_FILES['foto']['size'] > 3 * 1024 * 1024) {

            $pesanError = 'Ukuran foto maksimal 3 MB!';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['foto']['tmp_name']);

            $daftarMime = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($daftarMime[$mime])) {

                $pesanError = 'Format foto harus JPG, PNG, atau WEBP!';

            } else {

                if (!is_dir($folderUpload)) {
                    mkdir($folderUpload, 0775, true);
                }

                $namaFoto = 'produk_' . bin2hex(random_bytes(8))
                    . '.' . $daftarMime[$mime];

                if (move_uploaded_file(
                    $_FILES['foto']['tmp_name'],
                    $folderUpload . $namaFoto
                )) {

                    $fotoBaru = $namaFoto;
                    $foto = $namaFoto;

                } else {

                    $pesanError = 'Foto gagal disimpan ke folder!';

                }
            }
        }
    }


    // =====================================
    // DATA PRODUK
    // =====================================

    $isi = [
        'id_kategori' => ($_POST['id_kategori'] !== '')
            ? (int) $_POST['id_kategori'] : null,

        'kode_produk' => trim($_POST['kode_produk']),
        'nama_produk' => trim($_POST['nama_produk']),
        'deskripsi' => trim($_POST['deskripsi']),
        'harga' => (float) $_POST['harga'],
        'stok' => (int) $_POST['stok'],

        'stok_minimum' => $edit
            ? (int) $data['stok_minimum']
            : 10,

        'foto' => $foto
    ];


    // =====================================
    // VALIDASI DATA
    // =====================================

    if (
        $pesanError === '' &&
        (
            $isi['kode_produk'] === '' ||
            $isi['nama_produk'] === '' ||
            $isi['harga'] < 0 ||
            $isi['stok'] < 0
        )
    ) {

        $pesanError = 'Lengkapi data produk dengan benar!';

    }


    // =====================================
    // SIMPAN KE DATABASE
    // =====================================

    if ($pesanError === '') {

        if ($edit) {

            $hasil_simpan = $db->save(
                "produk",
                $isi,
                ['id_produk' => $id]
            );

        } else {

            $hasil_simpan = $db->insert(
                "produk",
                $isi
            );

        }


        // =====================================
        // JIKA BERHASIL
        // =====================================

        if ($hasil_simpan) {

            // Jika edit dan foto diganti,
            // hapus foto lama setelah database berhasil.
            if (
                $edit &&
                !empty($fotoBaru) &&
                !empty($data['foto'])
            ) {

                $fotoLama = $folderUpload . basename($data['foto']);

                if (
                    is_file($fotoLama) &&
                    basename($data['foto']) !== $fotoBaru
                ) {
                    unlink($fotoLama);
                }
            }

            echo "<script>
                alert('Data produk berhasil disimpan!');
                window.location.href='./?page=produk';
            </script>";

            exit;


        // =====================================
        // JIKA GAGAL
        // =====================================

        } // Hapus foto baru yang telanjur di-upload
if (!empty($fotoBaru)) {

    $lokasiFotoBaru = $folderUpload . basename($fotoBaru);

    if (is_file($lokasiFotoBaru)) {
        unlink($lokasiFotoBaru);
    }
}

$pesanError = 'Gagal menyimpan data produk!<br>Pesan error: '
    . htmlspecialchars($db->getLastError());
        
    }


    // =====================================
    // JIKA VALIDASI GAGAL
    // HAPUS FOTO BARU YANG SUDAH DI-UPLOAD
    // =====================================

    if ($pesanError !== '' && !empty($fotoBaru)) {

        $lokasiFotoBaru = $folderUpload . basename($fotoBaru);

        if (is_file($lokasiFotoBaru)) {
            unlink($lokasiFotoBaru);
        }
    }


    // Pertahankan input yang sudah diisi
    $data = array_merge($data, $isi);

    // Saat edit, foto lama tetap dipakai
    if ($edit) {
        $data['foto'] = $hasil['foto'] ?? $data['foto'];
    } else {
        $data['foto'] = '';
    }
}

?>

<div class="container-fluid">

    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold">
                <?= $edit ? 'Edit Produk' : 'Tambah Produk' ?>
            </h3>

            <p class="text-secondary">
                <?= $edit ? 'Ubah informasi produk.' : 'Masukkan informasi produk baru.' ?>
            </p>
        </div>
    </div>

    <?php if ($pesanError !== ''): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($pesanError) ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">

        <div class="card-header">
            <h3 class="card-title fw-bold">
                Form Data Produk
            </h3>
        </div>

        <form method="POST" enctype="multipart/form-data">

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">ID Kategori</label>

                    <input
                        type="number"
                        name="id_kategori"
                        class="form-control"
                        value="<?= htmlspecialchars((string)$data['id_kategori']) ?>"
                        min="1"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Kode Produk</label>

                    <input
                        type="text"
                        name="kode_produk"
                        class="form-control"
                        required
                        value="<?= htmlspecialchars($data['kode_produk']) ?>"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>

                    <input
                        type="text"
                        name="nama_produk"
                        class="form-control"
                        required
                        value="<?= htmlspecialchars($data['nama_produk']) ?>"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>

                    <textarea
                        name="deskripsi"
                        class="form-control"
                        rows="3"
                    ><?= htmlspecialchars($data['deskripsi'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>

                    <input
                        type="number"
                        name="harga"
                        class="form-control"
                        required
                        min="0"
                        step="0.01"
                        value="<?= htmlspecialchars((string)$data['harga']) ?>"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>

                    <input
                        type="number"
                        name="stok"
                        class="form-control"
                        required
                        min="0"
                        value="<?= htmlspecialchars((string)$data['stok']) ?>"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Produk</label>

                    <input
                        type="file"
                        name="foto"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >

                    <small class="text-secondary">
                        Format JPG, PNG, WEBP. Maksimal 3 MB.
                    </small>
                </div>

                <?php if (!empty($data['foto'])): ?>

                    <div class="mb-3">
                        <label class="form-label">Foto Saat Ini</label>
                        <br>

                        <img
                            src="../uploads/produk/<?= htmlspecialchars(basename($data['foto'])) ?>"
                            alt="Foto produk"
                            style="width:150px;height:150px;object-fit:cover;border-radius:8px;"
                        >
                    </div>

                <?php endif; ?>

            </div>

            <div class="card-footer">

                <button
                    type="submit"
                    name="csimpan"
                    class="btn btn-success"
                >
                    <i class="bi bi-save me-1"></i>
                    Simpan
                </button>

                <a href="./?page=produk" class="btn btn-secondary">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>
