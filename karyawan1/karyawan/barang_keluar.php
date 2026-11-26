
<?php
include_once(__DIR__ . "/../config.php");

// Mengambil produk yang masih aktif
$query_produk = mysqli_query($conn, "
    SELECT id_produk, kode_produk, nama_produk, stok
    FROM produk
    WHERE status_produk = 1
    ORDER BY nama_produk ASC
");
?>

<div class="container-fluid">

    <!-- JUDUL -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tambah Barang Keluar</h3>
        <p class="text-secondary mb-0">
            Catat barang yang keluar agar persediaan stok tetap terpantau.
        </p>
    </div>

    <form action="proses/barang_keluar_proses.php" method="POST">

        <div class="row">

            <div class="col-12">

                <!-- INFORMASI BARANG KELUAR -->
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header">
                        <h5 class="fw-semibold mb-0">
                            <i class="bi bi-info-circle text-success me-2"></i>
                            Informasi Barang Keluar
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <!-- ALASAN -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Alasan Barang Keluar
                            </label>

                            <select name="alasan"
                                    class="form-select"
                                    required>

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

                        <!-- KETERANGAN -->
                        <div class="mb-2">
                            <label class="form-label fw-semibold">
                                Keterangan
                                <span class="text-secondary fw-normal">(Opsional)</span>
                            </label>

                            <textarea name="keterangan"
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
                                        <th style="min-width: 230px;">Produk</th>
                                        <th style="min-width: 180px;">Stok Tersedia</th>
                                        <th style="min-width: 160px;">Jumlah Keluar</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>

                                        <!-- PRODUK -->
                                        <td>
                                            <select name="id_produk[]"
                                                    id="pilihProduk"
                                                    class="form-select"
                                                    required>

                                                <option value="">Pilih Produk</option>

                                                <?php while ($produk = mysqli_fetch_assoc($query_produk)): ?>

                                                    <option
                                                        value="<?= $produk['id_produk'] ?>"
                                                        data-stok="<?= $produk['stok'] ?>"
                                                    >
                                                        <?= htmlspecialchars(
                                                            $produk['kode_produk'] . " - " . $produk['nama_produk']
                                                        ) ?>
                                                    </option>

                                                <?php endwhile; ?>

                                            </select>
                                        </td>

                                        <!-- STOK TERSEDIA -->
                                        <td>
                                            <div class="stock-info">
                                                <span id="tampilanStok"
                                                      class="badge text-bg-light border text-secondary px-3 py-2">
                                                    Belum dipilih
                                                </span>
                                            </div>
                                        </td>

                                        <!-- JUMLAH KELUAR -->
                                        <td>
                                            <input type="number"
                                                   name="jumlah[]"
                                                   class="form-control"
                                                   min="1"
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

                    <a href="index.php?page=mutasi"
                       class="btn btn-light border">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <button type="submit"
                            name="simpan"
                            class="btn btn-success px-4">
                        <i class="bi bi-check-circle me-1"></i>
                        Simpan Barang Keluar
                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

<!-- MENAMPILKAN STOK BERDASARKAN PRODUK -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const pilihProduk = document.getElementById("pilihProduk");
    const tampilanStok = document.getElementById("tampilanStok");

    pilihProduk.addEventListener("change", function () {

        const pilihan = this.options[this.selectedIndex];

        if (this.value === "") {
            tampilanStok.textContent = "Belum dipilih";
            tampilanStok.className =
                "badge text-bg-light border text-secondary px-3 py-2";
            return;
        }

        const stok = pilihan.dataset.stok;

        tampilanStok.textContent = stok + " unit";
        tampilanStok.className =
            "badge text-bg-success px-3 py-2";

    });

});
</script>
