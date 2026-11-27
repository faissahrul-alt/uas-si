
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

$pesan = '';
$berhasil = false;

// =====================================
// PROSES SIMPAN BARANG MASUK
// =====================================
if (isset($_POST['simpan_barang_masuk'])) {

    $idUser = (int)($_SESSION['id_user'] ?? 0);
    $keterangan = trim($_POST['keterangan'] ?? '');

    $tipeProduk = $_POST['tipe_produk'] ?? [];
    $idProduk = $_POST['id_produk'] ?? [];
    $jumlah = $_POST['jumlah'] ?? [];
    $hargaBeli = $_POST['harga_beli'] ?? [];

    $idKategoriBaru = $_POST['id_kategori_baru'] ?? [];
    $kodeBaru = $_POST['kode_produk_baru'] ?? [];
    $namaBaru = $_POST['nama_produk_baru'] ?? [];
    $deskripsiBaru = $_POST['deskripsi_baru'] ?? [];
    $hargaJualBaru = $_POST['harga_jual_baru'] ?? [];

    if ($idUser <= 0) {
        $pesan = "ID pengguna tidak ditemukan. Silakan login ulang.";
    } elseif (
        empty($tipeProduk) ||
        count($tipeProduk) !== count($jumlah) ||
        count($tipeProduk) !== count($hargaBeli)
    ) {
        $pesan = "Data produk belum lengkap.";
    } else {

        try {
            $db->beginTransaction();

            // Simpan transaksi utama
            $simpanHeader = $db->insert("barang_masuk", [
                'id_user' => $idUser,
                'keterangan' => $keterangan !== '' ? $keterangan : null
            ]);

            if (!$simpanHeader) {
                throw new Exception($db->getLastError() ?: "Gagal menyimpan transaksi.");
            }

            $idMasuk = (int)$db->lastInsertId();

            if ($idMasuk <= 0) {
                throw new Exception("ID transaksi gagal dibuat.");
            }

            $totalProduk = 0;
            $kodeTerpakai = [];

            foreach ($tipeProduk as $i => $tipe) {

                $qty = (int)($jumlah[$i] ?? 0);
                $harga = (float)($hargaBeli[$i] ?? 0);

                if ($qty <= 0 || $harga < 0) {
                    throw new Exception("Jumlah atau harga beli tidak valid.");
                }

                // =====================================
                // JIKA PRODUK LAMA
                // =====================================
                if ($tipe === 'lama') {

                    $id = (int)($idProduk[$i] ?? 0);

                    if ($id <= 0) {
                        throw new Exception("Silakan pilih produk yang sudah tersedia.");
                    }

                    $produk = $db->get("produk", [
                        'id_produk' => $id
                    ]);

                    if (!$produk) {
                        throw new Exception("Produk tidak ditemukan.");
                    }

                    if (
                        isset($produk['status_produk']) &&
                        (int)$produk['status_produk'] !== 1
                    ) {
                        throw new Exception(
                            "Produk " . $produk['nama_produk'] . " tidak aktif."
                        );
                    }

                // =====================================
                // JIKA PRODUK BARU
                // =====================================
                } elseif ($tipe === 'baru') {

                    $kategori = (int)($idKategoriBaru[$i] ?? 0);
                    $kode = trim($kodeBaru[$i] ?? '');
                    $nama = trim($namaBaru[$i] ?? '');
                    $deskripsi = trim($deskripsiBaru[$i] ?? '');
                    $hargaJual = (float)($hargaJualBaru[$i] ?? 0);

                    if ($kategori <= 0) {
                        throw new Exception("Pilih kategori untuk produk baru.");
                    }

                    if ($kode === '' || $nama === '') {
                        throw new Exception("Kode dan nama produk baru wajib diisi.");
                    }

                    if ($hargaJual <= 0) {
                        throw new Exception("Harga jual produk baru harus lebih dari 0.");
                    }

                    // Pastikan kategori tersedia
                    $cekKategori = $db->get("kategori", [
                        'id_kategori' => $kategori
                    ]);

                    if (!$cekKategori) {
                        throw new Exception("Kategori produk tidak ditemukan.");
                    }

                    // Cek kode produk yang sudah digunakan
                    if (isset($kodeTerpakai[strtolower($kode)])) {
                        throw new Exception("Kode produk $kode digunakan lebih dari sekali.");
                    }

                    $cekKode = $db->get("produk", [
                        'kode_produk' => $kode
                    ]);

                    if ($cekKode) {
                        throw new Exception("Kode produk $kode sudah digunakan.");
                    }

                    $kodeTerpakai[strtolower($kode)] = true;

                    // Buat produk baru dengan stok awal 0
                    $simpanProduk = $db->insert("produk", [
                        'id_kategori' => $kategori,
                        'kode_produk' => $kode,
                        'nama_produk' => $nama,
                        'deskripsi' => $deskripsi !== '' ? $deskripsi : null,
                        'harga' => $hargaJual,
                        'stok' => 0
                    ]);

                    if (!$simpanProduk) {
                        throw new Exception(
                            $db->getLastError() ?: "Gagal menambahkan produk baru."
                        );
                    }

                    $id = (int)$db->lastInsertId();

                    if ($id <= 0) {
                        throw new Exception("ID produk baru gagal dibuat.");
                    }

                    $produk = [
                        'id_produk' => $id,
                        'nama_produk' => $nama
                    ];

                } else {
                    throw new Exception("Jenis produk tidak valid.");
                }

                // =====================================
                // SIMPAN DETAIL BARANG MASUK
                // =====================================
                $simpanDetail = $db->insert("detail_barang_masuk", [
                    'id_masuk' => $idMasuk,
                    'id_produk' => $id,
                    'jumlah' => $qty,
                    'harga_beli' => $harga
                ]);

                if (!$simpanDetail) {
                    throw new Exception(
                        $db->getLastError() ?: "Gagal menyimpan detail barang masuk."
                    );
                }

                // =====================================
                // TAMBAHKAN STOK PRODUK
                // =====================================
                $updateStok = $db->execute(
                    "UPDATE produk SET stok = stok + ? WHERE id_produk = ?",
                    [$qty, $id]
                );

                if ($updateStok === false || $updateStok < 1) {
                    throw new Exception(
                        "Gagal memperbarui stok " . $produk['nama_produk']
                    );
                }

                $totalProduk++;
            }

            if ($totalProduk === 0) {
                throw new Exception("Belum ada produk yang dimasukkan.");
            }

            $db->commit();
            $berhasil = true;

        } catch (Throwable $e) {

            $db->rollBack();
            $pesan = "Gagal menyimpan barang masuk: " . $e->getMessage();
        }
    }

    if ($berhasil) {
        echo "<script>
            alert('Transaksi berhasil! Produk dan stok sudah diperbarui.');
            window.location.href='./?page=barang-masuk';
        </script>";
    } elseif ($pesan !== '') {
        echo "<script>alert(" . json_encode($pesan) . ");</script>";
    }
}

