
<?php
include_once __DIR__ . "/../config.php";

// Mengatur tanggal awal dan akhir
$tanggal_awal = $_GET['tanggal_awal'] ?? date('Y-m-01');
$tanggal_akhir = $_GET['tanggal_akhir'] ?? date('Y-m-d');

// Validasi format tanggal
$awal = DateTime::createFromFormat('!Y-m-d', $tanggal_awal);
$akhir = DateTime::createFromFormat('!Y-m-d', $tanggal_akhir);

if (
    !$awal || $awal->format('Y-m-d') !== $tanggal_awal ||
    !$akhir || $akhir->format('Y-m-d') !== $tanggal_akhir
) {
    $tanggal_awal = date('Y-m-01');
    $tanggal_akhir = date('Y-m-d');
}

if ($tanggal_awal > $tanggal_akhir) {
    $tanggal_awal = $tanggal_akhir;
}

// Batas tanggal untuk query
$batas_awal = $tanggal_awal . " 00:00:00";
$batas_akhir = date(
    'Y-m-d',
    strtotime($tanggal_akhir . ' +1 day')
) . " 00:00:00";

// Mengambil ringkasan laporan
$stmt = mysqli_prepare($conn, "
    SELECT
        COUNT(*) AS jumlah_transaksi,
        COALESCE(SUM(total_harga), 0) AS total_pendapatan,
        COALESCE(AVG(total_harga), 0) AS rata_rata
    FROM penjualan
    WHERE tanggal_penjualan >= ?
    AND tanggal_penjualan < ?
");

mysqli_stmt_bind_param($stmt, "ss", $batas_awal, $batas_akhir);
mysqli_stmt_execute($stmt);
$ringkasan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Mengambil daftar transaksi
$stmt = mysqli_prepare($conn, "
    SELECT
        p.id_penjualan,
        p.tanggal_penjualan,
        p.total_harga,
        p.metode_pembayaran,
        u.nama AS nama_karyawan
    FROM penjualan p
    LEFT JOIN users u ON p.id_user = u.id_user
    WHERE p.tanggal_penjualan >= ?
    AND p.tanggal_penjualan < ?
    ORDER BY p.tanggal_penjualan DESC
");

mysqli_stmt_bind_param($stmt, "ss", $batas_awal, $batas_akhir);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
?>

<style>
.laporan-filter {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    align-items: end;
    margin: 20px 0;
    padding: 18px;
    background: #f8f8f8;
    border-radius: 10px;
}

.laporan-filter label {
    display: block;
    margin-bottom: 6px;
}

.laporan-filter input {
    padding: 9px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

.laporan-filter button,
.laporan-filter a,
.btn-cetak {
    padding: 10px 15px;
    border: none;
    border-radius: 6px;
    background: #6c8b69;
    color: white;
    text-decoration: none;
    cursor: pointer;
}

.kartu-laporan {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    margin: 20px 0;
}

.kartu-laporan .kartu {
    padding: 20px;
    border-radius: 10px;
    background: #f5f7f2;
}

.kartu h3 {
    margin: 0 0 10px;
    font-size: 14px;
    font-weight: normal;
}

.kartu p {
    margin: 0;
    font-size: 22px;
    font-weight: bold;
}

.tabel-laporan {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.tabel-laporan th,
.tabel-laporan td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

.tabel-laporan th {
    background: #f5f5f5;
}

@media print {
    .laporan-filter,
    .btn-cetak,
    .tombol-kembali {
        display: none !important;
    }

    .content {
        width: 100%;
        margin: 0;
        padding: 0;
    }
}
</style>

<div class="content">

    <h1>Laporan Penjualan</h1>
    <p>Ringkasan hasil penjualan berdasarkan periode tanggal.</p>

    <div class="tombol-kembali">
<a href="index.php?page=penjualan" class="btn btn-light border mb-3">
    <i class="bi bi-arrow-left me-1"></i>
    Kembali
</a>
    </div>

<!-- FILTER PERIODE -->
<form method="GET" action="index.php" class="laporan-filter">

    <input type="hidden" name="page" value="laporan_penjualan">

    <div>
        <label>Tanggal Awal</label>
        <input
            type="date"
            name="tanggal_awal"
            value="<?= htmlspecialchars($tanggal_awal) ?>"
            required
        >
    </div>

    <div>
        <label>Tanggal Akhir</label>
        <input
            type="date"
            name="tanggal_akhir"
            value="<?= htmlspecialchars($tanggal_akhir) ?>"
            min="<?= htmlspecialchars($tanggal_awal) ?>"
            required
        >
    </div>

    <button type="submit">Tampilkan</button>

    <a href="index.php?page=laporan_penjualan">
        Reset
    </a>

</form>

    <!-- RINGKASAN -->
    <h2>Ringkasan Penjualan</h2>

    <div class="kartu-laporan">

        <div class="kartu">
            <h3>Jumlah Transaksi</h3>
            <p>
                <?= number_format($ringkasan['jumlah_transaksi']) ?>
            </p>
        </div>

        <div class="kartu">
            <h3>Total Pendapatan</h3>
            <p>
                Rp <?= number_format(
                    $ringkasan['total_pendapatan'],
                    0,
                    ',',
                    '.'
                ) ?>
            </p>
        </div>

        <div class="kartu">
            <h3>Rata-rata Transaksi</h3>
            <p>
                Rp <?= number_format(
                    $ringkasan['rata_rata'],
                    0,
                    ',',
                    '.'
                ) ?>
            </p>
        </div>

    </div>

    <!-- DAFTAR TRANSAKSI -->
    <h2>Rincian Penjualan</h2>

    <p>
        Periode:
        <?= date('d-m-Y', strtotime($tanggal_awal)) ?>
        sampai
        <?= date('d-m-Y', strtotime($tanggal_akhir)) ?>
    </p>

    <button class="btn-cetak" onclick="window.print()">
        Cetak Laporan
    </button>

    <div style="overflow-x:auto;">

        <table class="tabel-laporan">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Karyawan</th>
                    <th>Total Harga</th>
                    <th>Pembayaran</th>
                </tr>
            </thead>

            <tbody>

                <?php if (mysqli_num_rows($hasil) > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($row = mysqli_fetch_assoc($hasil)): ?>

                        <tr>
                            <td><?= $no++ ?></td>

                            <td>
                                TRX-<?= str_pad(
                                    $row['id_penjualan'],
                                    4,
                                    '0',
                                    STR_PAD_LEFT
                                ) ?>
                            </td>

                            <td>
                                <?= date(
                                    'd-m-Y H:i',
                                    strtotime($row['tanggal_penjualan'])
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $row['nama_karyawan'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                Rp <?= number_format(
                                    $row['total_harga'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $row['metode_pembayaran'] ?? '-'
                                ) ?>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" style="text-align:center;">
                            Tidak ada penjualan pada periode ini.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>
