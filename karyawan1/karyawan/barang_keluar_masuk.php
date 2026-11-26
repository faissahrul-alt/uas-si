<?php
include_once(__DIR__ . "/../config.php");

// Mengambil riwayat barang masuk
$query_masuk = mysqli_query($conn, "
    SELECT
        bm.tanggal_masuk AS tanggal,
        bm.keterangan,
        p.kode_produk,
        p.nama_produk,
        dbm.jumlah,
        dbm.harga_beli AS harga,
        'masuk' AS jenis
    FROM barang_masuk bm
    JOIN detail_barang_masuk dbm
        ON bm.id_masuk = dbm.id_masuk
    JOIN produk p
        ON dbm.id_produk = p.id_produk
");

// Mengambil riwayat barang keluar
$query_keluar = mysqli_query($conn, "
    SELECT
        bk.tanggal_keluar AS tanggal,
        bk.keterangan,
        p.kode_produk,
        p.nama_produk,
        dbk.jumlah,
        NULL AS harga,
        'keluar' AS jenis
    FROM barang_keluar bk
    JOIN detail_barang_keluar dbk
        ON bk.id_keluar = dbk.id_keluar
    JOIN produk p
        ON dbk.id_produk = p.id_produk
");

// Menggabungkan data masuk dan keluar
$riwayat = [];

if ($query_masuk) {
    while ($data = mysqli_fetch_assoc($query_masuk)) {
        $riwayat[] = $data;
    }
}

if ($query_keluar) {
    while ($data = mysqli_fetch_assoc($query_keluar)) {
        $riwayat[] = $data;
    }
}

// Mengurutkan berdasarkan tanggal terbaru
usort($riwayat, function ($a, $b) {
    return strtotime($b['tanggal']) - strtotime($a['tanggal']);
});
?>

<style>
    .mutasi-container {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-top: 25px;
    }

    .mutasi-card {
        padding: 25px;
        border: 1px solid #ddd;
        border-radius: 12px;
        background: white;
    }

    .mutasi-card h2 {
        margin-top: 0;
    }

    .mutasi-card p {
        color: #666;
    }

    .mutasi-card a {
        display: inline-block;
        padding: 10px 16px;
        margin-top: 10px;
        border-radius: 6px;
        color: white;
        text-decoration: none;
    }

    .btn-masuk {
        background: #198754;
    }

    .btn-keluar {
        background: #dc3545;
    }

    .label-masuk {
        background: #d1e7dd;
        color: #146c43;
        padding: 5px 10px;
        border-radius: 5px;
    }

    .label-keluar {
        background: #f8d7da;
        color: #842029;
        padding: 5px 10px;
        border-radius: 5px;
    }

    .riwayat-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        background: white;
    }

    .riwayat-table th,
    .riwayat-table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }

    .riwayat-table th {
        background: #f2f2f2;
    }

    @media (max-width: 600px) {
        .mutasi-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<h1>Mutasi Stok</h1>
<p>Kelola pencatatan barang masuk dan barang keluar.</p>

<div class="mutasi-container">

    <div class="mutasi-card">
        <h2>Barang Masuk</h2>
        <p>Catat barang yang diterima agar stok produk bertambah.</p>
        <a href="index.php?page=barang_masuk" class="btn-masuk">
            + Tambah Barang Masuk
        </a>
    </div>

    <div class="mutasi-card">
        <h2>Barang Keluar</h2>
        <p>Catat barang yang keluar agar stok produk berkurang.</p>
        <a href="index.php?page=barang_keluar" class="btn-keluar">
            + Tambah Barang Keluar
        </a>
    </div>

</div>

<br>

<h2>Riwayat Mutasi Stok</h2>

<label for="filter_mutasi">Filter Jenis Mutasi:</label>

<select id="filter_mutasi" onchange="filterRiwayat()">
    <option value="semua">Semua</option>
    <option value="masuk">Barang Masuk</option>
    <option value="keluar">Barang Keluar</option>
</select>

<table class="riwayat-table" id="tabel_riwayat">
    <thead>
        <tr>
            <th>Tanggal & Waktu</th>
            <th>Jenis Mutasi</th>
            <th>Kode Produk</th>
            <th>Nama Produk</th>
            <th>Jumlah</th>
            <th>Harga Beli</th>
            <th>Keterangan</th>
        </tr>
    </thead>

    <tbody>

        <?php if (count($riwayat) > 0) { ?>

            <?php foreach ($riwayat as $data) { ?>

                <tr data-jenis="<?php echo $data['jenis']; ?>">

                    <td>
                        <?php
                        echo date('d-m-Y', strtotime($data['tanggal']))
                             . ' | '
                             . date('H:i:s', strtotime($data['tanggal']));
                        ?>
                    </td>

                    <td>
                        <?php if ($data['jenis'] == 'masuk') { ?>
                            <span class="label-masuk">Masuk</span>
                        <?php } else { ?>
                            <span class="label-keluar">Keluar</span>
                        <?php } ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($data['kode_produk']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($data['nama_produk']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($data['jumlah']); ?>
                    </td>

                    <td>
                        <?php
                        if ($data['jenis'] == 'masuk') {
                            echo 'Rp ' . number_format(
                                $data['harga'],
                                0,
                                ',',
                                '.'
                            );
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars(
                            $data['keterangan'] ?? '-'
                        ); ?>
                    </td>

                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="7" style="text-align:center;">
                    Belum ada riwayat mutasi stok.
                </td>
            </tr>

        <?php } ?>

    </tbody>
</table>

<script>
function filterRiwayat() {
    const filter = document.getElementById('filter_mutasi').value;
    const baris = document.querySelectorAll('#tabel_riwayat tbody tr');

    baris.forEach(function(row) {
        const jenis = row.getAttribute('data-jenis');

        if (filter === 'semua' || filter === jenis) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>