// =====================================
// AMBIL PRODUK AKTIF
// =====================================
$produkList = $db->sql("
    SELECT id_produk, kode_produk, nama_produk, harga, stok
    FROM produk
    WHERE status_produk = 1
    ORDER BY nama_produk ASC
");

// =====================================
// AMBIL KATEGORI
// =====================================
$kategoriList = $db->show("kategori");

// =====================================
// RIWAYAT BARANG MASUK
// =====================================
$riwayat = $db->sql("
    SELECT
        bm.id_masuk,
        bm.id_user,
        bm.tanggal_masuk,
        bm.keterangan,
        COUNT(dbm.id_detail_masuk) AS jumlah_jenis,
        COALESCE(SUM(dbm.jumlah), 0) AS total_barang
    FROM barang_masuk bm
    LEFT JOIN detail_barang_masuk dbm
        ON bm.id_masuk = dbm.id_masuk
    GROUP BY
        bm.id_masuk,
        bm.id_user,
        bm.tanggal_masuk,
        bm.keterangan
    ORDER BY bm.id_masuk DESC
");
?>

<style>
.barang-masuk-card {
    border-radius: 12px;
    overflow: hidden;
}

.barang-masuk-card .card-header {
    padding: 18px 22px;
}

.barang-masuk-card .card-body {
    padding: 22px;
}

.produk-row {
    background: #f8f9fa;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 17px;
    margin-bottom: 14px;
}

.produk-row .form-label {
    font-weight: 600;
    font-size: 13px;
}

.form-produk-baru {
    background: #fff;
    border: 1px dashed #198754;
    border-radius: 9px;
    padding: 15px;
    margin-top: 15px;
}

.btn-hapus-produk {
    margin-top: 29px;
}

.table th {
    white-space: nowrap;
}

@media(max-width:767px) {
    .barang-masuk-card .card-body {
        padding: 15px;
    }

    .btn-hapus-produk {
        margin-top: 0;
    }
}
</style>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="mb-1">
                <i class="bi bi-box-arrow-in-down text-success me-2"></i>
                Barang Masuk
            </h3>
            <p class="text-secondary mb-0">
                Catat barang masuk, tambah produk baru, dan perbarui stok otomatis.
            </p>
        </div>
    </div>

    <!-- FORM TRANSAKSI -->
    <div class="card card-success card-outline barang-masuk-card mb-4">

        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bi bi-plus-circle me-2"></i>
                Tambah Transaksi Barang Masuk
            </h5>
        </div>

        <div class="card-body">

            <form method="POST" id="formBarangMasuk">

                <div class="mb-3">
                    <label class="form-label">Keterangan Transaksi</label>
                    <textarea
                        name="keterangan"
                        class="form-control"
                        rows="2"
                        placeholder="Contoh: Pembelian stok dari pemasok"
                    ></textarea>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Daftar Produk</h6>

                    <button
                        type="button"
                        class="btn btn-sm btn-success"
                        onclick="tambahProduk()"
                    >
                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Baris
                    </button>
                </div>

                <div id="daftarProduk">

                    <div class="produk-row">

                        <div class="row align-items-end">

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Jenis Produk</label>
                                <select name="tipe_produk[]" class="form-select tipe-produk" onchange="ubahJenisProduk(this)">
                                    <option value="lama">Produk Sudah Ada</option>
                                    <option value="baru">Tambah Produk Baru</option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3 bagian-produk-lama">
                                <label class="form-label">Pilih Produk</label>
                                <select name="id_produk[]" class="form-select input-produk-lama">
                                    <option value="">-- Pilih Produk --</option>
                                    <?php foreach ($produkList as $produk): ?>
                                        <option value="<?= (int)$produk['id_produk']; ?>">
                                            <?= htmlspecialchars($produk['kode_produk']); ?>
                                            - <?= htmlspecialchars($produk['nama_produk']); ?>
                                            (Stok: <?= (int)$produk['stok']; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3 bagian-jumlah">
                                <label class="form-label">Jumlah Masuk</label>
                                <input
                                    type="number"
                                    name="jumlah[]"
                                    class="form-control"
                                    min="1"
                                    placeholder="Jumlah"
                                    required
                                >
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Harga Beli per Produk</label>
                                <input
                                    type="number"
                                    name="harga_beli[]"
                                    class="form-control"
                                    min="0"
                                    step="0.01"
                                    placeholder="Contoh: 5000"
                                    required
                                >
                            </div>

                            <div class="col-md-12 bagian-produk-baru" style="display:none;">

                                <div class="form-produk-baru">

                                    <h6 class="text-success fw-bold mb-3">
                                        <i class="bi bi-box-seam me-2"></i>
                                        Data Produk Baru
                                    </h6>

                                    <div class="row">

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Kategori</label>
                                            <select name="id_kategori_baru[]" class="form-select input-kategori-baru" disabled>
                                                <option value="">-- Pilih Kategori --</option>
                                                <?php foreach ($kategoriList as $kategori): ?>
                                                    <option value="<?= (int)$kategori['id_kategori']; ?>">
                                                        <?= htmlspecialchars($kategori['nama_kategori']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Kode Produk</label>
                                            <input
                                                type="text"
                                                name="kode_produk_baru[]"
                                                class="form-control input-kode-baru"
                                                placeholder="Contoh: BRG001"
                                                disabled
                                            >
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Nama Produk</label>
                                            <input
                                                type="text"
                                                name="nama_produk_baru[]"
                                                class="form-control input-nama-baru"
                                                placeholder="Nama produk"
                                                disabled
                                            >
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Harga Jual</label>
                                            <input type="number"
                                                 name="harga_jual_baru[]"
                                                class="form-control"
                                                min="0"
                                                step="0.01"
                                                 placeholder="Contoh: 5500 atau 5500.50"
                                                >
                                            
                                        </div>

                                        <div class="col-md-8 mb-3">
                                            <label class="form-label">Deskripsi Produk</label>
                                            <textarea
                                                name="deskripsi_baru[]"
                                                class="form-control"
                                                rows="2"
                                                placeholder="Deskripsi produk (boleh kosong)"
                                                disabled
                                            ></textarea>
                                        </div>

                                    </div>

                                    <small class="text-secondary">
                                        Stok awal produk akan otomatis mengikuti jumlah barang masuk.
                                    </small>

                                </div>

                            </div>

                            <div class="col-md-1">
                                <button
                                    type="button"
                                    class="btn btn-outline-danger w-100 btn-hapus-produk"
                                    onclick="hapusProduk(this)"
                                    disabled
                                >
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                        </div>

                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-end">
                    <button
                        type="submit"
                        name="simpan_barang_masuk"
                        class="btn btn-success px-4"
                    >
                        <i class="bi bi-save me-2"></i>
                        Simpan Barang Masuk
                    </button>
                </div>

            </form>

        </div>
    </div>

    <!-- RIWAYAT -->
    <div class="card card-outline card-primary barang-masuk-card">

        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bi bi-clock-history me-2"></i>
                Riwayat Barang Masuk
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>ID Transaksi</th>
                            <th>Tanggal Masuk</th>
                            <th>Jumlah Jenis Produk</th>
                            <th>Total Barang</th>
                            <th>Keterangan</th>
                            <th width="100">Detail</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($riwayat)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-4">
                                    Belum ada transaksi barang masuk.
                                </td>
                            </tr>
                        <?php else: ?>

                            <?php $no = 1; ?>

                            <?php foreach ($riwayat as $r): ?>
                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td>
                                        <span class="badge text-bg-success">
                                            BM-<?= (int)$r['id_masuk']; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= date('d-m-Y H:i', strtotime($r['tanggal_masuk'])); ?>
                                    </td>

                                    <td><?= (int)$r['jumlah_jenis']; ?> jenis</td>

                                    <td>
                                        <strong>
                                            <?= number_format((int)$r['total_barang'], 0, ',', '.'); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($r['keterangan'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#detail<?= (int)$r['id_masuk']; ?>"
                                        >
                                            <i class="bi bi-eye me-1"></i>
                                            Detail
                                        </button>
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

<!-- MODAL DETAIL -->
<?php foreach ($riwayat as $r): ?>

    <?php
    $idDetail = (int)$r['id_masuk'];

    $detail = $db->sql("
        SELECT
            dbm.id_produk,
            dbm.jumlah,
            dbm.harga_beli,
            p.kode_produk,
            p.nama_produk
        FROM detail_barang_masuk dbm
        INNER JOIN produk p
            ON dbm.id_produk = p.id_produk
        WHERE dbm.id_masuk = $idDetail
    ");
    ?>

    <div class="modal fade" id="detail<?= $idDetail; ?>" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        Detail Transaksi BM-<?= $idDetail; ?>
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <p>
                        <strong>Tanggal:</strong>
                        <?= date('d-m-Y H:i', strtotime($r['tanggal_masuk'])); ?>
                    </p>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Produk</th>
                                    <th>Nama Produk</th>
                                    <th>Jumlah</th>
                                    <th>Harga Beli</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php
                                $nomor = 1;
                                $grandTotal = 0;
                                ?>

                                <?php foreach ($detail as $d): ?>

                                    <?php
                                    $subtotal = (int)$d['jumlah'] * (float)$d['harga_beli'];
                                    $grandTotal += $subtotal;
                                    ?>

                                    <tr>
                                        <td><?= $nomor++; ?></td>
                                        <td><?= htmlspecialchars($d['kode_produk']); ?></td>
                                        <td><?= htmlspecialchars($d['nama_produk']); ?></td>
                                        <td><?= number_format((int)$d['jumlah'], 0, ',', '.'); ?></td>
                                        <td>
                                            Rp <?= number_format((float)$d['harga_beli'], 0, ',', '.'); ?>
                                        </td>
                                        <td>
                                            Rp <?= number_format($subtotal, 0, ',', '.'); ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                            <tfoot>
                                <tr>
                                    <th colspan="5" class="text-end">Total Pembelian</th>
                                    <th>
                                        Rp <?= number_format($grandTotal, 0, ',', '.'); ?>
                                    </th>
                                </tr>
                            </tfoot>

                        </table>
                    </div>

                    <p class="mb-0">
                        <strong>Keterangan:</strong>
                        <?= htmlspecialchars($r['keterangan'] ?? '-'); ?>
                    </p>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>

            </div>
        </div>

    </div>

<?php endforeach; ?>

<script>
function ubahJenisProduk(select) {

    const baris = select.closest('.produk-row');
    const bagianLama = baris.querySelector('.bagian-produk-lama');
    const bagianBaru = baris.querySelector('.bagian-produk-baru');

    const inputLama = baris.querySelector('.input-produk-lama');
    const inputBaru = bagianBaru.querySelectorAll('input, select, textarea');

    if (select.value === 'baru') {

        bagianLama.style.display = 'none';
        bagianBaru.style.display = 'block';

        inputLama.disabled = true;
        inputLama.required = false;
        inputLama.value = '';

        inputBaru.forEach(function(input) {
            input.disabled = false;
            input.required = input.classList.contains('input-kategori-baru') ||
                input.classList.contains('input-kode-baru') ||
                input.classList.contains('input-nama-baru') ||
                input.classList.contains('input-harga-jual-baru');
        });

    } else {

        bagianLama.style.display = 'block';
        bagianBaru.style.display = 'none';

        inputLama.disabled = false;
        inputLama.required = true;

        inputBaru.forEach(function(input) {
            input.disabled = true;
            input.required = false;
        });
    }
}

function tambahProduk() {

    const daftar = document.getElementById('daftarProduk');
    const barisPertama = daftar.querySelector('.produk-row');
    const barisBaru = barisPertama.cloneNode(true);

    barisBaru.querySelectorAll('input, select, textarea').forEach(function(input) {
        if (input.classList.contains('tipe-produk')) {
            input.value = 'lama';
        } else {
            input.value = '';
        }
    });

    barisBaru.querySelector('.btn-hapus-produk').disabled = false;

    daftar.appendChild(barisBaru);

    ubahJenisProduk(barisBaru.querySelector('.tipe-produk'));
    perbaruiTombolHapus();
}

function hapusProduk(tombol) {

    const daftar = document.getElementById('daftarProduk');

    if (daftar.querySelectorAll('.produk-row').length > 1) {
        tombol.closest('.produk-row').remove();
    }

    perbaruiTombolHapus();
}

function perbaruiTombolHapus() {

    const semuaBaris = document.querySelectorAll('.produk-row');

    semuaBaris.forEach(function(baris) {
        baris.querySelector('.btn-hapus-produk').disabled =
            semuaBaris.length === 1;
    });
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.tipe-produk').forEach(function(select) {
        ubahJenisProduk(select);
    });
});
</script>
