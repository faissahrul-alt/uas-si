
<?php
include_once __DIR__ . "/../config.php";

$transaksi = null;
$detail = [];
$pesan = "";

$kode = trim($_GET['kode'] ?? '');
$id_user = (int)($_SESSION['id_user'] ?? 0);

// Pastikan session karyawan tersedia
if (!isset($_SESSION['karyawan']) || $id_user <= 0) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='../index.php';</script>";
    exit;
}

if ($kode !== '') {

    if (preg_match('/^TRX-(\d+)$/i', $kode, $cocok)) {

        $id_penjualan = (int)$cocok[1];

        // Ambil transaksi milik karyawan yang sedang login
        $stmt = mysqli_prepare($conn, "
            SELECT
                p.id_penjualan,
                p.tanggal_penjualan,
                p.total_harga,
                p.metode_pembayaran,
                u.nama AS nama_karyawan
            FROM penjualan p
            LEFT JOIN users u ON p.id_user = u.id_user
            WHERE p.id_penjualan = ?
            AND p.id_user = ?
        ");

        mysqli_stmt_bind_param($stmt, "ii", $id_penjualan, $id_user);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $transaksi = mysqli_fetch_assoc($hasil);

        if ($transaksi) {

            // Ambil rincian produk
            $stmt_detail = mysqli_prepare($conn, "
                SELECT
                    pr.nama_produk,
                    dp.jumlah,
                    dp.harga_satuan,
                    dp.subtotal
                FROM detail_penjualan dp
                JOIN produk pr ON dp.id_produk = pr.id_produk
                WHERE dp.id_penjualan = ?
            ");

            mysqli_stmt_bind_param($stmt_detail, "i", $id_penjualan);
            mysqli_stmt_execute($stmt_detail);

            $hasil_detail = mysqli_stmt_get_result($stmt_detail);
            $detail = mysqli_fetch_all($hasil_detail, MYSQLI_ASSOC);

        } else {
            $pesan = "Transaksi tidak ditemukan atau bukan milik akun Anda.";
        }

    } else {
        $pesan = "Format kode transaksi tidak valid. Contoh: TRX-0001";
    }
}
?>

<style>
.detail-wrapper {
    padding: 10px 0 25px;
}

.detail-header {
    margin-bottom: 22px;
}

.detail-header h3 {
    font-weight: 700;
    margin-bottom: 5px;
}

.search-box {
    background: white;
    padding: 20px;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    margin-bottom: 20px;
}

.search-form {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.search-form input {
    flex: 1;
    min-width: 220px;
    padding: 11px 13px;
    border: 1px solid #ced4da;
    border-radius: 7px;
}

.btn-cari {
    background: #198754;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 7px;
}

.btn-cari:hover {
    background: #146c43;
    color: white;
}

.detail-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 22px;
    margin-bottom: 20px;
}

.detail-card h5 {
    font-weight: 700;
    margin-bottom: 18px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}

.info-item small {
    display: block;
    color: #777;
    margin-bottom: 5px;
}

.info-item strong {
    font-size: 15px;
}

.kode-transaksi {
    color: #198754;
    font-size: 19px !important;
}

.tabel-detail {
    width: 100%;
    border-collapse: collapse;
}

.tabel-detail th,
.tabel-detail td {
    padding: 13px;
    border-bottom: 1px solid #eee;
}

.tabel-detail th {
    background: #f8f9fa;
    font-weight: 600;
}

.tabel-detail td:last-child,
.tabel-detail th:last-child {
    text-align: right;
}

.total-area {
    margin-top: 20px;
    padding-top: 18px;
    border-top: 2px dashed #ddd;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 35px;
}

.total-area span {
    color: #555;
    font-weight: 600;
}

.total-area strong {
    font-size: 23px;
    color: #198754;
}

.btn-cetak {
    background: #198754;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 7px;
}

.btn-cetak:hover {
    background: #146c43;
}

.pesan-transaksi {
    padding: 13px 16px;
    background: #fff3cd;
    color: #856404;
    border-radius: 7px;
    margin-bottom: 20px;
}

.kosong {
    text-align: center;
    padding: 35px 15px;
    color: #777;
}

@media (max-width: 600px) {
    .info-grid {
        grid-template-columns: 1fr;
    }

    .total-area {
        gap: 10px;
        flex-direction: column;
        align-items: flex-end;
    }
}

@media print {
    body * {
        visibility: hidden;
    }

    #bukti-transaksi,
    #bukti-transaksi * {
        visibility: visible;
    }

    #bukti-transaksi {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        border: none;
        box-shadow: none;
    }

    .no-print {
        display: none !important;
    }

    .detail-card {
        border: none;
    }
}
</style>

