
<?php

// =====================================
// PROSES NONAKTIFKAN PRODUK
// =====================================

if (isset($_POST['nonaktifkan'])) {

    $id = (int) $_POST['id_produk'];

    if ($id > 0) {

        $hasil = $db->save(
            "produk",
            ['status_produk' => 0],
            ['id_produk' => $id]
        );

        if ($hasil) {
            echo "<script>
                alert('Produk berhasil dinonaktifkan!');
                window.location.href='./?page=produk';
            </script>";
        } else {
            echo "<script>
                alert('Produk gagal dinonaktifkan!');
                window.location.href='./?page=produk';
            </script>";
        }

        exit;
    }
}


// =====================================
// PROSES AKTIFKAN PRODUK
// =====================================

if (isset($_POST['aktifkan'])) {

    $id = (int) $_POST['id_produk'];

    if ($id > 0) {

        $hasil = $db->save(
            "produk",
            ['status_produk' => 1],
            ['id_produk' => $id]
        );

        if ($hasil) {
            echo "<script>
                alert('Produk berhasil diaktifkan kembali!');
                window.location.href='./?page=produk';
            </script>";
        } else {
            echo "<script>
                alert('Produk gagal diaktifkan!');
                window.location.href='./?page=produk';
            </script>";
        }

        exit;
    }
}


// =====================================
// MENGAMBIL DATA PRODUK
// =====================================

$produk = $db->show("produk");

if (!is_array($produk)) {
    $produk = [];
}


// =====================================
// MENGHITUNG RINGKASAN
// =====================================

$total_produk = count($produk);
$stok_aman = 0;
$stok_menipis = 0;
$stok_habis = 0;

foreach ($produk as $data) {

    // Ringkasan stok hanya menghitung produk aktif
    if ((int)($data['status_produk'] ?? 1) === 1) {

        $stok = (int)($data['stok'] ?? 0);
        $minimum = (int)($data['stok_minimum'] ?? 10);

        if ($stok <= 0) {
            $stok_habis++;
        } elseif ($stok <= $minimum) {
            $stok_menipis++;
        } else {
            $stok_aman++;
        }
    }
}

?>

<div class="container-fluid">

    <!-- JUDUL -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold mb-1">Data Produk</h3>
            <p class="text-secondary">
                Kelola data produk dan ketersediaan stok toko.
            </p>
        </div>
    </div>

    <!-- RINGKASAN -->
    <div class="row">

        <div class="col-lg-4 col-md-6 col-12">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-primary">
                    <i class="bi bi-box-seam"></i>
                </span>

                <div class="info-box-content">
                    <span class="info-box-text">Total Produk</span>
                    <span class="info-box-number">
                        <?= number_format($total_produk) ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-12">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-success">
                    <i class="bi bi-check-circle"></i>
                </span>

                <div class="info-box-content">
                    <span class="info-box-text">Stok Aman</span>
                    <span class="info-box-number">
                        <?= number_format($stok_aman) ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-12 col-12">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-warning">
                    <i class="bi bi-exclamation-circle"></i>
                </span>

                <div class="info-box-content">
                    <span class="info-box-text">Stok Menipis</span>
                    <span class="info-box-number">
                        <?= number_format($stok_menipis) ?>
                    </span>
                </div>
            </div>
        </div>

    </div>

    <!-- TOMBOL TAMBAH -->
    <div class="d-flex justify-content-end mb-3">
        <a href="./?page=tambah_produk" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Produk
        </a>
    </div>

    <!-- TABEL PRODUK -->
    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <h3 class="card-title fw-bold">
                <i class="bi bi-box-seam me-2 text-primary"></i>
                Daftar Produk
            </h3>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover table-striped align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status Stok</th>
                            <th>Status Produk</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($total_produk > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($produk as $data): ?>

                            <?php
                            $statusProduk = (int)($data['status_produk'] ?? 1);

                            $stok = (int)($data['stok'] ?? 0);
                            $minimum = (int)($data['stok_minimum'] ?? 10);
                            ?>

                            <tr>

                                <td><?= $no++ ?></td>

                                <!-- FOTO PRODUK -->
                                <td>
                                    <?php
                                    $namaFoto = basename($data['foto'] ?? '');
                                    $lokasiFoto = __DIR__ . '/../uploads/produk/' . $namaFoto;
                                    ?>

                                    <?php if ($namaFoto !== '' && is_file($lokasiFoto)): ?>

                                        <img
                                            src="../uploads/produk/<?= htmlspecialchars($namaFoto) ?>"
                                            alt="Foto produk"
                                            style="width:60px;height:60px;object-fit:cover;border-radius:8px;"
                                        >

                                    <?php else: ?>

                                        <span class="text-muted">
                                            <i class="bi bi-image fs-3"></i>
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data['kode_produk'] ?? '-') ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= htmlspecialchars($data['nama_produk'] ?? '-') ?>
                                </td>

                                <td>
                                    Rp <?= number_format((float)($data['harga'] ?? 0), 0, ',', '.') ?>
                                </td>

                                <td>
                                    <?= number_format($stok) ?>
                                </td>

                                <!-- STATUS STOK -->
                                <td>

                                    <?php if ($stok <= 0): ?>

                                        <span class="badge text-bg-danger">
                                            <i class="bi bi-x-circle me-1"></i>
                                            Stok Habis
                                        </span>

                                    <?php elseif ($stok <= $minimum): ?>

                                        <span class="badge text-bg-warning">
                                            <i class="bi bi-exclamation-circle me-1"></i>
                                            Stok Menipis
                                        </span>

                                    <?php else: ?>

                                        <span class="badge text-bg-success">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Stok Aman
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <!-- STATUS PRODUK -->
                                <td>

                                    <?php if ($statusProduk === 1): ?>

                                        <span class="badge text-bg-success">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Aktif
                                        </span>

                                    <?php else: ?>

                                        <span class="badge text-bg-danger">
                                            <i class="bi bi-x-circle me-1"></i>
                                            Nonaktif
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <!-- AKSI -->
                                <td class="text-center">

                                    <!-- EDIT -->
                                    <a
                                        href="./?page=edit_produk&id=<?= (int)$data['id_produk'] ?>"
                                        class="btn btn-sm btn-primary mb-1"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <?php if ($statusProduk === 1): ?>

                                        <!-- NONAKTIFKAN -->
                                        <form
                                            action="./?page=produk"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menonaktifkan produk ini?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="id_produk"
                                                value="<?= (int)$data['id_produk'] ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="nonaktifkan"
                                                class="btn btn-sm btn-danger mb-1"
                                            >
                                                <i class="bi bi-ban"></i>
                                                Nonaktifkan
                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <!-- AKTIFKAN -->
                                        <form
                                            action="./?page=produk"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin mengaktifkan kembali produk ini?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="id_produk"
                                                value="<?= (int)$data['id_produk'] ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="aktifkan"
                                                class="btn btn-sm btn-success mb-1"
                                            >
                                                <i class="bi bi-check-circle"></i>
                                                Aktifkan
                                            </button>

                                        </form>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9" class="text-center text-secondary py-4">
                                Belum ada data produk.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>

</div>
