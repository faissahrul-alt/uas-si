
<?php
include_once(__DIR__ . "/../config.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pastikan hanya karyawan yang login
if (!isset($_SESSION['karyawan'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='../index.php';</script>";
    exit;
}

// ID karyawan dari session
$id_user = (int)($_SESSION['id_user'] ?? 0);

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

// Batas tanggal query
$batas_awal = $tanggal_awal . " 00:00:00";
$batas_akhir = date(
    'Y-m-d',
    strtotime($tanggal_akhir . ' +1 day')
) . " 00:00:00";

// ==========================================
// RINGKASAN PENJUALAN KARYAWAN
// ==========================================

$stmt = mysqli_prepare($conn, "
    SELECT
        COUNT(*) AS jumlah_transaksi,
        COALESCE(SUM(total_harga), 0) AS total_pendapatan,
        COALESCE(AVG(total_harga), 0) AS rata_rata
    FROM penjualan
    WHERE id_user = ?
    AND tanggal_penjualan >= ?
    AND tanggal_penjualan < ?
");

mysqli_stmt_bind_param(
    $stmt,
    "iss",
    $id_user,
    $batas_awal,
    $batas_akhir
);

mysqli_stmt_execute($stmt);

$ringkasan = mysqli_fetch_assoc(
    mysqli_stmt_get_result($stmt)
);

// ==========================================
// DATA DIAGRAM PENJUALAN
// ==========================================

$stmt = mysqli_prepare($conn, "
    SELECT
        DATE(tanggal_penjualan) AS tanggal,
        SUM(total_harga) AS total
    FROM penjualan
    WHERE id_user = ?
    AND tanggal_penjualan >= ?
    AND tanggal_penjualan < ?
    GROUP BY DATE(tanggal_penjualan)
    ORDER BY tanggal ASC
");

mysqli_stmt_bind_param(
    $stmt,
    "iss",
    $id_user,
    $batas_awal,
    $batas_akhir
);

mysqli_stmt_execute($stmt);

$query_diagram = mysqli_stmt_get_result($stmt);

$data_diagram = [];

while ($row = mysqli_fetch_assoc($query_diagram)) {
    $data_diagram[$row['tanggal']] = (float)$row['total'];
}

// Membuat data tanggal diagram
$diagram = [];

$tanggal_loop = new DateTime($tanggal_awal);
$tanggal_selesai = new DateTime($tanggal_akhir);

while ($tanggal_loop <= $tanggal_selesai) {

    $tanggal = $tanggal_loop->format('Y-m-d');

    $diagram[] = [
        'label' => $tanggal_loop->format('d/m'),
        'total' => $data_diagram[$tanggal] ?? 0
    ];

    $tanggal_loop->modify('+1 day');
}

// Nilai maksimal diagram
$max_diagram = 0;

foreach ($diagram as $data) {
    if ($data['total'] > $max_diagram) {
        $max_diagram = $data['total'];
    }
}

$max_diagram = $max_diagram > 0 ? $max_diagram : 1;

// ==========================================
// RINCIAN TRANSAKSI KARYAWAN
// ==========================================

$stmt = mysqli_prepare($conn, "
    SELECT
        p.id_penjualan,
        p.tanggal_penjualan,
        p.total_harga,
        p.metode_pembayaran,
        u.nama AS nama_karyawan
    FROM penjualan p
    LEFT JOIN users u ON p.id_user = u.id_user
    WHERE p.id_user = ?
    AND p.tanggal_penjualan >= ?
    AND p.tanggal_penjualan < ?
    ORDER BY p.tanggal_penjualan DESC
");

mysqli_stmt_bind_param(
    $stmt,
    "iss",
    $id_user,
    $batas_awal,
    $batas_akhir
);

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
        background: white;
        border: 1px solid #ddd;
        border-radius: 10px;
    }

    .laporan-filter label {
        display: block;
        margin-bottom: 6px;
        font-weight: 500;
    }

    .laporan-filter input {
        padding: 9px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    .laporan-filter button,
    .laporan-filter a,
    .btn-cetak {
        display: inline-block;
        padding: 10px 15px;
        border: none;
        border-radius: 6px;
        background: #198754;
        color: white;
        text-decoration: none;
        cursor: pointer;
    }

    .laporan-filter a {
        background: #6c757d;
    }

    .kartu-laporan {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin: 20px 0;
    }

    .kartu-laporan .kartu {
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 10px;
        background: white;
    }

    .kartu h3 {
        margin: 0 0 12px;
        font-size: 15px;
        font-weight: normal;
        color: #666;
    }

    .kartu p {
        margin: 0;
        font-size: 23px;
        font-weight: bold;
        color: #198754;
    }

    .diagram-card {
        padding: 22px;
        margin: 20px 0;
        border: 1px solid #ddd;
        border-radius: 10px;
        background: white;
    }

    .diagram-card h2 {
        margin-top: 0;
    }

    .diagram-area {
        display: flex;
        align-items: flex-end;
        gap: 10px;
        height: 230px;
        padding: 20px 10px 0;
        border-bottom: 1px solid #ddd;
        overflow-x: auto;
    }

    .diagram-column {
        flex: 1;
        min-width: 40px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
    }

    .diagram-bar {
        width: 65%;
        min-width: 12px;
        max-width: 40px;
        background: #198754;
        border-radius: 5px 5px 0 0;
    }

    .diagram-label {
        margin-top: 8px;
        font-size: 11px;
        white-space: nowrap;
    }

    .diagram-value {
        margin-bottom: 5px;
        font-size: 10px;
        white-space: nowrap;
    }

    .tabel-laporan {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        background: white;
    }

    .tabel-laporan th,
    .tabel-laporan td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }

    .tabel-laporan th {
        background: #f2f2f2;
    }

    .btn-cetak {
        background: #0d6efd;
        margin-bottom: 10px;
    }

    @media (max-width: 700px) {
        .kartu-laporan {
            grid-template-columns: 1fr;
        }

        .diagram-area {
            gap: 8px;
        }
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

        .diagram-card,
        .kartu-laporan .kartu {
            break-inside: avoid;
        }
    }
</style>

<div class="content">

    <h1>Laporan Penjualan</h1>
    <p>Ringkasan hasil penjualan pribadi berdasarkan periode tanggal.</p>

    <!-- FILTER PERIODE -->

    <form method="GET"
          action="index.php"
          class="laporan-filter">

        <input type="hidden"
               name="page"
               value="laporan_penjualan">

        <div>
            <label>Tanggal Awal</label>
            <input
                type="date"
                name="tanggal_awal"
                value="<?= htmlspecialchars($tanggal_awal) ?>"
                max="<?= htmlspecialchars($tanggal_akhir) ?>"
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

    <!-- DIAGRAM PENJUALAN -->

    <div class="diagram-card">

        <h2>Diagram Penjualan</h2>

        <p>
            Periode:
            <?= date('d-m-Y', strtotime($tanggal_awal)) ?>
            sampai
            <?= date('d-m-Y', strtotime($tanggal_akhir)) ?>
        </p>

        <div class="diagram-area">

            <?php foreach ($diagram as $data):

                $tinggi = ($data['total'] / $max_diagram) * 150;

            ?>

                <div class="diagram-column">

                    <div class="diagram-value">
                        <?php
                        if ($data['total'] > 0) {
                            echo number_format(
                                $data['total'],
                                0,
                                ',',
                                '.'
                            );
                        }
                        ?>
                    </div>

                    <div class="diagram-bar"
                         style="height: <?= $tinggi ?>px;">
                    </div>

                    <div class="diagram-label">
                        <?= htmlspecialchars($data['label']) ?>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

    <!-- RINCIAN PENJUALAN -->

    <h2>Rincian Penjualan</h2>

    <p>
        Periode:
        <?= date('d-m-Y', strtotime($tanggal_awal)) ?>
        sampai
        <?= date('d-m-Y', strtotime($tanggal_akhir)) ?>
    </p>

    <button class="btn-cetak" onclick="window.print()">
        <i class="bi bi-printer"></i>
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
                            Belum ada transaksi pada periode ini.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>
