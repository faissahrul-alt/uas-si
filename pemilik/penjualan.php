
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['pemilik'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='../index.php';</script>";
    exit;
}

if (!isset($db)) {
    require_once __DIR__ . '/../config.php';
    $db = new Database();
}

date_default_timezone_set('Asia/Jakarta');

$pesan = '';
$jenisPesan = '';

function rupiah($angka)
{
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

function aman($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

/* =========================================
   PROSES SIMPAN PENJUALAN
========================================= */
if (isset($_POST['simpan_penjualan'])) {
    $idUser = (int)($_SESSION['id_user'] ?? 0);
    $metode = trim($_POST['metode_pembayaran'] ?? '');
    $idProdukList = $_POST['id_produk'] ?? [];
    $jumlahList = $_POST['jumlah'] ?? [];

    $metodeValid = ['Tunai', 'Transfer', 'QRIS'];

    try {
        if ($idUser <= 0) {
            throw new Exception('ID pengguna tidak ditemukan. Silakan login ulang.');
        }

        if (!in_array($metode, $metodeValid, true)) {
            throw new Exception('Metode pembayaran tidak valid.');
        }

        if (!is_array($idProdukList) || !is_array($jumlahList)) {
            throw new Exception('Data produk tidak valid.');
        }

        // Gabungkan produk yang sama jika dipilih lebih dari sekali.
        $keranjang = [];

        foreach ($idProdukList as $i => $idProduk) {
            $idProduk = (int)$idProduk;
            $jumlah = (int)($jumlahList[$i] ?? 0);

            if ($idProduk <= 0 || $jumlah <= 0) {
                throw new Exception('Pilih produk dan isi jumlah dengan benar.');
            }

            if (!isset($keranjang[$idProduk])) {
                $keranjang[$idProduk] = 0;
            }

            $keranjang[$idProduk] += $jumlah;
        }

        if (empty($keranjang)) {
            throw new Exception('Tambahkan minimal satu produk.');
        }

        // Ambil harga dan stok langsung dari database.
        $detailTransaksi = [];
        $totalHarga = 0;

        foreach ($keranjang as $idProduk => $jumlah) {
            $produk = $db->get('produk', ['id_produk' => $idProduk]);

            if (!$produk || (int)$produk['status_produk'] !== 1) {
                throw new Exception('Ada produk yang tidak ditemukan atau sudah tidak aktif.');
            }

            $stok = (int)$produk['stok'];
            $harga = (float)$produk['harga'];

            if ($jumlah > $stok) {
                throw new Exception(
                    'Stok ' . $produk['nama_produk'] .
                    ' tidak mencukupi. Stok tersedia: ' . $stok
                );
            }

            $subtotal = $harga * $jumlah;
            $totalHarga += $subtotal;

            $detailTransaksi[] = [
                'id_produk' => $idProduk,
                'jumlah' => $jumlah,
                'harga_satuan' => $harga,
                'subtotal' => $subtotal
            ];
        }

        if ($totalHarga <= 0) {
            throw new Exception('Total penjualan tidak valid.');
        }

        // Simpan transaksi menggunakan database transaction.
        $db->beginTransaction();

        $simpanHeader = $db->execute(
            "INSERT INTO penjualan
                (id_user, total_harga, metode_pembayaran)
             VALUES (?, ?, ?)",
            [$idUser, $totalHarga, $metode]
        );

        if ($simpanHeader === false) {
            throw new Exception('Gagal menyimpan transaksi penjualan.');
        }

        $idPenjualan = $db->lastInsertId();

        if (!$idPenjualan) {
            throw new Exception('ID transaksi penjualan gagal dibuat.');
        }

        foreach ($detailTransaksi as $item) {
            $simpanDetail = $db->execute(
                "INSERT INTO detail_penjualan
                    (id_penjualan, id_produk, jumlah, harga_satuan, subtotal)
                 VALUES (?, ?, ?, ?, ?)",
                [
                    $idPenjualan,
                    $item['id_produk'],
                    $item['jumlah'],
                    $item['harga_satuan'],
                    $item['subtotal']
                ]
            );

            if ($simpanDetail === false) {
                throw new Exception('Gagal menyimpan detail penjualan.');
            }

            // Kurangi stok hanya jika stok masih mencukupi.
            $updateStok = $db->execute(
                "UPDATE produk
                 SET stok = stok - ?
                 WHERE id_produk = ?
                   AND stok >= ?
                   AND status_produk = 1",
                [
                    $item['jumlah'],
                    $item['id_produk'],
                    $item['jumlah']
                ]
            );

            if ($updateStok !== 1) {
                throw new Exception('Stok produk berubah atau tidak mencukupi. Silakan coba lagi.');
            }
        }

        $db->commit();

        $pesan = 'Penjualan berhasil disimpan! Total: ' . rupiah($totalHarga);
        $jenisPesan = 'success';

    } catch (Throwable $e) {
        $db->rollBack();
        $pesan = $e->getMessage();

        if ($pesan === '') {
            $pesan = 'Terjadi kesalahan saat menyimpan penjualan.';
        }

        $jenisPesan = 'danger';
    }
}

/* =========================================
   AMBIL PRODUK AKTIF
========================================= */
 $produkList = $db->sql(
    "SELECT id_produk, kode_produk, nama_produk, harga, stok
     FROM produk
     WHERE status_produk = 1
       AND stok > 0
     ORDER BY nama_produk ASC"
);

/* =========================================
   AMBIL RIWAYAT PENJUALAN
========================================= */
$riwayat = $db->sql(
    "SELECT
        p.id_penjualan,
        p.tanggal_penjualan,
        p.total_harga,
        p.metode_pembayaran,
        u.nama AS nama_pengguna
     FROM penjualan p
     LEFT JOIN users u ON p.id_user = u.id_user
     ORDER BY p.id_penjualan DESC
     LIMIT 100"
);

$detailRiwayat = $db->sql(
    "SELECT
        d.id_penjualan,
        pr.kode_produk,
        pr.nama_produk,
        d.jumlah,
        d.harga_satuan,
        d.subtotal
     FROM detail_penjualan d
     LEFT JOIN produk pr ON d.id_produk = pr.id_produk
     INNER JOIN (
         SELECT id_penjualan
         FROM penjualan
         ORDER BY id_penjualan DESC
         LIMIT 100
     ) terbaru ON terbaru.id_penjualan = d.id_penjualan
     ORDER BY d.id_penjualan DESC"
);

$detailPerPenjualan = [];

foreach ($detailRiwayat as $detail) {
    $detailPerPenjualan[$detail['id_penjualan']][] = $detail;
}
?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-1">
                <i class="bi bi-cart-check me-2"></i>Penjualan
            </h3>
            <p class="text-muted mb-0">Kelola transaksi penjualan produk toko.</p>
        </div>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="alert alert-<?= aman($jenisPesan) ?> alert-dismissible fade show" role="alert">
            <?= aman($pesan) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- FORM PENJUALAN -->
    <div class="card card-primary card-outline mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bi bi-plus-circle me-2"></i>Tambah Transaksi Penjualan
            </h5>
        </div>

        <form method="POST" action="index.php?page=penjualan" id="formPenjualan">
            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select" required>
                            <option value="">-- Pilih Pembayaran --</option>
                            <option value="Tunai">Tunai</option>
                            <option value="Transfer">Transfer</option>
                            <option value="QRIS">QRIS</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label mb-0">Daftar Produk</label>
                    <button type="button" class="btn btn-sm btn-primary" id="tambahBaris">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Produk
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle" id="tabelProduk">
                        <thead class="table-light">
                            <tr>
                                <th style="min-width: 250px;">Produk</th>
                                <th style="min-width: 120px;">Harga</th>
                                <th style="min-width: 100px;">Stok</th>
                                <th style="min-width: 120px;">Jumlah</th>
                                <th style="min-width: 140px;">Subtotal</th>
                                <th width="60">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="daftarProduk">
                            <tr class="baris-produk">
                                <td>
                                    <select name="id_produk[]" class="form-select pilih-produk" required>
                                        <option value="">-- Pilih Produk --</option>
                                        <?php foreach ($produkList as $produk): ?>
                                            <option
                                                value="<?= (int)$produk['id_produk'] ?>"
                                                data-harga="<?= aman($produk['harga']) ?>"
                                                data-stok="<?= (int)$produk['stok'] ?>"
                                            >
                                                <?= aman($produk['kode_produk']) ?> -
                                                <?= aman($produk['nama_produk']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td class="harga-produk">Rp 0</td>
                                <td class="stok-produk">-</td>
                                <td>
                                    <input
                                        type="number"
                                        name="jumlah[]"
                                        class="form-control jumlah-produk"
                                        min="1"
                                        value="1"
                                        required
                                    >
                                </td>
                                <td class="subtotal-produk">Rp 0</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-danger hapus-baris" disabled>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="row justify-content-end mt-3">
                    <div class="col-md-5 col-lg-4">
                        <div class="card bg-light mb-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong class="fs-5">Total Penjualan</strong>
                                    <strong class="fs-5 text-primary" id="totalPenjualan">Rp 0</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card-footer text-end">
                <button type="reset" class="btn btn-secondary" id="resetForm">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </button>
                <button type="submit" name="simpan_penjualan" class="btn btn-success">
                    <i class="bi bi-save me-1"></i>Simpan Penjualan
                </button>
            </div>
        </form>
    </div>

    <!-- RIWAYAT PENJUALAN -->
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bi bi-clock-history me-2"></i>Riwayat Penjualan
            </h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="55">No</th>
                            <th>Tanggal</th>
                            <th>Pengguna</th>
                            <th>Detail Produk</th>
                            <th>Total</th>
                            <th>Metode Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($riwayat)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada transaksi penjualan.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; ?>
                            <?php foreach ($riwayat as $transaksi): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <?= aman(date('d-m-Y H:i', strtotime($transaksi['tanggal_penjualan']))) ?>
                                    </td>
                                    <td><?= aman($transaksi['nama_pengguna'] ?? '-') ?></td>
                                    <td>
                                        <?php
                                        $daftarDetail = $detailPerPenjualan[$transaksi['id_penjualan']] ?? [];
                                        ?>
                                        <?php if (empty($daftarDetail)): ?>
                                            <span class="text-muted">Detail tidak tersedia</span>
                                        <?php else: ?>
                                            <?php foreach ($daftarDetail as $item): ?>
                                                <div class="mb-1">
                                                    <?= aman($item['nama_produk'] ?? 'Produk tidak tersedia') ?>
                                                    <span class="text-muted">
                                                        (<?= (int)$item['jumlah'] ?> x
                                                        <?= rupiah($item['harga_satuan']) ?>)
                                                    </span>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold"><?= rupiah($transaksi['total_harga']) ?></td>
                                    <td>
                                        <?php
                                        $metode = $transaksi['metode_pembayaran'] ?? '-';
                                        $warna = 'secondary';

                                        if ($metode === 'Tunai') {
                                            $warna = 'success';
                                        } elseif ($metode === 'Transfer') {
                                            $warna = 'primary';
                                        } elseif ($metode === 'QRIS') {
                                            $warna = 'info';
                                        }
                                        ?>
                                        <span class="badge bg-<?= $warna ?>">
                                            <?= aman($metode) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <small class="text-muted">Menampilkan maksimal 100 transaksi terbaru.</small>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const daftarProduk = document.getElementById('daftarProduk');
    const tombolTambah = document.getElementById('tambahBaris');
    const totalPenjualan = document.getElementById('totalPenjualan');
    const formPenjualan = document.getElementById('formPenjualan');

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function hitungTotal() {
        let total = 0;

        document.querySelectorAll('.baris-produk').forEach(function (baris) {
            const select = baris.querySelector('.pilih-produk');
            const inputJumlah = baris.querySelector('.jumlah-produk');
            const option = select.options[select.selectedIndex];

            const harga = Number(option?.dataset.harga || 0);
            const stok = Number(option?.dataset.stok || 0);
            const jumlah = Number(inputJumlah.value || 0);

            baris.querySelector('.harga-produk').textContent = formatRupiah(harga);
            baris.querySelector('.stok-produk').textContent =
                select.value ? stok : '-';

            const subtotal = harga * jumlah;
            baris.querySelector('.subtotal-produk').textContent = formatRupiah(subtotal);

            total += subtotal;

            inputJumlah.max = stok > 0 ? stok : 1;
            inputJumlah.setCustomValidity(
                select.value && jumlah > stok
                    ? 'Jumlah melebihi stok yang tersedia.'
                    : ''
            );
        });

        totalPenjualan.textContent = formatRupiah(total);
    }

    function perbaruiTombolHapus() {
        const baris = document.querySelectorAll('.baris-produk');

        baris.forEach(function (item) {
            item.querySelector('.hapus-baris').disabled = baris.length === 1;
        });
    }

    function buatBarisProduk() {
        const barisAwal = document.querySelector('.baris-produk');
        const barisBaru = barisAwal.cloneNode(true);

        barisBaru.querySelector('.pilih-produk').selectedIndex = 0;
        barisBaru.querySelector('.jumlah-produk').value = 1;
        barisBaru.querySelector('.harga-produk').textContent = 'Rp 0';
        barisBaru.querySelector('.stok-produk').textContent = '-';
        barisBaru.querySelector('.subtotal-produk').textContent = 'Rp 0';
        barisBaru.querySelector('.jumlah-produk').setCustomValidity('');

        daftarProduk.appendChild(barisBaru);
        perbaruiTombolHapus();
        hitungTotal();
    }

    tombolTambah.addEventListener('click', buatBarisProduk);

    daftarProduk.addEventListener('change', function (e) {
        if (e.target.classList.contains('pilih-produk')) {
            hitungTotal();
        }
    });

    daftarProduk.addEventListener('input', function (e) {
        if (e.target.classList.contains('jumlah-produk')) {
            hitungTotal();
        }
    });

    daftarProduk.addEventListener('click', function (e) {
        const tombol = e.target.closest('.hapus-baris');

        if (tombol) {
            tombol.closest('.baris-produk').remove();
            perbaruiTombolHapus();
            hitungTotal();
        }
    });

    formPenjualan.addEventListener('reset', function () {
        setTimeout(function () {
            const semuaBaris = document.querySelectorAll('.baris-produk');

            semuaBaris.forEach(function (baris, index) {
                if (index > 0) {
                    baris.remove();
                }
            });

            perbaruiTombolHapus();
            hitungTotal();
        }, 0);
    });

    formPenjualan.addEventListener('submit', function (e) {
        let valid = true;

        document.querySelectorAll('.baris-produk').forEach(function (baris) {
            const select = baris.querySelector('.pilih-produk');
            const jumlah = baris.querySelector('.jumlah-produk');
            const option = select.options[select.selectedIndex];
            const stok = Number(option?.dataset.stok || 0);

            if (!select.value || Number(jumlah.value) <= 0 || Number(jumlah.value) > stok) {
                valid = false;
            }
        });

        if (!valid) {
            e.preventDefault();
            alert('Periksa kembali produk dan jumlahnya. Pastikan jumlah tidak melebihi stok.');
        }
    });

    perbaruiTombolHapus();
    hitungTotal();
});
</script>
