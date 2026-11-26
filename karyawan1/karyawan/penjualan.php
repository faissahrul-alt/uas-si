<?php
include_once(__DIR__ . "/../config.php");

// ==========================================
// RINGKASAN PENJUALAN HARI INI
// ==========================================

$tanggal_hari_ini = date('Y-m-d');

$query_ringkasan = mysqli_query($conn, "
    SELECT
        COUNT(*) AS jumlah_transaksi,
        COALESCE(SUM(total_harga), 0) AS total_penjualan
    FROM penjualan
    WHERE DATE(tanggal_penjualan) = '$tanggal_hari_ini'
");

$ringkasan = mysqli_fetch_assoc($query_ringkasan);

$jumlah_transaksi = $ringkasan['jumlah_transaksi'] ?? 0;
$total_penjualan = $ringkasan['total_penjualan'] ?? 0;


// ==========================================
// DIAGRAM PENJUALAN 7 HARI
// ==========================================

$awal_minggu = date('Y-m-d', strtotime('monday this week'));

$query_mingguan = mysqli_query($conn, "
    SELECT
        DATE(tanggal_penjualan) AS tanggal,
        SUM(total_harga) AS total
    FROM penjualan
    WHERE tanggal_penjualan >= '$awal_minggu 00:00:00'
      AND tanggal_penjualan <= '$tanggal_hari_ini 23:59:59'
    GROUP BY DATE(tanggal_penjualan)
");

$data_mingguan = [];

if ($query_mingguan) {
    while ($row = mysqli_fetch_assoc($query_mingguan)) {
        $data_mingguan[$row['tanggal']] = $row['total'];
    }
}

$nama_hari = [
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu',
    'Sunday' => 'Minggu'
];

$diagram_mingguan = [];

for ($i = 0; $i < 7; $i++) {
    $tanggal = date('Y-m-d', strtotime($awal_minggu . " +$i days"));
    $hari = date('l', strtotime($tanggal));

    $diagram_mingguan[] = [
        'label' => $nama_hari[$hari],
        'total' => $data_mingguan[$tanggal] ?? 0
    ];
}


// ==========================================
// DIAGRAM PENJUALAN 1 BULAN
// ==========================================

$awal_bulan = date('Y-m-01');
$jumlah_hari_bulan = date('t');

$query_bulanan = mysqli_query($conn, "
    SELECT
        DATE(tanggal_penjualan) AS tanggal,
        SUM(total_harga) AS total
    FROM penjualan
    WHERE tanggal_penjualan >= '$awal_bulan 00:00:00'
      AND tanggal_penjualan <= '$tanggal_hari_ini 23:59:59'
    GROUP BY DATE(tanggal_penjualan)
");

$data_bulanan = [];

if ($query_bulanan) {
    while ($row = mysqli_fetch_assoc($query_bulanan)) {
        $data_bulanan[$row['tanggal']] = $row['total'];
    }
}

$diagram_bulanan = [];

for ($i = 1; $i <= $jumlah_hari_bulan; $i++) {
    $tanggal = date('Y-m-d', strtotime($awal_bulan . " +" . ($i - 1) . " days"));

    // Hari yang belum terjadi tidak ditampilkan
    if ($tanggal > $tanggal_hari_ini) {
        break;
    }

    $diagram_bulanan[] = [
        'label' => $i,
        'total' => $data_bulanan[$tanggal] ?? 0
    ];
}


// ==========================================
// TRANSAKSI TERBARU HARI INI
// ==========================================

$query_transaksi = mysqli_query($conn, "
    SELECT
        id_penjualan,
        tanggal_penjualan,
        total_harga,
        metode_pembayaran
    FROM penjualan
    WHERE DATE(tanggal_penjualan) = '$tanggal_hari_ini'
    ORDER BY tanggal_penjualan DESC
    LIMIT 5
");


// ==========================================
// MENCARI NILAI TERBESAR DI DIAGRAM
// ==========================================

$max_mingguan = 0;

foreach ($diagram_mingguan as $data) {
    if ($data['total'] > $max_mingguan) {
        $max_mingguan = $data['total'];
    }
}

$max_bulanan = 0;

foreach ($diagram_bulanan as $data) {
    if ($data['total'] > $max_bulanan) {
        $max_bulanan = $data['total'];
    }
}

// Menghindari pembagian dengan nol
$max_mingguan = $max_mingguan > 0 ? $max_mingguan : 1;
$max_bulanan = $max_bulanan > 0 ? $max_bulanan : 1;
?>

<style>
    .penjualan-container {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-top: 25px;
    }

    .penjualan-card {
        padding: 25px;
        border: 1px solid #ddd;
        border-radius: 12px;
        background: white;
        transition: 0.2s;
    }

    .penjualan-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .penjualan-card h2 {
        margin-top: 0;
    }

    .penjualan-card p {
        color: #666;
    }

    .penjualan-card a {
        display: inline-block;
        padding: 10px 16px;
        margin-top: 10px;
        border-radius: 6px;
        color: white;
        text-decoration: none;
    }

    .btn-transaksi {
        background: #198754;
    }

    .btn-riwayat {
        background: #0d6efd;
    }

    .btn-laporan {
        background: #d97706;
    }

    .btn-detail {
        background: #6f42c1;
    }

    .ringkasan-container {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .ringkasan-card {
        background: white;
        border: 1px solid #ddd;
        border-radius: 12px;
        padding: 25px;
    }

    .ringkasan-card p {
        color: #666;
        margin-bottom: 10px;
    }

    .ringkasan-card h2 {
        margin: 0;
    }

    .diagram-card {
        background: white;
        border: 1px solid #ddd;
        border-radius: 12px;
        padding: 25px;
        margin-top: 20px;
    }

    .diagram-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .diagram-header h2 {
        margin: 0;
    }

    .diagram-filter {
        display: flex;
        gap: 8px;
    }

    .diagram-filter button {
        padding: 9px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        cursor: pointer;
        background: white;
    }

    .diagram-filter button.active {
        background: #198754;
        color: white;
        border-color: #198754;
    }

    .diagram-area {
        display: flex;
        align-items: flex-end;
        gap: 12px;
        height: 250px;
        padding: 20px 10px 0;
        margin-top: 20px;
        border-bottom: 1px solid #ddd;
        overflow-x: auto;
    }

    .diagram-column {
        flex: 1;
        min-width: 35px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
    }

    .diagram-bar {
        width: 70%;
        min-width: 12px;
        max-width: 45px;
        background: #198754;
        border-radius: 6px 6px 0 0;
        transition: height 0.3s;
    }

    .diagram-label {
        font-size: 12px;
        margin-top: 8px;
        white-space: nowrap;
    }

    .diagram-value {
        font-size: 10px;
        margin-bottom: 5px;
        white-space: nowrap;
    }

    .transaksi-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        background: white;
    }

    .transaksi-table th,
    .transaksi-table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }

    .transaksi-table th {
        background: #f2f2f2;
    }

    @media (max-width: 600px) {
        .penjualan-container,
        .ringkasan-container {
            grid-template-columns: 1fr;
        }

        .diagram-area {
            gap: 8px;
        }
    }
</style>


<h1>Penjualan</h1>
<p>Kelola transaksi dan pantau penjualan toko.</p>


<!-- MENU PENJUALAN -->

<div class="penjualan-container">

    <div class="penjualan-card">
        <h2>Transaksi Baru</h2>
        <p>Mulai transaksi penjualan produk kepada pelanggan.</p>

        <a href="index.php?page=transaksi_baru"
           class="btn-transaksi">
            + Transaksi Baru
        </a>
    </div>

    <div class="penjualan-card">
        <h2>Riwayat Penjualan</h2>
        <p>Lihat daftar transaksi penjualan yang telah dilakukan.</p>

        <a href="index.php?page=riwayat_penjualan"
           class="btn-riwayat">
            Lihat Riwayat
        </a>
    </div>

    <div class="penjualan-card">
        <h2>Laporan Penjualan</h2>
        <p>Lihat ringkasan dan laporan hasil penjualan toko.</p>

        <a href="index.php?page=laporan_penjualan"
           class="btn-laporan">
            Lihat Laporan
        </a>
    </div>

    <div class="penjualan-card">
        <h2>Detail Transaksi</h2>
        <p>Lihat rincian produk dalam transaksi penjualan.</p>

        <a href="index.php?page=detail_penjualan"
           class="btn-detail">
            Lihat Detail
        </a>
    </div>

</div>


<!-- RINGKASAN HARI INI -->

<br>

<h2>Ringkasan Hari Ini</h2>

<div class="ringkasan-container">

    <div class="ringkasan-card">
        <p>Jumlah Transaksi</p>

        <h2>
            <?php echo $jumlah_transaksi; ?> Transaksi
        </h2>
    </div>

    <div class="ringkasan-card">
        <p>Total Penjualan</p>

        <h2>
            Rp <?php echo number_format($total_penjualan, 0, ',', '.'); ?>
        </h2>
    </div>

</div>


<!-- DIAGRAM PENJUALAN -->

<div class="diagram-card">

    <div class="diagram-header">

        <h2>Diagram Penjualan</h2>

        <div class="diagram-filter">

            <button type="button"
                    id="btn_mingguan"
                    class="active"
                    onclick="tampilkanDiagram('mingguan')">
                7 Hari
            </button>

            <button type="button"
                    id="btn_bulanan"
                    onclick="tampilkanDiagram('bulanan')">
                1 Bulan
            </button>

        </div>

    </div>


    <!-- DIAGRAM 7 HARI -->

    <div id="diagram_mingguan" class="diagram-area">

        <?php foreach ($diagram_mingguan as $data) {

            $tinggi = ($data['total'] / $max_mingguan) * 180;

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
                     style="height: <?php echo $tinggi; ?>px;">
                </div>

                <div class="diagram-label">
                    <?php echo $data['label']; ?>
                </div>

            </div>

        <?php } ?>

    </div>


    <!-- DIAGRAM 1 BULAN -->

    <div id="diagram_bulanan"
         class="diagram-area"
         style="display:none;">

        <?php foreach ($diagram_bulanan as $data) {

            $tinggi = ($data['total'] / $max_bulanan) * 180;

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
                     style="height: <?php echo $tinggi; ?>px;">
                </div>

                <div class="diagram-label">
                    <?php echo $data['label']; ?>
                </div>

            </div>

        <?php } ?>

    </div>

</div>


<!-- TRANSAKSI TERBARU -->

<br>

<h2>Transaksi Terbaru Hari Ini</h2>

<table class="transaksi-table">

    <thead>
        <tr>
            <th>Tanggal & Waktu</th>
            <th>No. Transaksi</th>
            <th>Total</th>
            <th>Metode Pembayaran</th>
        </tr>
    </thead>

    <tbody>

        <?php if ($query_transaksi && mysqli_num_rows($query_transaksi) > 0) { ?>

            <?php while ($data = mysqli_fetch_assoc($query_transaksi)) { ?>

                <tr>

                    <td>
                        <?php
                        echo date(
                            'd-m-Y | H:i:s',
                            strtotime($data['tanggal_penjualan'])
                        );
                        ?>
                    </td>

                    <td>
                        TRX-<?php echo str_pad(
                            $data['id_penjualan'],
                            4,
                            '0',
                            STR_PAD_LEFT
                        ); ?>
                    </td>

                    <td>
                        Rp <?php echo number_format(
                            $data['total_harga'],
                            0,
                            ',',
                            '.'
                        ); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars(
                            $data['metode_pembayaran'] ?? '-'
                        ); ?>
                    </td>

                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="4" style="text-align:center;">
                    Belum ada transaksi penjualan hari ini.
                </td>
            </tr>

        <?php } ?>

    </tbody>

</table>


<!-- JAVASCRIPT DIAGRAM -->

<script>

function tampilkanDiagram(jenis) {

    const diagramMingguan =
        document.getElementById('diagram_mingguan');

    const diagramBulanan =
        document.getElementById('diagram_bulanan');

    const btnMingguan =
        document.getElementById('btn_mingguan');

    const btnBulanan =
        document.getElementById('btn_bulanan');


    if (jenis === 'mingguan') {

        diagramMingguan.style.display = 'flex';
        diagramBulanan.style.display = 'none';

        btnMingguan.classList.add('active');
        btnBulanan.classList.remove('active');

    } else {

        diagramMingguan.style.display = 'none';
        diagramBulanan.style.display = 'flex';

        btnMingguan.classList.remove('active');
        btnBulanan.classList.add('active');

    }

}

</script>