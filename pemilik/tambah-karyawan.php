
<?php

// Cek apakah sedang edit
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$edit = false;

$nama = '';
$alamat = '';
$no_hp = '';
$jabatan = '';
$tanggal_masuk = '';

// Ambil data jika edit
if ($id > 0) {
    $data = $db->get("karyawan", [
        'id_karyawan' => $id
    ]);

    if ($data) {
        $edit = true;

        $nama = $data['nama_karyawan'];
        $alamat = $data['alamat'];
        $no_hp = $data['no_hp'];
        $jabatan = $data['jabatan'];
        $tanggal_masuk = $data['tanggal_masuk'];
    } else {
        echo "<script>
            alert('Data karyawan tidak ditemukan!');
            window.location.href='./?page=karyawan';
        </script>";
        exit;
    }
}

// Proses simpan
if (isset($_POST['csimpan'])) {

    $nama = trim($_POST['nama_karyawan']);
    $alamat = trim($_POST['alamat']);
    $no_hp = trim($_POST['no_hp']);
    $jabatan = trim($_POST['jabatan']);
    $tanggal_masuk = $_POST['tanggal_masuk'];

    if (
        $nama == '' ||
        $alamat == '' ||
        $no_hp == '' ||
        $jabatan == '' ||
        $tanggal_masuk == ''
    ) {
        echo "<script>alert('Semua data wajib diisi!');</script>";
    } else {

        $isi = [
            'nama_karyawan' => $nama,
            'alamat' => $alamat,
            'no_hp' => $no_hp,
            'jabatan' => $jabatan,
            'tanggal_masuk' => $tanggal_masuk
        ];

        if ($id > 0) {

            // Update data
            $hasil = $db->save(
                "karyawan",
                $isi,
                ['id_karyawan' => $id]
            );

        } else {

            // Tambah data
            $hasil = $db->insert("karyawan", $isi);

        }

        if ($hasil) {
            echo "<script>
                alert('Data karyawan berhasil disimpan!');
                window.location.href='./?page=karyawan';
            </script>";
            exit;
        } else {
            echo "<script>
                alert('Data gagal disimpan! Periksa kembali database.');
            </script>";
        }
    }
}
?>

<main class="app-main">

    <!-- Header -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">
                        <?= $edit ? 'Edit Karyawan' : 'Tambah Karyawan' ?>
                    </h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="./">Home</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="./?page=karyawan">Data Karyawan</a>
                            </li>
                            <li class="breadcrumb-item active">
                                <?= $edit ? 'Edit' : 'Tambah' ?>
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Konten -->
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">

                    <div class="card card-primary">

                        <div class="card-header">
                            <h3 class="card-title">
                                Form <?= $edit ? 'Edit' : 'Tambah' ?> Karyawan
                            </h3>
                        </div>

                        <form method="post">

                            <div class="card-body">

                                <div class="mb-3">
                                    <label>Nama Karyawan</label>
                                    <input
                                        type="text"
                                        name="nama_karyawan"
                                        class="form-control"
                                        placeholder="Masukkan nama karyawan"
                                        value="<?= htmlspecialchars($nama) ?>"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label>Alamat</label>
                                    <textarea
                                        name="alamat"
                                        class="form-control"
                                        rows="3"
                                        placeholder="Masukkan alamat"
                                        required><?= htmlspecialchars($alamat) ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label>Nomor HP</label>
                                    <input
                                        type="text"
                                        name="no_hp"
                                        class="form-control"
                                        placeholder="Masukkan nomor HP"
                                        value="<?= htmlspecialchars($no_hp) ?>"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label>Jabatan</label>
                                    <input
                                        type="text"
                                        name="jabatan"
                                        class="form-control"
                                        placeholder="Masukkan jabatan"
                                        value="<?= htmlspecialchars($jabatan) ?>"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label>Tanggal Masuk</label>
                                    <input
                                        type="date"
                                        name="tanggal_masuk"
                                        class="form-control"
                                        value="<?= htmlspecialchars($tanggal_masuk) ?>"
                                        required>
                                </div>

                            </div>

                            <div class="card-footer">

                                <button
                                    type="submit"
                                    name="csimpan"
                                    class="btn btn-primary">
                                    <?= $edit ? 'Update' : 'Simpan' ?>
                                </button>

                                <a
                                    href="./?page=karyawan"
                                    class="btn btn-secondary">
                                    Kembali
                                </a>

                            </div>

                        </form>

                    </div>

                </div>
            </div>
        </div>
    </div>

</main>
