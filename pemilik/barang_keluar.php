
<?php
// Pastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek login pemilik
if (!isset($_SESSION['pemilik'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='../index.php';</script>";
    exit;
}

// Koneksi database
if (!isset($db)) {
    require_once __DIR__ . '/../config.php';
    $db = new Database();
}

date_default_timezone_set("Asia/Jakarta");

$pesan = '';
$jenisPesan = 'danger';

// Proses simpan barang keluar
if (isset($_POST['simpan_barang_keluar'])) {

    $idUser = (int) ($_SESSION['id_user'] ?? 0);
    $alasan = trim($_POST['alasan'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    $idProduk = (int) ($_POST['id_produk'] ?? 0);
    $jumlah = (int) ($_POST['jumlah'] ?? 0);

    $daftarAlasan = [
        'Pemakaian',
        'Rusak',
        'Kadaluarsa',
        'Hilang',
        'Lainnya'
    ];

    if ($idUser <= 0) {
        $pesan = 'ID pengguna tidak ditemukan. Silakan login ulang!';
    } elseif (!in_array($alasan, $daftarAlasan, true)) {
        $pesan = 'Silakan pilih alasan barang keluar!';
    } elseif ($idProduk <= 0) {
        $pesan = 'Silakan pilih produk terlebih dahulu!';
    } elseif ($jumlah <= 0) {
        $pesan = 'Jumlah barang keluar harus lebih dari 0!';
    } else {

        try {
            // Ambil produk dan cek stok terbaru
            $produk = $db->get('produk', [
                'id_produk' => $idProduk
            ]);

            if (!$produk || (int)$produk['status_produk'] !== 1) {
                throw new Exception('Produk tidak ditemukan atau sudah tidak aktif!');
            }

            if ((int)$produk['stok'] < $jumlah) {
                throw new Exception(
                    'Stok tidak mencukupi! Stok tersedia hanya ' .
                    $produk['stok'] . ' unit.'
                );
            }

            // Mulai transaksi database
            $db->beginTransaction();

            // Simpan data utama barang keluar
            $simpanHeader = $db->insert('barang_keluar', [
                'id_user' => $idUser,
                'alasan' => $alasan,
                'keterangan' => $keterangan
            ]);

            if (!$simpanHeader) {
                throw new Exception(
                    'Gagal menyimpan transaksi: ' . $db->getLastError()
                );
            }

            $idKeluar = $db->lastInsertId();

            if (!$idKeluar) {
                throw new Exception('ID transaksi barang keluar gagal dibuat!');
            }

            // Simpan detail barang keluar
            $simpanDetail = $db->insert('detail_barang_keluar', [
                'id_keluar' => $idKeluar,
                'id_produk' => $idProduk,
                'jumlah' => $jumlah
            ]);

            if (!$simpanDetail) {
                throw new Exception(
                    'Gagal menyimpan detail: ' . $db->getLastError()
                );
            }

            // Kurangi stok dengan validasi stok terbaru
            $updateStok = $db->execute(
                "UPDATE produk
                 SET stok = stok - ?
                 WHERE id_produk = ?
                 AND stok >= ?
                 AND status_produk = 1",
                [$jumlah, $idProduk, $jumlah]
            );

            if ($updateStok !== 1) {
                throw new Exception(
                    'Stok gagal diperbarui. Silakan periksa stok produk!'
                );
            }

            // Simpan seluruh perubahan
            $db->commit();

            $pesan = 'Barang keluar berhasil disimpan dan stok berhasil diperbarui!';
            $jenisPesan = 'success';

        } catch (Throwable $e) {

            // Batalkan seluruh perubahan jika terjadi error
            $db->rollBack();

            $pesan = $e->getMessage();
            $jenisPesan = 'danger';
        }
    }
}

// Ambil produk aktif
$produkList = $db->sql(
    "SELECT id_produk, kode_produk, nama_produk, stok
     FROM produk
     WHERE status_produk = 1
       AND stok > 0
     ORDER BY nama_produk ASC"
);

// Ambil riwayat barang keluar
$riwayat = $db->sql("
    SELECT
        bk.id_keluar,
        bk.id_user,
        bk.tanggal_keluar,
        bk.alasan,
        bk.keterangan,
        u.nama
    FROM barang_keluar bk
    LEFT JOIN users u ON bk.id_user = u.id_user
    ORDER BY bk.id_keluar DESC
");

// Ambil seluruh detail barang keluar
$detailRiwayat = $db->sql("
    SELECT
        d.id_keluar,
        d.jumlah,
        p.kode_produk,
        p.nama_produk
    FROM detail_barang_keluar d
    LEFT JOIN produk p ON d.id_produk = p.id_produk
    ORDER BY d.id_detail_keluar ASC
");

// Kelompokkan detail berdasarkan transaksi
$detailPerTransaksi = [];

foreach ($detailRiwayat as $detail) {
    $detailPerTransaksi[$detail['id_keluar']][] = $detail;
}
?>

<div class="container-fluid">

    <!-- JUDUL -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Barang Keluar</h3>
        <p class="text-secondary mb-0">
            Catat barang yang keluar agar persediaan stok tetap terpantau.
        </p>
    </div>

    <?php if ($pesan != ''): ?>
        <div class="alert alert-<?= htmlspecialchars($jenisPesan) ?> alert-dismissible fade show">
            <?= htmlspecialchars($pesan) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- FORM BARANG KELUAR -->
    <form method="POST" action="index.php?page=barang-keluar">

        <!-- INFORMASI BARANG KELUAR -->
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header">
                <h5 class="fw-semibold mb-0">
                    <i class="bi bi-info-circle text-success me-2"></i>
                    Informasi Barang Keluar
                </h5>
            </div>

            <div class="card-body p-4">

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Alasan Barang Keluar
                    </label>

                    <select name="alasan" class="form-select" required>
                        <option value="">Pilih Alasan</option>
                        <option value="Pemakaian">Pemakaian</option>
                        <option value="Rusak">Rusak</option>
                        <option value="Kadaluarsa">Kadaluarsa</option>
                        <option value="Hilang">Hilang</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>

                    <div class="form-text">
                        Pilih alasan mengapa barang dikeluarkan.
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label fw-semibold">
                        Keterangan
                        <span class="text-secondary fw-normal">(Opsional)</span>
                    </label>

                    <textarea
                        name="keterangan"
                        class="form-control"
                        rows="3"
                        placeholder="Masukkan keterangan tambahan jika diperlukan"></textarea>
                </div>

            </div>
        </div>

        <!-- DETAIL BARANG -->
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header">
                <h5 class="fw-semibold mb-0">
                    <i class="bi bi-box-seam text-success me-2"></i>
                    Detail Barang Keluar
                </h5>
            </div>

            <div class="card-body p-4">

                <div class="table-responsive">

                    <table class="table align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th style="min-width:250px;">Produk</th>
                                <th style="min-width:180px;">Stok Tersedia</th>
                                <th style="min-width:180px;">Jumlah Keluar</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>

                                <!-- PILIH PRODUK -->
                                <td>
                                    <select
                                        name="id_produk"
                                        id="pilihProdukKeluar"
                                        class="form-select"
                                        required>

                                        <option value="">Pilih Produk</option>

                                        <?php foreach ($produkList as $produk): ?>
                                            <option
                                                value="<?= (int)$produk['id_produk'] ?>"
                                                data-stok="<?= (int)$produk['stok'] ?>">

                                                <?= htmlspecialchars(
                                                    $produk['kode_produk'] . ' - ' .
                                                    $produk['nama_produk']
                                                ) ?>

                                            </option>
                                        <?php endforeach; ?>

                                    </select>
                                </td>

                                <!-- STOK TERSEDIA -->
                                <td>
                                    <span
                                        id="tampilanStokKeluar"
                                        class="badge text-bg-light border text-secondary px-3 py-2">

                                        Belum dipilih

                                    </span>
                                </td>

                                <!-- JUMLAH -->
                                <td>
                                    <input
                                        type="number"
                                        name="jumlah"
                                        id="jumlahKeluar"
                                        class="form-control"
                                        min="1"
                                        step="1"
                                        placeholder="Jumlah"
                                        required>
                                </td>

                            </tr>
                        </tbody>

                    </table>

                </div>

                <div class="form-text mt-3">
                    Pastikan jumlah barang keluar tidak melebihi stok yang tersedia.
                </div>

            </div>
        </div>

        <!-- TOMBOL -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <a href="index.php?page=persediaan" class="btn btn-light border">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

            <button
                type="submit"
                name="simpan_barang_keluar"
                class="btn btn-success px-4">

                <i class="bi bi-check-circle me-1"></i>
                Simpan Barang Keluar

            </button>

        </div>

    </form>

    <!-- RIWAYAT BARANG KELUAR -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header">
            <h5 class="fw-semibold mb-0">
                <i class="bi bi-clock-history text-success me-2"></i>
                Riwayat Barang Keluar
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Pengguna</th>
                            <th>Alasan</th>
                            <th>Detail Barang</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($riwayat)): ?>

                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">
                                    Belum ada riwayat barang keluar.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php $no = 1; ?>

                            <?php foreach ($riwayat as $r): ?>

                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        <?= htmlspecialchars(
                                            date('d-m-Y H:i', strtotime($r['tanggal_keluar']))
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($r['nama'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <span class="badge text-bg-warning">
                                            <?= htmlspecialchars($r['alasan']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php
                                        $daftarDetail = $detailPerTransaksi[$r['id_keluar']] ?? [];
                                        ?>

                                        <?php if (empty($daftarDetail)): ?>
                                            -
                                        <?php else: ?>
                                            <?php foreach ($daftarDetail as $d): ?>
                                                <div class="mb-1">
                                                    <?= htmlspecialchars($d['kode_produk'] ?? '-') ?>
                                                    -
                                                    <?= htmlspecialchars($d['nama_produk'] ?? 'Produk tidak ditemukan') ?>
                                                    <strong>
                                                        (<?= (int)$d['jumlah'] ?> unit)
                                                    </strong>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($r['keterangan'] ?: '-') ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

<!-- JAVASCRIPT STOK -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const pilihProduk = document.getElementById("pilihProdukKeluar");
    const tampilanStok = document.getElementById("tampilanStokKeluar");
    const jumlahKeluar = document.getElementById("jumlahKeluar");

    pilihProduk.addEventListener("change", function () {

        const pilihan = this.options[this.selectedIndex];

        if (this.value === "") {

            tampilanStok.textContent = "Belum dipilih";
            tampilanStok.className =
                "badge text-bg-light border text-secondary px-3 py-2";

            jumlahKeluar.removeAttribute("max");
            jumlahKeluar.value = "";

            return;
        }

        const stok = parseInt(pilihan.dataset.stok);

        tampilanStok.textContent = stok + " unit";

        tampilanStok.className =
            "badge text-bg-success px-3 py-2";

        jumlahKeluar.max = stok;
        jumlahKeluar.value = "";
    });

    jumlahKeluar.addEventListener("input", function () {

        const stokMaksimal = parseInt(this.max || 0);

        if (stokMaksimal > 0 && parseInt(this.value) > stokMaksimal) {
            this.setCustomValidity(
                "Jumlah barang keluar melebihi stok tersedia!"
            );
        } else {
            this.setCustomValidity("");
        }

    });

});
</script>
