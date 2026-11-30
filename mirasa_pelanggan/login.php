
<?php
session_start();
error_reporting(0);

if (isset($_POST['clogin'])) {

    $tuser = trim($_POST['tuser'] ?? '');
    $tpass = md5($_POST['tpass'] ?? '');

    require_once __DIR__ . '/config.php';
    $db = new Database();

    $ada = $db->countWhere("users", [
        'user' => $tuser,
        'pass' => $tpass
    ]);

    if ($ada > 0) {

        $d = $db->get("users", [
            'user' => $tuser
        ]);

        $role = $d['role'];

        // Regenerasi session
        session_regenerate_id(true);

        // Simpan data akun
        $_SESSION[$role] = true;
        $_SESSION['id_user'] = (int)$d['id_user'];
        $_SESSION['nama'] = $d['nama'];
        $_SESSION['user'] = $d['user'];

        // Tentukan tujuan berdasarkan role
        if ($role === 'pemilik') {
            header("Location: ../pemilik/");
            exit;
        } elseif ($role === 'karyawan') {
            header("Location: ../karyawan1/");
            exit;
        } else {
            session_unset();
            echo "<script>alert('Role akun tidak dikenali!');</script>";
            exit;
        }

    } else {
        echo "<script>alert('Username atau Password salah!');</script>";
    }
}
?>

