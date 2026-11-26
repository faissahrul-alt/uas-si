<?php
include_once __DIR__ . "/../config.php";

// Mengambil seluruh riwayat penjualan
$query = mysqli_query($conn, "
    SELECT
        p.id_penjualan,
        p.tanggal_penjualan,
        p.total_harga,
        p.metode_pembayaran,
        u.nama AS nama_karyawan
    FROM penjualan p
    LEFT JOIN users u ON p.id_user = u.id_user
    ORDER BY p.tanggal_penjualan DESC
");

if (!$query) {
    die("Gagal mengambil riwayat: " . mysqli_error($conn));
}

$penjualan = mysqli_fetch_all($query, MYSQLI_ASSOC);

// Mengambil seluruh detail produk dari transaksi
$query_detail = mysqli_query($conn, "
    SELECT
        dp.id_penjualan,
        pr.nama_produk,
        dp.jumlah,
        dp.harga_satuan,
        dp.subtotal
    FROM detail_penjualan dp
    JOIN produk pr ON dp.id_produk = pr.id_produk
    ORDER BY dp.id_detail_penjualan ASC
");

if (!$query_detail) {
    die("Gagal mengambil detail: " . mysqli_error($conn));
}

// Mengelompokkan detail berdasarkan transaksi
$detail_penjualan = [];

while ($detail = mysqli_fetch_assoc($query_detail)) {
    $detail_penjualan[$detail['id_penjualan']][] = $detail;
}
?>

<style>
.tabel-riwayat {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.tabel-riwayat th,
.tabel-riwayat td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

.tabel-riwayat th {
    background: #f5f5f5;
}

.btn-detail {
    padding: 7px 14px;
    border: none;
    border-radius: 6px;
    background: #6c8b69;
    color: white;
    cursor: pointer;
}

.btn-detail:hover {
    background: #567453;
}

/* Tampilan pop-up */
.modal-detail {
    display: none;
    position: fixed;
    z-index: 9999;
    inset: 0;
    background: rgba(0,0,0,0.5);
    justify-content: center;
    align-items: center;
    padding: 15px;
}

.modal-box {
    background: white;
    width: 100%;
    max-width: 600px;
    max-height: 85vh;
    overflow-y: auto;
    padding: 25px;
    border-radius: 12px;
    position: relative;
}

.modal-box h2 {
    margin-top: 0;
}

.info-transaksi {
    margin-bottom: 18px;
    line-height: 1.8;
}

.tabel-detail {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.tabel-detail th,
.tabel-detail td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

.tabel-detail th {
    background: #f5f5f5;
}

.total-detail {
    text-align: right;
    font-weight: bold;
    margin-top: 20px;
}

.btn-tutup {
    margin-top: 20px;
    padding: 9px 20px;
    border: none;
    border-radius: 6px;
    background: #777;
    color: white;
    cursor: pointer;
}

.btn-tutup:hover {
    background: #555;
}
</style>

<div class="content">

    <h1>Riwayat Penjualan</h1>
    <p>Daftar seluruh transaksi penjualan.</p>

<a href="index.php?page=penjualan" class="btn btn-light border mb-3">
    <i class="bi bi-arrow-left me-1"></i>
    Kembali
</a>

    <div class="table-container">

        <table class="tabel-riwayat">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Karyawan</th>
                    <th>Total Harga</th>
                    <th>Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($penjualan) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($penjualan as $row): ?>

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

                            <td>
                                <button
                                    type="button"
                                    class="btn-detail"
                                    onclick="bukaDetail('modal-<?= $row['id_penjualan'] ?>')">
                                    Detail
                                </button>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" style="text-align:center;">
                            Belum ada transaksi penjualan.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>
</div>


<!-- POP-UP DETAIL TRANSAKSI -->

<?php foreach ($penjualan as $row): ?>

    <div
        class="modal-detail"
        id="modal-<?= $row['id_penjualan'] ?>"
        onclick="tutupJikaLuar(event, 'modal-<?= $row['id_penjualan'] ?>')">

        <div class="modal-box">

            <h2>Detail Transaksi</h2>

            <div class="info-transaksi">

                <strong>Kode Transaksi:</strong>
                TRX-<?= str_pad(
                    $row['id_penjualan'],
                    4,
                    '0',
                    STR_PAD_LEFT
                ) ?>
                <br>

                <strong>Tanggal:</strong>
                <?= date(
                    'd-m-Y H:i',
                    strtotime($row['tanggal_penjualan'])
                ) ?>
                <br>

                <strong>Karyawan:</strong>
                <?= htmlspecialchars($row['nama_karyawan'] ?? '-') ?>
                <br>

                <strong>Pembayaran:</strong>
                <?= htmlspecialchars($row['metode_pembayaran'] ?? '-') ?>

            </div>

            <h3>Daftar Produk</h3>

            <table class="tabel-detail">

                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $id = $row['id_penjualan'];
                    $daftar_detail = $detail_penjualan[$id] ?? [];
                    ?>

                    <?php if (count($daftar_detail) > 0): ?>

                        <?php foreach ($daftar_detail as $item): ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars($item['nama_produk']) ?>
                                </td>

                                <td>
                                    <?= $item['jumlah'] ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        $item['harga_satuan'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        $item['subtotal'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4">
                                Detail produk tidak ditemukan.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

            <div class="total-detail">
                Total Pembayaran:
                Rp <?= number_format(
                    $row['total_harga'],
                    0,
                    ',',
                    '.'
                ) ?>
            </div>

            <button
                type="button"
                class="btn-tutup"
                onclick="tutupDetail('modal-<?= $row['id_penjualan'] ?>')">
                Tutup
            </button>

        </div>
    </div>

<?php endforeach; ?>


<script>
function bukaDetail(id) {
    document.getElementById(id).style.display = 'flex';
}

function tutupDetail(id) {
    document.getElementById(id).style.display = 'none';
}

function tutupJikaLuar(event, id) {
    if (event.target.id === id) {
        tutupDetail(id);
    }
}
</script>