<div class="detail-wrapper">

    <div class="detail-header">
        <h3>Detail Transaksi</h3>
        <p class="text-secondary">
            Cari dan lihat rincian transaksi penjualan Anda.
        </p>
    </div>

    <!-- PENCARIAN -->
    <div class="search-box no-print">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-search me-2"></i>
            Cari Transaksi
        </h5>

        <form method="GET" action="index.php" class="search-form">

            <input type="hidden" name="page" value="detail_penjualan">

            <input
                type="text"
                name="kode"
                placeholder="Masukkan kode transaksi, contoh TRX-0001"
                value="<?= htmlspecialchars($kode) ?>"
                required
            >

            <button type="submit" class="btn-cari">
                <i class="bi bi-search me-1"></i>
                Cari Transaksi
            </button>

        </form>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="pesan-transaksi">
            <i class="bi bi-exclamation-circle me-2"></i>
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <?php if ($transaksi): ?>

        <div id="bukti-transaksi">

            <!-- INFORMASI TRANSAKSI -->
            <div class="detail-card">

                <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                    <div>
                        <h5 class="mb-1">Informasi Transaksi</h5>
                        <small class="text-secondary">Toko Mirasa Putra</small>
                    </div>

                    <span class="badge text-bg-success">
                        Transaksi Berhasil
                    </span>
                </div>

                <div class="info-grid">

                    <div class="info-item">
                        <small>Kode Transaksi</small>
                        <strong class="kode-transaksi">
                            TRX-<?= str_pad($transaksi['id_penjualan'], 4, '0', STR_PAD_LEFT) ?>
                        </strong>
                    </div>

                    <div class="info-item">
                        <small>Tanggal Transaksi</small>
                        <strong>
                            <?= date('d-m-Y H:i', strtotime($transaksi['tanggal_penjualan'])) ?>
                        </strong>
                    </div>

                    <div class="info-item">
                        <small>Nama Karyawan</small>
                        <strong>
                            <?= htmlspecialchars($transaksi['nama_karyawan'] ?? '-') ?>
                        </strong>
                    </div>

                    <div class="info-item">
                        <small>Metode Pembayaran</small>
                        <strong>
                            <?= htmlspecialchars($transaksi['metode_pembayaran'] ?? '-') ?>
                        </strong>
                    </div>

                </div>

            </div>

            <!-- RINCIAN PRODUK -->
            <div class="detail-card">

                <h5>
                    <i class="bi bi-bag-check me-2"></i>
                    Rincian Produk
                </h5>

                <div style="overflow-x:auto;">

                    <table class="tabel-detail">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Harga Satuan</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (count($detail) > 0): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($detail as $item): ?>

                                    <tr>
                                        <td><?= $no++ ?></td>

                                        <td>
                                            <?= htmlspecialchars($item['nama_produk']) ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?>
                                        </td>

                                        <td>
                                            <?= number_format($item['jumlah'], 0, ',', '.') ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" class="text-center">
                                        Tidak ada rincian produk.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <div class="total-area">
                    <span>Total Pembayaran</span>

                    <strong>
                        Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?>
                    </strong>
                </div>

                <div class="text-center mt-4">
                    <small class="text-secondary">
                        Terima kasih telah berbelanja di Toko Mirasa Putra.
                    </small>
                </div>

            </div>

        </div>

        <!-- TOMBOL CETAK -->
        <div class="d-flex justify-content-end mb-4 no-print">

            <button
                type="button"
                class="btn-cetak"
                onclick="window.print()"
            >
                <i class="bi bi-printer me-2"></i>
                Cetak Bukti Transaksi
            </button>

        </div>

    <?php elseif ($kode === '' && $pesan === ''): ?>

        <div class="detail-card kosong">
            <i class="bi bi-receipt fs-1 d-block mb-3"></i>

            <h5>Belum Ada Transaksi Dipilih</h5>

            <p class="mb-0">
                Masukkan kode transaksi untuk melihat rincian penjualan.
            </p>
        </div>

    <?php endif; ?>

</div>
