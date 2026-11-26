
<?php
include_once(__DIR__ . "/../config.php");

// Mengambil produk yang masih aktif
$query_produk = mysqli_query($conn,
    "SELECT id_produk, kode_produk, nama_produk
     FROM produk
     WHERE status_produk = 1
     ORDER BY nama_produk ASC"
);
?>

<div class="container-fluid">

    <!-- JUDUL HALAMAN -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tambah Barang Masuk</h3>
        <p class="text-secondary mb-0">
            Catat barang yang diterima untuk menambah persediaan toko.
        </p>
    </div>

    <div class="row">
        <div class="col-12">

            <form action="proses/barang_masuk_proses.php" method="POST">

                <input type="hidden" name="tanggal_masuk"
                       value="<?= date('Y-m-d H:i:s') ?>">

                <!-- INFORMASI BARANG -->
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="fw-semibold mb-0">
                            <i class="bi bi-info-circle me-2 text-success"></i>
                            Informasi Barang Masuk
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Keterangan
                            </label>

                            <textarea
                                name="keterangan"
                                class="form-control"
                                rows="3"
                                placeholder="Contoh: Pembelian stok dari supplier"
                            ></textarea>

                            <div class="form-text">
                                Tambahkan informasi mengenai barang yang diterima.
                            </div>
                        </div>

                    </div>
                </div>

                <!-- DETAIL BARANG -->
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="fw-semibold mb-0">
                            <i class="bi bi-box-seam me-2 text-success"></i>
                            Detail Barang
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="table-responsive">
                            <table class="table align-middle mb-0">

                                <thead class="table-light">
                                    <tr>
                                        <th style="min-width: 220px;">
                                            Produk
                                        </th>
                                        <th style="min-width: 130px;">
                                            Jumlah
                                        </th>
                                        <th style="min-width: 170px;">
                                            Harga Beli (Rp)
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>

                                        <!-- PILIH PRODUK -->
                                        <td>
                                            <select
                                                name="id_produk[]"
                                                class="form-select"
                                                required
                                            >
                                                <option value="">
                                                    Pilih Produk
                                                </option>

                                                <?php while ($produk = mysqli_fetch_assoc($query_produk)): ?>
                                                    <option value="<?= $produk['id_produk'] ?>">
                                                        <?= htmlspecialchars(
                                                            $produk['kode_produk'] . " - " . $produk['nama_produk']
                                                        ) ?>
                                                    </option>
                                                <?php endwhile; ?>

                                            </select>
                                        </td>

                                        <!-- JUMLAH -->
                                        <td>
                                            <input
                                                type="number"
                                                name="jumlah[]"
                                                class="form-control"
                                                min="1"
                                                placeholder="Jumlah"
                                                required
                                            >
                                        </td>

                                        <!-- HARGA BELI -->
                                        <td>
                                            <input
                                                type="number"
                                                name="harga_beli[]"
                                                class="form-control"
                                                min="0"
                                                placeholder="Harga beli"
                                                required
                                            >
                                        </td>

                                    </tr>
                                </tbody>

                            </table>
                        </div>

                        <div class="form-text mt-3">
                            Pastikan produk, jumlah, dan harga beli sudah benar.
                        </div>

                    </div>
                </div>

                <!-- TOMBOL AKSI -->
                <div class="d-flex justify-content-between align-items-center mb-4">

                    <a href="index.php?page=mutasi"
                       class="btn btn-light border">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <button type="submit"
                            name="simpan"
                            class="btn btn-success px-4">
                        <i class="bi bi-check-circle me-1"></i>
                        Simpan Barang Masuk
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>
