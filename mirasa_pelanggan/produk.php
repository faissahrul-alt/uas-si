<?php
require_once './config.php';
$db = new Database();

//$tcari = $_POST['tcari'] ?? $_GET['tcari'] ?? '';

if (!empty($tcari)) {
  $tcari_aman = addslashes($tcari);
  $data = $db->sql("SELECT * FROM produk WHERE nama_produk LIKE '%$tcari_aman%'");
} else {
  $data = $db->show("produk");
}
?>

<style>
  .menu-favorit-section {
    padding: 40px 16px;
    background-color:#F8F4EC;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  .menu-favorit-header {
    text-align: center;
    margin-bottom: 28px;
  }

  .menu-favorit-header .subtitle {
    color: #d97706;
    font-style: italic;
    font-weight: 600;
    font-size: 15px;
    margin-bottom: 6px;
  }

  .menu-favorit-header h2 {
    font-size: 28px;
    color: #1f2937;
    margin: 0 0 10px 0;
    font-weight: 700;
  }

  .menu-favorit-header .quote {
    color: #4b5563;
    max-width: 600px;
    margin: 0 auto;
    font-size: 14px;
    line-height: 1.5;
  }

  .produk-img {
    height: 150px;
    object-fit: cover;
  }

  @media (min-width: 768px) {
    .produk-img {
      height: 180px;
    }
    <style>
  .menu-favorit-section {
    padding: 40px 16px;
    background-color:#F8F4EC;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  .menu-favorit-header {
    text-align: center;
    margin-bottom: 28px;
  }

  .menu-favorit-header .subtitle {
    color: #d97706;
    font-style: italic;
    font-weight: 600;
    font-size: 15px;
    margin-bottom: 6px;
  }

  .menu-favorit-header h2 {
    font-size: 28px;
    color: #1f2937;
    margin: 0 0 10px 0;
    font-weight: 700;
  }

  .menu-favorit-header .quote {
    color: #4b5563;
    max-width: 600px;
    margin: 0 auto;
    font-size: 14px;
    line-height: 1.5;
  }

  .produk-img {
    height: 150px;
    object-fit: cover;
  }

  @media (min-width: 768px) {
    .produk-img {
      height: 180px;
    }
</style>

<section class="menu-favorit-section">
  <div class="container" >
    <div class="menu-favorit-header">
      <p class="subtitle">Cita Rasa Asli</p>
      <h2 style="font-family: 'revert-layer';">Oleh-Oleh &amp; Hidangan Khas Purbalingga</h2>
      <p class="quote">
        "Keaslian rasa tradisional dalam setiap gigitan. Temukan beragam hidangan favorit dan buah tangan istimewa untuk keluarga di rumah."
      </p>
    </div>
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
      <?php if (!empty($data)): ?>
        <?php foreach ($data as $d): ?>
          <?php
            $nama = htmlspecialchars($d['nama_produk'] ?? 'Produk');
            $kategori = htmlspecialchars($d['kategori'] ?? 'Mirasa Putra');
            $deskripsi = htmlspecialchars($d['deskripsi'] ?? '');
            $harga = number_format((float) ($d['harga'] ?? 0), 0, ',', '.');
            $foto = !empty($d['foto'])
              ? htmlspecialchars($d['foto'])
              : 'https://placehold.co/400x250/e9ecef/495057?text=' . urlencode($nama);

            $stok = (int) ($d['stok'] ?? 0);
            $tersedia = $stok > 0;
          ?>
          <div class="col">
            <div class="gallery-card card-marun h-100 shadow-sm border-light-subtle">
              <div class="position-relative">
                <img src="<?= $foto; ?>"
                     class="card-img-top produk-img"
                     alt="<?= $nama; ?>">
                <?php if ($tersedia): ?>
                  <span class="badge text-bg-success position-absolute top-0 end-0 m-2">Tersedia</span>
                <?php else: ?>
                  <span class="badge text-bg-secondary position-absolute top-0 end-0 m-2">Habis</span>
                <?php endif; ?>
              </div>
              <div class="card-body d-flex flex-column p-3">
                <div class="small text-muted mb-1"><?= $kategori; ?></div>
                <h5 class="card-title fw-bold fs-6 mb-2"><?= $nama; ?></h5>
                <p class="card-text text-secondary small flex-grow-1 mb-2">
                  <?= $deskripsi; ?>
                </p>
                <div class="d-flex justify-content-between align-items-center mt-auto pt-1">
                  <span class="fs-6 fw-bold text-primary">Rp <?= $harga; ?></span>
                  <span class="small text-muted">Stok: <?= $stok; ?></span>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center text-muted py-4">
          Belum ada data produk yang ditampilkan.
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<style>
/* Penyegaran katalog produk; tidak menambahkan fitur transaksi/pemesanan */
.menu-favorit-section { padding:clamp(28px,4vw,52px) 12px!important;background:#fbf7ef!important;border-radius:18px; }
.menu-favorit-header { margin-bottom:36px!important; }
.menu-favorit-header .subtitle { color:#a4772b!important;text-transform:uppercase;letter-spacing:2px;font-style:normal!important;font-size:.78rem!important; }
.menu-favorit-header h2 { color:#4d101d!important;font-size:clamp(1.55rem,3vw,2.25rem)!important;letter-spacing:-.5px; }
.menu-favorit-header .quote { color:#756b6d!important;font-size:.96rem!important;line-height:1.75!important; }
.menu-favorit-section .row { --bs-gutter-y:1.5rem; }
.menu-favorit-section .gallery-card { height:100%;background:#fff;border:1px solid #eee4d9!important;border-radius:16px!important;overflow:hidden;transition:transform .25s ease,box-shadow .25s ease; }
.menu-favorit-section .gallery-card:hover { transform:translateY(-5px);box-shadow:0 14px 30px #4d101d18!important; }
.produk-img { height:170px!important;width:100%;object-fit:cover;background:#f0e9df; }
.menu-favorit-section .card-body { padding:16px!important; }
.menu-favorit-section .card-body .small.text-muted { color:#9a7a48!important;font-weight:650;letter-spacing:.3px; }
.menu-favorit-section .card-title { color:#4d101d!important;line-height:1.4;min-height:2.7em; }
.menu-favorit-section .card-text { color:#756b6d!important;line-height:1.6; }
.menu-favorit-section .fs-6.fw-bold.text-primary { color:#8b2638!important;font-size:1rem!important; }
.menu-favorit-section .badge { padding:7px 10px;border-radius:20px;font-weight:650; }
@media(max-width:575.98px) {
 .menu-favorit-section { padding:24px 6px!important; }
 .menu-favorit-section .card-body { padding:11px!important; }
 .menu-favorit-section .card-title { font-size:.9rem!important; }
 .menu-favorit-section .card-text { font-size:.78rem!important; }
 .produk-img { height:150px!important; }
}
</style>