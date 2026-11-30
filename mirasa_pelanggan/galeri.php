<style>
  .gallery-card {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }
  .gallery-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
  }
  .gallery-card .ratio video,
  .gallery-card .ratio img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .gallery-wrapper-card {
    background-color: transparent !important;
    border: none !important;
    box-shadow: none !important;
  }

  /* Card tiap item galeri berwarna putih bersih */
  .gallery-card {
    background-color: #ffffff !important;
    color: #1f2937;
    border: 1px solid rgba(0, 0, 0, 0.08);
    border-radius: 0.75rem;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
  }

  .gallery-title {
    font-family: 'Montserrat', sans-serif;
    color: #111827; /* Gelap tegas agar judul mudah dibaca */
  }

  .gallery-desc {
    color: #4b5563; /* Abu-abu gelap yang nyaman di atas latar putih */
  }
    
</style>

<div class="app-content">
  <!--begin::Container-->
<div class="col-lg-50 col-50">
                <!--begin::Small Box Widget 1-->
                <div class="small-box" style="background-color: #F3ECE0; color: #5C111B;">
                  <div class="inner">
                    <div class="menu-favorit-header">
      <p class="subtitle" style="color:#8B1E2D; font-size:clamp(28px, 4vw, 20px); font-family: 'Monotype Corsiva';">Mirasa Putra Memories</p>
      <h2 style="color: #5C111B; font-family: 'Playfair Display', Georgia, serif; font-size: clamp(28px, 4vw, 44px); font-weight: 700;">
  Galeri Moment Miraasa Putra
</h2>
      <p class="quote" style="color: #22252A">
       "Silaturahmi mitra usaha dan dokumentasi kegiatan lokal bersama Mirasa Putra."
      </p>
    </div>
                  </div>
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <path d="M4.5 4.5a3 3 0 0 0-3 3v9a3 3 0 0 0 3 3h8.25a3 3 0 0 0 3-3v-9a3 3 0 0 0-3-3H4.5ZM19.94 18.75l-2.69-2.69V7.94l2.69-2.69c.944-.945 2.56-.276 2.56 1.06v11.38c0 1.336-1.616 2.005-2.56 1.06Z" />
</svg>
                
                </div>
                <!--end::Small Box Widget 1-->
              </div>
  <div class="container-fluid">
    
    <!--begin::Card-->
    <div class="card">
      <!--begin::Card Header-->
   <!-- <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">-->
       
      </div>
      <!--end::Card Header-->

      <!--begin::Card Body-->
     
     <div class="card gallery-wrapper-card">
  <!--begin::Card Body-->
  <div class="card-body px-0 px-sm-2">
    <!--begin::Gallery Grid-->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xxl-4 g-3" id="gallery-grid">
      <div class="col" data-gallery-item="places">
        <figure class="card gallery-card h-100 mb-0 overflow-hidden">
          <div class="ratio ratio-4x3 bg-dark">
            <video controls preload="metadata" playsinline>
              <source src="./assets/image/kb.mp4" type="video/mp4">
              Browser kamu tidak mendukung pemutaran video.
            </video>
          </div>
          <figcaption class="card-body d-flex align-items-start gap-2 py-2">
            <div class="flex-grow-1 overflow-hidden">
              <p class="fw-semibold mb-1 text-truncate gallery-title">Outing Class KB dan TK Kemala Bhayangkari 16 Purbalingga</p>
              <p class="fs-7 mb-0 gallery-desc">Kunjungan anak anak TK Semut Purbalingga ke rumah produksi oleh oleh Mirasa Putra Kalikabong🥰</p>
            </div>
          </figcaption>
        </figure>
      </div>

      <div class="col" data-gallery-item="places">
        <figure class="card gallery-card h-100 mb-0 overflow-hidden">
          <div class="ratio ratio-4x3 bg-dark">
            <video controls preload="metadata" playsinline>
              <source src="./assets/image/SDN1.mp4" type="video/mp4">
              Browser kamu tidak mendukung pemutaran video.
            </video>
          </div>
          <figcaption class="card-body d-flex align-items-start gap-2 py-2">
            <div class="flex-grow-1 overflow-hidden">
              <p class="fw-semibold mb-1 text-truncate gallery-title">Outing Class SDN 1 Purbalingga Lor</p>
              <p class="fs-7 mb-0 gallery-desc">Terimakasih kepada SDN 1 Purbalingga Lor atas kunjungannya🥳</p>
            </div>
          </figcaption>
        </figure>
      </div>

      <div class="col" data-gallery-item="places">
        <figure class="card gallery-card h-100 mb-0 overflow-hidden">
          <div class="ratio ratio-4x3 bg-dark">
            <video controls preload="metadata" playsinline>
              <source src="./assets/image/SDN1.mp4" type="video/mp4">
              Browser kamu tidak mendukung pemutaran video.
            </video>
          </div>
          <figcaption class="card-body d-flex align-items-start gap-2 py-2">
            <div class="flex-grow-1 overflow-hidden">
              <p class="fw-semibold mb-1 text-truncate gallery-title">Outing Class SMP 3 Mrebet</p>
              <p class="fs-7 mb-0 gallery-desc">hari ini mirasa putra ke datangan anak anak dari SMP N 3 Mrebet,terimakasih banyak, sukses selalu🥰</p>
            </div>
          </figcaption>
        </figure>
      </div>

      <div class="col" data-gallery-item="places">
        <figure class="card gallery-card h-100 mb-0 overflow-hidden">
          <div class="ratio ratio-4x3 bg-dark">
            <video controls preload="metadata" playsinline>
              <source src="./assets/image/sdbancar.mp4" type="video/mp4">
              Browser kamu tidak mendukung pemutaran video.
            </video>
          </div>
          <figcaption class="card-body d-flex align-items-start gap-2 py-2">
            <div class="flex-grow-1 overflow-hidden">
              <p class="fw-semibold mb-1 text-truncate gallery-title">Outing ClassSDN 2 BANCAR</p>
              <p class="fs-7 mb-0 gallery-desc">Terimakasih kepada SDN 2 Bancar atas kunjungannya🥰</p>
            </div>
          </figcaption>
        </figure>
      </div>

      <div class="col" data-gallery-item="places">
        <figure class="card gallery-card h-100 mb-0 overflow-hidden">
          <div class="ratio ratio-4x3 bg-dark">
            <video controls preload="metadata" playsinline>
              <source src="./assets/image/sdbancar.mp4" type="video/mp4">
              Browser kamu tidak mendukung pemutaran video.
            </video>
          </div>
          <figcaption class="card-body d-flex align-items-start gap-2 py-2">
            <div class="flex-grow-1 overflow-hidden">
              <p class="fw-semibold mb-1 text-truncate gallery-title">Makan Bersama dalam rangka hari Natal</p>
              <p class="fs-7 mb-0 gallery-desc">Hari Kamis 25 Desember keluarga Mirasa Putra melakukan acara kecil kecilan yaitu makan bersama pada jam istirahat siang hari. Tentu acara ini menjadikan "Keluarga Mirasa Putra" bisa lebih dekat lagi satu dengan yang lain, semakin meningkatnya solidaritas dan toleransi dengan sesama. Selamat Hari Natal🎄✨😍💫</p>
            </div>
          </figcaption>
        </figure>
      </div>
    </div>
    <!--end::Gallery Grid-->

    <!--begin::Empty State-->
    <p class="text-body-secondary text-center my-5" id="gallery-empty" role="status" hidden="">
      Nothing in this category yet.
    </p>
    <!--end::Empty State-->
  </div>
  <!--end::Card Body-->
</div>
