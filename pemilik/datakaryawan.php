
<?php

// Proses pencarian
$tcari = $_POST['tcari'] ?? '';

// Proses hapus karyawan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    if (!empty($id)) {
        $db->del("users", ['id' => $id]);

        header("Location: ./?page=karyawan");
        exit;
    }
}
?>

<script>
function konfirmasi(id) {
    if (confirm("Yakin data karyawan ini akan dihapus?")) {
        window.location.assign("./?page=karyawan&hapus=" + id);
    }
}
</script>

<main class="app-main">

    <!-- Header -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Data Karyawan</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="./">Home</a>
                            </li>
                            <li class="breadcrumb-item active">
                                Data Karyawan
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Isi Konten -->
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">

                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">Data Karyawan SEMBAKOMART</h3>
                        </div>

                        <div class="card-body">

                            <!-- Tombol Tambah dan Pencarian -->
                            <table class="mb-3">
                                <tr>
                                    <td>
                                        <a href="./?page=tambah-karyawan"
                                           class="btn btn-primary">
                                            Tambah Karyawan
                                        </a>
                                    </td>

                                    <td>
                                        <form method="post" action="./?page=karyawan">
                                            <input type="text"
                                                   name="tcari"
                                                   class="form-control"
                                                   style="width: 200px"
                                                   placeholder="Cari nama karyawan"
                                                   value="<?= htmlspecialchars($tcari) ?>">
                                    </td>

                                    <td>
                                        <input type="submit"
                                               name="ccari"
                                               value="Cari"
                                               class="btn btn-secondary">
                                        </form>
                                    </td>
                                </tr>
                            </table>

                            <!-- Tabel Karyawan -->
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">

                                    <tr>
                                        <th>No</th>
                                        <th>Nama Karyawan</th>
                                        <th>Username</th>
                                        <th>Jabatan</th>
                                        <th>Opsi</th>
                                    </tr>

                                    <?php

                                    if (!empty($tcari)) {
                                        $kata = addslashes($tcari);

                                        $data = $db->sql(
                                            "SELECT * FROM users
                                             WHERE nama LIKE '%$kata%'
                                             OR username LIKE '%$kata%'"
                                        );
                                    } else {
                                        $data = $db->show("users");
                                    }

                                    $n = 0;

                                    foreach ($data as $d) {

                                        // Hanya menampilkan akun karyawan/kasir
                                        if ($d['role'] != 'kasir') {
                                            continue;
                                        }

                                        $n++;

                                        echo "
                                        <tr>
                                            <td>$n</td>
                                            <td>" . htmlspecialchars($d['nama']) . "</td>
                                            <td>" . htmlspecialchars($d['username']) . "</td>
                                            <td>" . htmlspecialchars($d['role']) . "</td>

                                            <td>
                                                <a href='./?page=tambah-karyawan&id=$d[id]'
                                                   class='btn btn-warning btn-sm'>
                                                   Edit
                                                </a>

                                                <a href='javascript:konfirmasi($d[id])'
                                                   class='btn btn-danger btn-sm'>
                                                   Hapus
                                                </a>
                                            </td>
                                        </tr>
                                        ";
                                    }

                                    if ($n == 0) {
                                        echo "
                                        <tr>
                                            <td colspan='5' class='text-center'>
                                                Tidak ada data karyawan.
                                            </td>
                                        </tr>
                                        ";
                                    } else {
                                        echo "
                                        <tr>
                                            <td colspan='5' class='text-center'>
                                                Ditampilkan $n data karyawan.
                                            </td>
                                        </tr>
                                        ";
                                    }

                                    ?>

                                </table>
                            </div>

                        </div>

                        <div class="card-footer"></div>

                    </div>

                </div>
            </div>
        </div>
    </div>

</main>
