
<?php
// Mengambil semua data produk
$produk = $db->show("produk");

if (!is_array($produk)) {
    $produk = [];
}

// Variabel ringkasan persediaan
$totalProduk = 0;
$totalStok = 0;
$stokMenipis = 0;
$stokHabis = 0;

// Menghitung persediaan produk aktif
foreach ($produk as $p) {

    // Produk nonaktif tidak dihitung
    if (isset($p['status_produk']) && (int)$p['status_produk'] === 0) {
        continue;
    }

    $totalProduk++;

    $stok = (int)($p['stok'] ?? 0);
    $minimum = (int)($p['stok_minimum'] ?? 10);

    $totalStok += $stok;

    if ($stok <= 0) {
        $stokHabis++;
    } elseif ($stok <= $minimum) {
        $stokMenipis++;
    }
}
?>

<style>
/* Tampilan kotak ringkasan */
.small-box {
    position: relative;
    overflow: hidden;
    border-radius: 10px;
}

/* Posisi ikon */
.small-box .icon {
    position: absolute !important;
    top: 15px !important;
    right: 22px !important;
}

/* Ukuran ikon */
.small-box .icon i {
    font-size: 75px !important;
    transition: transform 0.3s ease;
    opacity: 0.25;
}

/* Efek ketika kotak disentuh */
.small-box:hover .icon i {
    transform: scale(1.12);
}

/* Memberikan ruang untuk ikon */
.small-box .inner {
    padding-right: 100px;
    position: relative;
    z-index: 1;
}

/* Tampilan mobile */
@media (max-width: 576px) {
    .small-box .icon {
        right: 15px !important;
        top: 18px !important;
    }

    .small-box .icon i {
        font-size: 60px !important;
    }

    .small-box .inner {
        padding-right: 75px;
    }
}
</style>

<div class="container-fluid">

    <!-- Judul halaman -->
    <div class="row mb-3">
        <div class="col-12">
            <h4 class="mb-1">Persediaan Barang</h4>
            <p class="text-muted">
                Pantau jumlah stok seluruh produk yang masih aktif.
            </p>
        </div>
    </div>

    <!-- Ringkasan stok -->
    <div class="row">

        <div class="col-lg-3 col-md-6 col-12">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3><?= $totalProduk ?></h3>
                    <p>Total Produk Aktif</p>
                </div>
                <div class="icon">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3><?= number_format($totalStok, 0, ',', '.') ?></h3>
                    <p>Total Seluruh Stok</p>
                </div>
                <div class="icon">
                    <i class="bi bi-boxes"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3><?= $stokMenipis ?></h3>
                    <p>Stok Menipis</p>
                </div>
                <div class="icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12">
            <div class="small-box text-bg-danger">
                <div class="inner">
                    <h3><?= $stokHabis ?></h3>
                    <p>Stok Habis</p>
                </div>
                <div class="icon">
                    <i class="bi bi-x-circle"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- Tabel persediaan -->
    <div class="card">

        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-clipboard-data me-1"></i>
                Daftar Persediaan Barang
            </h3>
        </div>

        <div class="card-body">

            <!-- Pencarian dan filter -->
            <div class="row mb-3">

                <div class="col-md-6 mb-2">
                    <input
                        type="text"
                        id="cariProduk"
                        class="form-control"
                        placeholder="Cari kode atau nama produk..."
                    >
                </div>

                <div class="col-md-3 mb-2">
                    <select id="filterStok" class="form-select">
                        <option value="">Semua Status Stok</option>
                        <option value="aman">Aman</option>
                        <option value="menipis">Menipis</option>
                        <option value="habis">Habis</option>
                    </select>
                </div>

            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="12%">Foto</th>
                            <th>Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Stok Minimum</th>
                            <th>Status Stok</th>
                        </tr>
                    </thead>

                    <tbody id="tabelPersediaan">

                    <?php
                    $no = 1;
                    $adaProduk = false;

                    foreach ($produk as $p):

                        // Produk nonaktif tidak ditampilkan
                        if (isset($p['status_produk']) && (int)$p['status_produk'] === 0) {
                            continue;
                        }

                        $adaProduk = true;

                        $stok = (int)($p['stok'] ?? 0);
                        $minimum = (int)($p['stok_minimum'] ?? 10);

                        if ($stok <= 0) {
                            $status = 'habis';
                            $badge = 'bg-danger';
                            $label = 'Habis';
                        } elseif ($stok <= $minimum) {
                            $status = 'menipis';
                            $badge = 'bg-warning text-dark';
                            $label = 'Menipis';
                        } else {
                            $status = 'aman';
                            $badge = 'bg-success';
                            $label = 'Aman';
                        }

                        $foto = $p['foto'] ?? '';

                        $lokasiFoto = '../uploads/produk/' . basename($foto);

                        $namaFoto = !empty($foto) && is_file(
                            __DIR__ . '/../uploads/produk/' . basename($foto)
                        ) ? $lokasiFoto : '';
                    ?>

                        <tr
                            class="baris-produk"
                            data-status="<?= $status ?>"
                        >

                            <td><?= $no++ ?></td>

                            <td class="text-center">
                                <?php if ($namaFoto): ?>
                                    <img
                                        src="<?= htmlspecialchars($namaFoto) ?>"
                                        alt="Foto Produk"
                                        style="width:60px;height:60px;object-fit:cover;border-radius:6px;"
                                    >
                                <?php else: ?>
                                    <span class="text-muted">
                                        <i class="bi bi-image fs-3"></i>
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($p['kode_produk'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($p['nama_produk'] ?? '-') ?>
                            </td>

                            <td>
                                Rp <?= number_format((float)($p['harga'] ?? 0), 0, ',', '.') ?>
                            </td>

                            <td>
                                <strong>
                                    <?= number_format($stok, 0, ',', '.') ?>
                                </strong>
                            </td>

                            <td>
                                <?= number_format($minimum, 0, ',', '.') ?>
                            </td>

                            <td>
                                <span class="badge <?= $badge ?>">
                                    <?= $label ?>
                                </span>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (!$adaProduk): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Belum ada produk aktif.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <tr id="tidakDitemukan" style="display:none;">
                        <td colspan="8" class="text-center text-muted">
                            Produk tidak ditemukan.
                        </td>
                    </tr>

                    </tbody>

                </table>

            </div>

            <div class="mt-2 text-muted">
                <small>
                    Status aman: stok di atas minimum.
                    Menipis: stok masih ada tetapi sama dengan atau di bawah minimum.
                    Habis: stok 0.
                </small>
            </div>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const cari = document.getElementById('cariProduk');
    const filter = document.getElementById('filterStok');
    const baris = document.querySelectorAll('.baris-produk');
    const tidakDitemukan = document.getElementById('tidakDitemukan');

    function filterProduk() {

        const kata = cari.value.toLowerCase();
        const status = filter.value;

        let jumlahTampil = 0;

        baris.forEach(function (row) {

            const teks = row.textContent.toLowerCase();
            const statusRow = row.dataset.status;

            const cocokCari = teks.includes(kata);
            const cocokStatus = status === '' || statusRow === status;

            if (cocokCari && cocokStatus) {
                row.style.display = '';
                jumlahTampil++;
            } else {
                row.style.display = 'none';
            }

        });

        tidakDitemukan.style.display =
            jumlahTampil === 0 ? '' : 'none';
    }

    cari.addEventListener('input', filterProduk);
    filter.addEventListener('change', filterProduk);

});
</script>
