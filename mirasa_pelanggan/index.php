<?php
$page = $_GET['page'] ?? 'home';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <title>Mirasa Putra Purbalingga</title>

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link
  href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
  rel="stylesheet"
/>
    <style>
      .bg-gading {
        background-color: #F8F5EE !important;
        color: #212529;
      }
      .app-wrapper,
      .app-main,
      .app-content {
        background-color: transparent !important;
      }
      .brand-magneto {
        font-family: 'Magneto', cursive, sans-serif;
      }
      .hero-section {
    position: relative;
    overflow: hidden;
    border-radius: 16px;
    padding: 48px 32px;
    background-color: #5c0d1c;
    background-image:
      radial-gradient(circle at 86% 24%, rgba(237, 202, 120, 0.14) 0%, rgba(237, 202, 120, 0.05) 38%, transparent 39%),
      radial-gradient(circle at 92% 32%, rgba(255, 255, 255, 0.06) 0%, transparent 52%),
      linear-gradient(135deg, #4b0916 0%, #6d1022 55%, #7e1529 100%);
    box-shadow: 0 12px 28px rgba(45, 5, 13, 0.18);
  }

  .hero-section .hero-title {
    color: #edca78 !important;
    font-family: 'Playfair Display', Georgia, serif !important;
    font-size: clamp(28px, 4vw, 46px);
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 18px;
  }

  .hero-section .hero-subtitle {
    color: #ffffff !important;
    font-family: 'Playfair Display', Georgia, serif !important;
    font-size: clamp(15px, 1.5vw, 19px);
    font-weight: 400;
    line-height: 1.75;
    max-width: 820px;
    margin: 0 auto;
  }
      .app-header.navbar-gradasi {
  background: linear-gradient(105deg, #4d101d 0%, #741b2b 62%, #9a3944 100%) !important;
  box-shadow: 0 5px 22px rgba(50, 16, 25, 0.18);
  border-bottom: 1px solid rgba(214, 173, 85, 0.25);
}

.app-header.navbar-gradasi .navbar-brand {
  color: #ffffff !important;
  gap: 10px;
}

.app-header.navbar-gradasi .nav-link {
  color: #f8e9e7 !important;
  padding: 9px 15px !important;
  border-radius: 30px;
  font-weight: 600;
  transition: background-color 0.2s ease, color 0.2s ease;
}

.app-header.navbar-gradasi .nav-link:hover,
.app-header.navbar-gradasi .nav-link.active {
  background-color: rgba(255, 255, 255, 0.16);
  color: #f7e29c !important;
}

.app-header.navbar-gradasi .btn-login-gold {
  background-color: #d6ad55;
  border-color: #d6ad55;
  color: #40101a;
  font-weight: 700;
  border-radius: 24px;
  padding: 7px 18px;
}

.app-header.navbar-gradasi .btn-login-gold:hover {
  background-color: #edca78;
  border-color: #edca78;
  color: #40101a;
}
.carousel-item {
  position: relative;
}

/* Lapisan gelap di atas foto agar teks selalu kontras */
.carousel-item::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(
    to top,
    rgba(20, 4, 8, 0.82) 0%,
    rgba(20, 4, 8, 0.45) 55%,
    rgba(20, 4, 8, 0.15) 100%
  );
  pointer-events: none;
}

.carousel-caption {
  z-index: 2;
  background-color: rgba(25, 4, 9, 0.72) !important;
  backdrop-filter: blur(2px);
  padding: 14px 18px;
  border-radius: 10px;
  bottom: 24px;
}

.carousel-caption h5,
.carousel-caption p {
  color: #ffffff !important;
  text-shadow: 0 2px 6px rgba(0, 0, 0, 0.85);
}

    </style>
  </head>
<body class="bg-gading">
    <div class="app-wrapper">
      <!-- Navbar -->
     <nav class="app-header navbar navbar-expand-lg navbar-dark navbar-gradasi">
        <div class="container-fluid">
          <a href="index.php" class="navbar-brand d-flex align-items-center">
            <img
              src="../assets/image/logo.jfif"
              alt="Mirasa Putra Logo"
              width="60"
              height="50"
              class="rounded shadow me-2"
            />
            <span class="brand-magneto">Mirasa Putra</span>
          </a>

          <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#topNavMenu"
            aria-controls="topNavMenu"
            aria-expanded="false"
            aria-label="Toggle navigation"
          >
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse" id="topNavMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
              <li class="nav-item">
                <a class="nav-link <?= ($page === 'home') ? 'active' : ''; ?>" href="index.php?page=home">
                  <i class="bi bi-house me-1"></i>Home
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link <?= ($page === 'produk') ? 'active' : ''; ?>" href="index.php?page=produk">
                  <i class="bi bi-box-seam me-1"></i>Produk
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link <?= ($page === 'galeri') ? 'active' : ''; ?>" href="index.php?page=galeri">
                  <i class="bi bi-images me-1"></i>Galeri
                </a>
              </li>
              <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                <a href="./login.php" class="btn  btn-sm" style="background-color:#edca78;color: #3f111c;">Login</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>

      <!-- Main Content -->
      <main class="app-main">
        <div class="app-content pt-4">
          <div class="container-fluid">
            <?php
            if ($page === 'produk') {
                include __DIR__ . '/produk.php';
            } else if ($page === 'galeri') {
                include __DIR__ . '/galeri.php';
            } else {
            ?>
              <!-- Hero Banner -->
              <section class="hero-section rounded mb-4">
                <h1 class="hero-title" align="center" style="color:#edca78; font-family: 'Playfair Display';">Mirasa Putra Purbalingga</h1>
                <p class="hero-subtitle" align="center" style="font-family: 'Playfair Display'">Rumah Produksi dan Pusat oleh-oleh aneka camilan khas Purbalingga. Menyediakan beragam pilihan jajanan berkualitas dengan kemasan rapi dan harga terjangkau untuk keluarga maupun buah tangan.Produk pilihan dan layanan terpercaya di Purbalingga.</p>
              </section>

              <div class="row g-4">
                <!-- Carousel -->
                <div class="col-lg-6">
                  <div id="slideFotoKampus" class="carousel slide shadow-sm rounded overflow-hidden" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                      <button type="button" data-bs-target="#slideFotoKampus" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                      <button type="button" data-bs-target="#slideFotoKampus" data-bs-slide-to="1" aria-label="Slide 2"></button>
                      <button type="button" data-bs-target="#slideFotoKampus" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    </div>

                    <div class="carousel-inner">
                      <div class="carousel-item active">
                        <img src="../assets/image/foto1.jfif" class="d-block w-100" alt="Foto 1" style="height: 320px; object-fit: cover;">
                        <div class="carousel-caption">
  <h5>Aneka Camilan &amp; Oleh-Oleh Pilihan</h5>
  <p class="mb-0">Pilihan lengkap jajanan tradisional dan modern khas Purbalingga yang selalu baru setiap hari.</p>
</div>
                      </div>
                      <div class="carousel-item">
                        <img src="../assets/image/foto2.webp" class="d-block w-100" alt="Foto 2" style="height: 320px; object-fit: cover;">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                          <h5>Kemasan Praktis & Higienis</h5>
                          <p>Tersedia dalam berbagai ukuran kemasan siap bawa, cocok untuk stok di rumah maupun bingkisan.</p>
                        </div>
                      </div>
                      <div class="carousel-item">
                        <img src="../assets/image/foto3.jfif" class="d-block w-100" alt="Foto 3" style="height: 320px; object-fit: cover;">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                          <h5>Layanan Ramah & Cepat</h5>
                          <p>Belanja langsung di toko atau pesan praktis lewat WhatsApp dengan respons cepat.</p>
                        </div>
                      </div>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#slideFotoKampus" data-bs-slide="prev">
                      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                      <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#slideFotoKampus" data-bs-slide="next">
                      <span class="carousel-control-next-icon" aria-hidden="true"></span>
                      <span class="visually-hidden">Next</span>
                    </button>
                  </div>
                </div>

                <div class="col-12 col-lg-5">
                  <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between p-4" style="background-color:#fffaf3 ;">
                      <div>
                        <span class="badge text-bg-warning mb-2" >Mirasa Putra Purbalingga</span>
                        <h3 class="h4 fw-bold mb-2" style="color:#4d101d;">Belanja Produk Pilihan Lebih Mudah</h3>
                        <p class="text-secondary small mb-3">
                          Temukan berbagai produk pilihan dan camilan untuk kebutuhan sehari-hari maupun oleh-oleh di Purbalingga.
                        </p>
                        <ul class="list-unstyled small mb-4" style="color:#4d101d;">
                          <li class="mb-1" >✔ Tersedia berbagai pilihan kemasan &amp; varian</li>
                          <li class="mb-1">✔ Lokasi mudah dijangkau di Purbalingga</li>
                          <li class="mb-1">✔ Fast response via WhatsApp &amp; Instagram</li>
                        </ul>
                      </div>

                      <div class="d-grid gap-2">
                        <a href="?page=produk" class="btn btn-danger fw-semibold" style="background-color:#4d101d" >Lihat Semua Produk</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Cuplikan Galeri -->
              <section class="mt-5">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                  <div>
                    <h2 class="h4 fw-bold mb-1" >Cuplikan Galeri</h2>
                    <p class="text-secondary small mb-3">Beberapa potret produk, kemasan, dan suasana toko di Purbalingga.</p>
                  </div>
                  <a href="index.php?page=galeri" class="btn btn-outline-danger btn-sm fw-semibold">
                    <i class="bi bi-images me-1"></i>Lihat Galeri Lengkap
                  </a>
                </div>

                <div class="row g-3">
                  <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 overflow-hidden" >
                      <img
                        src="../assets/image/foto1.jfif"
                        class="card-img-top"
                        alt="Cuplikan Galeri 1"
                        style="height: 170px; object-fit: cover;"
                      />
                      <div class="card-body py-2 px-3" style="background-color:#741b2b">
                        <p class="card-text small fw-semibold mb-0">Etalase &amp; Rak Produk</p>
                      </div>
                    </div>
                  </div>

                  <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 overflow-hidden" style="background-color:#741b2b">
                      <img
                        src="../assets/image/foto2.webp"
                        class="card-img-top"
                        alt="Cuplikan Galeri 2"
                        style="height: 170px; object-fit: cover;"
                      />
                      <div class="card-body py-2 px-3" style="background-color:#741b2b">
                        <p class="card-text small fw-semibold mb-0">Camilan &amp; Oleh-Oleh</p>
                      </div>
                    </div>
                  </div>

                  <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 overflow-hidden" style="background-color:#741b2b">
                      <img
                        src="../assets/image/foto3.jfif"
                        class="card-img-top"
                        alt="Cuplikan Galeri 3"
                        style="height: 170px; object-fit: cover;"
                      />
                      <div class="card-body py-2 px-3">
                        <p class="card-text small fw-semibold mb-0">Kemasan Siap Pilih</p>
                      </div>
                    </div>
                  </div>

                  <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 overflow-hidden">
                      <img
                        src="../assets/image/logo.jfif"
                        class="card-img-top"
                        alt="Cuplikan Galeri 4"
                        style="height: 170px; object-fit: cover;"
                      />
                      <div class="card-body py-2 px-3" style="background-color:#741b2b">
                        <p class="card-text small fw-semibold mb-0">Identitas Mirasa Putra</p>
                      </div>
                    </div>
                  </div>
                </div>
              </section>
            <?php } ?>
          </div>
        </div>
      </main>

      <footer class="app-footer" style="background-color:#4d101d">
        <div class="col-lg-6" >
          <div class="card card-white card-outline mb-4">
            <div class="card-header" style="background-color:#741b2b">
              <h3 class="card-title mb-0" style="color:#fdf6e2;font-family: 'Playfair Display';">Informasi Kontak & Lokasi</h3>
            </div>
            <div class="card-body" style="background-color:#fdf6e2">
              <p class="fw-bold mb-2" style="color:#4d101d; font-family:'Playfair Display' ;">MIRASA PUTRA PURBALINGGA</p>
              <p class="text-secondary small mb-3" style=" font-family:'Playfair Display' ;"><i class="bi bi-instagram me-2" ></i>Instagram:
                <a href="https://www.instagram.com/mirasaputra_/" style="color:#4d101d; font-family:'Playfair Display' ;">@mirasaputrapurbalingga</a></p>
              <p class="text-secondary small mb-3" style=" font-family:'Playfair Display' ;">
                <i class="bi bi-whatsapp me-2"></i>NO WhatsApp:
                <a style="color:#4d101d; font-family:'Playfair Display' ;"
                  href="https://l.instagram.com/?u=https%3A%2F%2Fwa.me%2F085101952333%3Futm_source%3Dig%26utm_medium%3Dsocial%26utm_content%3Dlink_in_bio%26fbclid%3DPAZXh0bgNhZW0CMTEAcGRvZgJzcnRjBmFwcF9pZA85MzY2MTk3NDMzOTI0NTkAAacUfNrJk3tmktqo_N6R51-EMvtuerq3sw6q9h4lt-JOmHDiVIO3XngQezJkSw_aem_SJLIuaMPnMzTutJp72izAQ&e=AUCwbv5rlWuunNl4-k1NXb0TcP-nSQOFk_hYwaiabjRJ9vFCPk5t-H67bhmwFM9rqcyJEGyYFC3WEemWQTbUZSeIThDAeSqRbg5KI6js159hgEz2AGafds0CC3dD5m6M485PvvA"
                  target="_blank"
                  rel="noopener noreferrer"
                >
                  089345678
                </a>
              </p>
              <p class="text-secondary small mb-3" style=" font-family:'Playfair Display' ;">
                <i class="bi bi-geo-alt me-2"></i>Lokasi:
                <a style="color:#4d101d; font-family:'Playfair Display' ;"
                  href="https://maps.google.com/maps?sca_esv=ffdb1bd2d5a1cec8&mstk=AUtExfDFh2_n7adFQxu8r6C9L34ULb6250DTeCUTy7F77uuMjFlMd5SQDDApbP7T7bi-EOfr79YU3kznjob8zsrhrlAgQYQsL0W8XYVpN5VeRW-0Iq6mDrxlGjM7B5iLcgjyYFEExv1RUsXoDfQuKvRltkXmW2PbObc&hl=id&pvq=Cg0vZy8xMWNud2o1bjF4gAEBkAEB&fvr=1&vet=10CAAQoqAOahcKEwj47viDj5OYAxUAAAAAHQAAAAAQCw..i&cs=1&um=1&ie=UTF-8&fb=1&gl=id&sa=X&ftid=0x2e6559b612020987:0x936f63ca500d5a14"
                  target="_blank"
                  rel="noopener noreferrer"
                >
                  Buka di Google Maps
                </a>
              </p>
            </div>
          </div>
        </div>
      </footer>
    </div>

    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <script src="../assets/js/adminlte.js"></script>
  </body>
</html>