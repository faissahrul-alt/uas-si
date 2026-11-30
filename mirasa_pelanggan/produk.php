
<?php
require_once './config.php';

$db = new Database();

// Ambil kata pencarian
$tcari = $_POST['tcari'] ?? $_GET['tcari'] ?? '';

if (!empty($tcari)) {
    $tcari_aman = addslashes($tcari);
    $data = $db->sql(
        "SELECT * FROM produk
         WHERE nama_produk LIKE '%$tcari_aman%'"
    );
} else {
    $data = $db->show("produk");
}
?>

<style>
.menu-favorit-section {
    padding: 40px 16px;
    background: #fbf7ef;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.menu-favorit-header {
    text-align: center;
    margin-bottom: 35px;
}

.menu-favorit-header .subtitle {
    color: #a4772b;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 13px;
    font-weight: 700;
}

.menu-favorit-header h2 {
    color: #4d101d;
    font-size: clamp(24px, 3vw, 34px);
    font-weight: 700;
    margin-bottom: 12px;
}

.menu-favorit-header .quote {
    color: #756b6d;
    max-width: 600px;
    margin: auto;
    font-size: 14px;
    line-height: 1.7;
}

/* Kartu produk */
.produk-card {
    height: 100%;
    background: #fff;
    border: 1px solid #eee4d9;
    border-radius: 12px;
    overflow: hidden;
    transition: .25s;
}

.produk-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 22px rgba(77, 16, 29, .13);
}

/* Foto kotak */
.produk-img-wrapper {
    width: 100%;
    aspect-ratio: 1 / 1;
    background: #f5f1eb;
    overflow: hidden;
    position: relative;
}

.produk-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* Informasi produk */
.produk-info {
    padding: 13px;
}

.produk-nama {
    color: #333;
    font-size: 15px;
    font-weight: 650;
    line-height: 1.4;
    min-height: 42px;
    margin-bottom: 9px;
}

.produk-harga {
    color: #b1273c;
    font-size: 17px;
    font-weight: 750;
    margin-bottom: 7px;
}

.produk-stok {
    color: #777;
    font-size: 13px;
}

.badge-stok {
    position: absolute;
    top: 9px;
    right: 9px;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.stok-ada {
    background: #198754;
    color: white;
}

.stok-habis {
    background: #6c757d;
    color: white;
}

@media (max-width: 575px) {
    .menu-favorit-section {
        padding: 25px 8px;
    }

    .produk-info {
        padding: 10px;
    }

    .produk-nama {
        font-size: 13px;
    }

    .produk-harga {
        font-size: 15px;
    }
}
</style>

<section class="menu-favorit-section">
    <div class="container">

        <div class="menu-favorit-header">
            <p class="subtitle">Cita Rasa Asli</p>

            <h2>
                Oleh-Oleh &amp; Hidangan Khas Purbalingga
            </h2>

            <p class="quote">
                "Keaslian rasa tradisional dalam setiap gigitan.
                Temukan beragam hidangan favorit dan buah tangan
                istimewa untuk keluarga di rumah."
            </p>
        </div>

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">

            <?php if (!empty($data)): ?>

                <?php foreach ($data as $d): ?>

                    <?php
                    $nama = htmlspecialchars(
                        $d['nama_produk'] ?? 'Produk'
                    );

                    $harga = number_format(
                        (float)($d['harga'] ?? 0),
                        0,
                        ',',
                        '.'
                    );

                    $stok = (int)($d['stok'] ?? 0);
                    $tersedia = $stok > 0;

                    // Ambil nama foto dari database
                    $namaFoto = trim($d['foto'] ?? '');

                    // Arahkan ke folder uploads/produk
                    if (!empty($namaFoto)) {
                        $foto = '../uploads/produk/' .
                                rawurlencode(basename($namaFoto));
                    } else {
                        $foto = 'https://placehold.co/400x400/e9ecef/495057?text=Produk';
                    }
                    ?>

                    <div class="col">
                        <div class="produk-card">

                            <!-- Foto produk -->
                            <div class="produk-img-wrapper">

                                <img
                                    src="<?= htmlspecialchars($foto); ?>"
                                    class="produk-img"
                                    alt="<?= $nama; ?>"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='https://placehold.co/400x400/e9ecef/495057?text=Foto+Tidak+Ada';"
                                >

                                <?php if ($tersedia): ?>
                                    <span class="badge-stok stok-ada">
                                        Tersedia
                                    </span>
                                <?php else: ?>
                                    <span class="badge-stok stok-habis">
                                        Habis
                                    </span>
                                <?php endif; ?>

                            </div>

                            <!-- Informasi produk -->
                            <div class="produk-info">

                                <div class="produk-nama">
                                    <?= $nama; ?>
                                </div>

                                <div class="produk-harga">
                                    Rp <?= $harga; ?>
                                </div>

                                <div class="produk-stok">
                                    Stok: <?= $stok; ?>
                                </div>

                            </div>

                        </div>
                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12 text-center text-muted py-4">
                    Belum ada produk yang ditampilkan.
                </div>

            <?php endif; ?>

        </div>
    </div>
</section>
