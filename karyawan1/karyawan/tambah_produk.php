
<?php
include_once(__DIR__ . "/../config.php");

$kategori = mysqli_query($conn, "SELECT * FROM kategori");
?>

<div class="container-fluid">

    <!-- JUDUL -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tambah Produk</h3>
        <p class="text-secondary">
            Masukkan informasi produk baru ke dalam daftar persediaan.
        </p>
    </div>

    <div class="row">
        <div class="col-lg-8 col-md-10">

            <div class="card shadow-sm">

                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        <i class="bi bi-box-seam me-2 text-success"></i>
                        Formulir Produk
                    </h3>
                </div>

                <!-- enctype ditambahkan untuk upload foto -->
                <form action="proses/produk_proses.php"
                      method="POST"
                      enctype="multipart/form-data">

                    <div class="card-body">

                        <!-- KATEGORI -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Kategori Produk
                            </label>

                            <select name="id_kategori"
                                    class="form-select"
                                    required>

                                <option value="">Pilih Kategori</option>

                                <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                                    <option value="<?= $k['id_kategori'] ?>">
                                        <?= htmlspecialchars($k['nama_kategori']) ?>
                                    </option>
                                <?php endwhile; ?>

                            </select>

                            <div class="form-text">
                                Pilih kategori untuk menentukan jenis produk.
                            </div>
                        </div>

                        <!-- NAMA PRODUK -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Produk
                            </label>

                            <input type="text"
                                   name="nama_produk"
                                   class="form-control"
                                   placeholder="Masukkan nama produk"
                                   required>
                        </div>

                        <!-- DESKRIPSI -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Deskripsi
                            </label>

                            <textarea name="deskripsi"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Masukkan deskripsi produk (opsional)"></textarea>
                        </div>

                        <!-- HARGA -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Harga Produk (Rp)
                            </label>

                            <input type="number"
                                   name="harga"
                                   class="form-control"
                                   min="0"
                                   placeholder="Contoh: 15000"
                                   required>
                        </div>

                        <!-- STOK -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Stok Awal
                            </label>

                            <input type="number"
                                   name="stok"
                                   class="form-control"
                                   min="0"
                                   placeholder="Masukkan jumlah stok awal"
                                   required>
                        </div>

                        <!-- FOTO PRODUK -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Foto Produk
                            </label>

                            <input type="file"
                                   name="foto_produk"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png,.webp">

                            <div class="form-text">
                                Format JPG, JPEG, PNG, atau WEBP.
                                Maksimal ukuran 10 MB.
                            </div>
                        </div>

                    </div>

                    <!-- TOMBOL -->
                    <div class="card-footer d-flex justify-content-between">

                        <a href="index.php?page=produk"
                           class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>

                        <button type="submit"
                                name="tambah"
                                class="btn btn-success">
                            <i class="bi bi-save me-1"></i>
                            Simpan Produk
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

</div>
