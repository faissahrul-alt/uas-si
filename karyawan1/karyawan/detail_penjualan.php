
<?php
include_once __DIR__ . "/../config.php";

$transaksi = null;
$detail = [];
$pesan = "";

$kode = trim($_GET['kode'] ?? '');

if ($kode !== '') {

    // Mengambil angka dari kode TRX-0001
    if (preg_match('/^TRX-(\d+)$/i', $kode, $cocok)) {

        $id_penjualan = (int) $cocok[1];

        // Mengambil transaksi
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
        ");

        mysqli_stmt_bind_param($stmt, "i", $id_penjualan);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $transaksi = mysqli_fetch_assoc($hasil);

        if ($transaksi) {

            // Mengambil produk dalam transaksi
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

            mysqli_stmt_bind_param(
                $stmt_detail,
                "i",
                $id_penjualan
            );

            mysqli_stmt_execute($stmt_detail);

            $hasil_detail = mysqli_stmt_get_result($stmt_detail);
            $detail = mysqli_fetch_all($hasil_detail, MYSQLI_ASSOC);

        } else {
            $pesan = "Transaksi tidak ditemukan.";
        }

    } else {
        $pesan = "Format kode transaksi tidak valid. Contoh: TRX-0001";
    }
}
?>

<style>
.pencarian-transaksi {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin: 20px 0;
}

.pencarian-transaksi input {
    padding: 11px;
    border: 1px solid #ccc;
    border-radius: 7px;
    flex: 1;
    min-width: 200px;
}

.pencarian-transaksi button {
    padding: 11px 18px;
    background: #6c8b69;
    color: white;
    border: none;
    border-radius: 7px;
    cursor: pointer;
}

.kartu-detail {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 22px;
    margin-top: 20px;
}

.tabel-detail {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.tabel-detail th,
.tabel-detail td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

.tabel-detail th {
    background: #f5f5f5;
}

.pesan-transaksi {
    padding: 12px;
    background: #fff2e8;
    border-radius: 7px;
    margin-top: 15px;
}
</style>

<div class="content">

    <h1>Detail Transaksi</h1>
    <p>Cari transaksi berdasarkan kode transaksi.</p>

<a href="index.php?page=penjualan" class="btn btn-light border mb-3">
    <i class="bi bi-arrow-left me-1"></i>
    Kembali
</a>

    <!-- FORM PENCARIAN -->
    <form method="GET" action="index.php"
          class="pencarian-transaksi">

        <input
            type="hidden"
            name="page"
            value="detail_penjualan"
        >

        <input
            type="text"
            name="kode"
            placeholder="Contoh: TRX-0001"
            value="<?= htmlspecialchars($kode) ?>"
            required
        >

        <button type="submit">Cari Transaksi</button>

    </form>

    <?php if ($pesan !== ''): ?>

        <div class="pesan-transaksi">
            <?= htmlspecialchars($pesan) ?>
        </div>

    <?php endif; ?>


    <!-- HASIL DETAIL TRANSAKSI -->
    <?php if ($transaksi): ?>

        <div class="kartu-detail">

            <h2>Informasi Transaksi</h2>

            <p>
                <strong>Kode:</strong>
                TRX-<?= str_pad(
                    $transaksi['id_penjualan'],
                    4,
                    '0',
                    STR_PAD_LEFT
                ) ?>
            </p>

            <p>
                <strong>Tanggal:</strong>
                <?= date(
                    'd-m-Y H:i',
                    strtotime($transaksi['tanggal_penjualan'])
                ) ?>
            </p>

            <p>
                <strong>Karyawan:</strong>
                <?= htmlspecialchars(
                    $transaksi['nama_karyawan'] ?? '-'
                ) ?>
            </p>

            <p>
                <strong>Pembayaran:</strong>
                <?= htmlspecialchars(
                    $transaksi['metode_pembayaran'] ?? '-'
                ) ?>
            </p>

            <h3>Daftar Produk</h3>

            <div style="overflow-x:auto;">

                <table class="tabel-detail">

                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($detail as $item): ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars(
                                        $item['nama_produk']
                                    ) ?>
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

                    </tbody>

                </table>

            </div>

            <h3 style="text-align:right; margin-top:20px;">
                Total:
                Rp <?= number_format(
                    $transaksi['total_harga'],
                    0,
                    ',',
                    '.'
                ) ?>
            </h3>

        </div>

    <?php endif; ?>

</div>