<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title class="text-center">Toko Mirasa Putra | Login</title>

    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;

        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }

        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {
          // localStorage may be unavailable (private mode, sandboxed iframe).
        }
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE 4 | Login Page" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a free Bootstrap 5 admin dashboard template with almost 50 example pages, built with vanilla JS and designed with accessibility in mind."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel"
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="./assest/css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="../assest/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <style>
      body.login-page {
        position: relative;
        overflow-x: hidden;
        background:
          radial-gradient(circle at 15% 20%, rgba(13, 110, 253, 0.22), transparent 42%),
          radial-gradient(circle at 85% 75%, rgba(32, 201, 151, 0.16), transparent 45%),
          var(--bs-tertiary-bg);
        animation: ambientShift 12s ease-in-out infinite alternate;
      }

      @keyframes ambientShift {
        0% {
          background-position: 0% 0%, 100% 100%, center;
        }
        100% {
          background-position: 12% 18%, 88% 82%, center;
        }
      }

      .theme-switch-floating {
        position: fixed;
        top: 1rem;
        right: 1rem;
        z-index: 1050;
      }

      .login-box {
        position: relative;
        z-index: 2;
      }

      .TokoMirasaPutra-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        padding: 0.3rem 0.75rem;
        border-radius: 999px;
        background: rgba(13, 110, 253, 0.14);
        color: #4ea1ff;
        border: 1px solid rgba(78, 161, 255, 0.25);
        margin-bottom: 0.45rem;
      }

      .login-logo a {
        text-decoration: none;
        letter-spacing: 0.04em;
      }

      .card.TokoMirasaPutra-card {
        border-radius: 1rem;
        border: 1px solid rgba(128, 128, 128, 0.18);
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.22);
        backdrop-filter: blur(8px);
      }

      .login-card-body {
        border-radius: 1rem;
        padding: 1.6rem;
      }

      .form-control:focus {
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.22);
      }

      .btn-masuk-anim {
        transition: transform 0.18s ease, box-shadow 0.18s ease;
      }

      .btn-masuk-anim:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(13, 110, 253, 0.35);
      }

      .btn-masuk-anim:active {
        transform: translateY(0);
      }

      .login-menu-box {
        margin-top: 1.3rem;
        padding-top: 1.05rem;
        border-top: 1px solid rgba(128, 128, 128, 0.2);
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
      }

      .login-menu-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.6rem 0.85rem;
        border-radius: 0.6rem;
        text-decoration: none;
        font-size: 0.875rem;
        background: rgba(128, 128, 128, 0.08);
        color: inherit;
        transition: all 0.2s ease;
      }

      .login-menu-link .menu-arrow {
        transition: transform 0.2s ease;
      }

      .login-menu-link:hover {
        background: rgba(13, 110, 253, 0.16);
        color: #4ea1ff;
      }

      .login-menu-link:hover .menu-arrow {
        transform: translateX(4px);
      }

      .login-menu-link.register-link {
        background: linear-gradient(90deg, rgba(13, 110, 253, 0.14), rgba(32, 201, 151, 0.12));
        border: 1px solid rgba(13, 110, 253, 0.22);
        font-weight: 500;
      }

      .btn-toggle-pass {
        cursor: pointer;
      }
    </style>
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="login-page">
    <!-- Tombol ganti tema terang / gelap -->
    <button
      type="button"
      class="btn btn-sm btn-outline-secondary rounded-pill theme-switch-floating shadow-sm"
      id="themeToggleBtn"
      title="Ganti Tema Terang / Gelap"
    >
      <i class="bi bi-sun-fill" id="themeToggleIcon"></i>
    </button>

    <main class="login-box">
      <div class="text-center mb-2">
       
        <h1 class="login-logo mb-0">
          <a href="../index2.html"><b>Toko Mirasa Putra</b></a>
        </h1>
      </div>
      <!-- /.login-logo -->
      <div class="card siakad-card">
        <div class="card-body login-card-body">
          <p class="login-box-msg">Masukan Username dan Password</p>

          <form action="#" method="post">
            <label class="visually-hidden" for="loginEmail">Username</label>
            <div class="input-group mb-3">
              <input id="loginEmail" type="text" class="form-control" placeholder="Username" name="tuser"
              required />
              <div class="input-group-text">
                <span class="bi bi-person-fill"></span>
              </div>
            </div>
            <label class="visually-hidden" for="loginPassword">Password</label>
            <div class="input-group mb-3">
              <input
                id="loginPassword"
                type="password"
                class="form-control"
                placeholder="Password"
                name="tpass"
                required
              />
              <button
                type="button"
                class="input-group-text btn-toggle-pass"
                id="togglePassword"
                title="Tampilkan / Sembunyikan Password"
              >
                <span class="bi bi-eye-slash-fill" id="togglePasswordIcon"></span>
              </button>
              <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
              </div>
            </div>
            <!--begin::Row-->
            <div class="row align-items-center">
              <div class="col-7">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" />
                  <label class="form-check-label" for="flexCheckDefault"> Ingat saya</label>
                </div>
              </div>
              <!-- /.col -->
              <div class="col-5">
                <div class="d-grid gap-2">
                  <input type="submit" class="btn btn-primary fw-semibold btn-masuk-anim" name="clogin" value="Masuk">
                </div>
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </form>

          <!-- Bagian menu tautan tambahan -->
          <div class="login-menu-box">
            <a href="forgot-password.html" class="login-menu-link">
              <span><i class="bi bi-key me-2"></i>Lupa Password</span>
              <i class="bi bi-chevron-right small menu-arrow"></i>
            </a>
            <a href="register.html" class="login-menu-link register-link">
              <span><i class="bi bi-person-plus me-2"></i>Buat Akun Baru</span>
              <i class="bi bi-chevron-right small menu-arrow"></i>
            </a>
          </div>
        </div>
        <!-- /.login-card-body -->
      </div>
    </main>
    <!-- /.login-box -->

    <script>
      // Show / hide password
      document.getElementById('togglePassword')?.addEventListener('click', function () {
        const input = document.getElementById('loginPassword');
        const icon = document.getElementById('togglePasswordIcon');
        if (!input || !icon) return;
        const isPass = input.type === 'password';
        input.type = isPass ? 'text' : 'password';
        icon.className = isPass ? 'bi bi-eye-fill' : 'bi bi-eye-slash-fill';
      });

      // Sync & toggle light/dark mode
      (() => {
        const root = document.documentElement;
        const btn = document.getElementById('themeToggleBtn');
        const icon = document.getElementById('themeToggleIcon');
        const STORAGE_KEY = 'lte-theme';

        const syncIcon = () => {
          if (!icon) return;
          const isDark = root.getAttribute('data-bs-theme') === 'dark';
          icon.className = isDark ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        };

        syncIcon();

        btn?.addEventListener('click', () => {
          const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
          root.setAttribute('data-bs-theme', next);
          root.style.colorScheme = next;
          try {
            localStorage.setItem(STORAGE_KEY, next);
          } catch {}
          syncIcon();
        });
      })();
    </script>

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin