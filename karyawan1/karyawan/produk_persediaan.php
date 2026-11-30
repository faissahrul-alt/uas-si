
<?php
include_once __DIR__ . "/../config.php";

// Folder foto produk
$folderFoto = "../uploads/produk/";

// Mengambil produk aktif
$query_aktif = mysqli_query(
    $conn,
    "SELECT * FROM produk WHERE status_produk = 1 ORDER BY id_produk DESC"
);

// Mengambil produk nonaktif
$query_nonaktif = mysqli_query(
    $conn,
    "SELECT * FROM produk WHERE status_produk = 0 ORDER BY id_produk DESC"
);

$total_aktif = mysqli_num_rows($query_aktif);
$total_nonaktif = mysqli_num_rows($query_nonaktif);
?>

<style>
.foto-produk-tabel {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 9px;
    border: 1px solid #e5eaf1;
}

.foto-kosong {
    width: 65px;
    height: 65px;
    border-radius: 9px;
    background: #f0f4fa;
    color: #8a99ad;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    text-align: center;
}
</style>

<div class="container-fluid">

    <!-- JUDUL HALAMAN -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold mb-1">Produk & Persediaan</h3>
            <p class="text-secondary">
                Kelola data produk dan ketersediaan stok toko.
            </p>
        </div>
    </div>

    <!-- RINGKASAN -->
    <div class="row">

        <div class="col-lg-4 col-md-6 col-12">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-success">
                    <i class="bi bi-box-seam"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Produk Aktif</span>
                    <span class="info-box-number">
                        <?= number_format($total_aktif) ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-12">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-danger">
                    <i class="bi bi-box"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Produk Nonaktif</span>
                    <span class="info-box-number">
                        <?= number_format($total_nonaktif) ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-12 col-12">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-primary">
                    <i class="bi bi-clipboard-data"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Produk</span>
                    <span class="info-box-number">
                        <?= number_format($total_aktif + $total_nonaktif) ?>
                    </span>
                </div>
            </div>
        </div>

    </div>

    <!-- TOMBOL TAMBAH -->
    <div class="d-flex justify-content-end mb-3">
        <a href="index.php?page=tambah_produk"
           class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Produk
        </a>
    </div>

    <!-- PRODUK AKTIF -->
    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <h3 class="card-title fw-bold">
                <i class="bi bi-box-seam me-2 text-success"></i>
                Produk Aktif
            </h3>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover table-striped align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($total_aktif > 0): ?>

                        <?php
                        $no = 1;
                        while ($data = mysqli_fetch_assoc($query_aktif)):
                        ?>

                            <tr>
                                <td><?= $no++ ?></td>

                                <!-- FOTO PRODUK -->
                                <td>
                                    <?php if (!empty($data['foto'])): ?>
                                        <img
                                            src="<?= $folderFoto . rawurlencode($data['foto']) ?>"
                                            class="foto-produk-tabel"
                                            alt="Foto Produk"
                                            loading="lazy"
                                        >
                                    <?php else: ?>
                                        <span class="foto-kosong">
                                            Belum ada foto
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= htmlspecialchars($data['nama_produk']) ?>
                                </td>

                                <td>
                                    Rp <?= number_format($data['harga'], 0, ',', '.') ?>
                                </td>

                                <td><?= number_format($data['stok']) ?></td>

                                <td>
                                    <?php if ($data['stok'] <= $data['stok_minimum']): ?>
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

                                <td class="text-center">

                                    <a href="index.php?page=edit_produk&id=<?= $data['id_produk'] ?>"
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <form action="proses/hapus_produk.php"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus atau menonaktifkan produk ini?');">

                                        <input type="hidden"
                                               name="id_produk"
                                               value="<?= $data['id_produk'] ?>">

                                        <button type="submit"
                                                name="hapus"
                                                class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                            Hapus
                                        </button>

                                    </form>

                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">
                                Belum ada produk aktif.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>

            </div>
        </div>
    </div>

    <!-- PRODUK NONAKTIF -->
    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <h3 class="card-title fw-bold">
                <i class="bi bi-archive me-2 text-danger"></i>
                Produk Nonaktif
            </h3>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover table-striped align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($total_nonaktif > 0): ?>

                        <?php
                        $no = 1;
                        while ($data = mysqli_fetch_assoc($query_nonaktif)):
                        ?>

                            <tr>
                                <td><?= $no++ ?></td>

                                <!-- FOTO PRODUK -->
                                <td>
                                    <?php if (!empty($data['foto'])): ?>
                                        <img
                                            src="<?= $folderFoto . rawurlencode($data['foto']) ?>"
                                            class="foto-produk-tabel"
                                            alt="Foto Produk"
                                            loading="lazy"
                                        >
                                    <?php else: ?>
                                        <span class="foto-kosong">
                                            Belum ada foto
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= htmlspecialchars($data['nama_produk']) ?>
                                </td>

                                <td>
                                    Rp <?= number_format($data['harga'], 0, ',', '.') ?>
                                </td>

                                <td><?= number_format($data['stok']) ?></td>

                                <td>
                                    <span class="badge text-bg-danger">
                                        Nonaktif
                                    </span>
                                </td>

                                <td class="text-center">

                                    <form action="proses/aktifkan_produk.php"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Aktifkan kembali produk ini?');">

                                        <input type="hidden"
                                               name="id_produk"
                                               value="<?= $data['id_produk'] ?>">

                                        <button type="submit"
                                                name="aktifkan"
                                                class="btn btn-sm btn-success">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                            Aktifkan
                                        </button>

                                    </form>

                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">
                                Belum ada produk nonaktif.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>

            </div>
        </div>
    </div>

</div>
