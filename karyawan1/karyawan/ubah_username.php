
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['karyawan'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='../index.php';</script>";
    exit;
}

require_once __DIR__ . '/../config.php';

$idUser = (int)($_SESSION['id_user'] ?? 0);
$pesan = "";
$jenisPesan = "danger";

// Ambil username lama
$stmt = mysqli_prepare($conn, "SELECT user FROM users WHERE id_user = ? AND role = 'karyawan'");
mysqli_stmt_bind_param($stmt, "i", $idUser);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data karyawan tidak ditemukan.");
}

$usernameLama = $data['user'];

if (isset($_POST['simpan'])) {
    $usernameBaru = trim($_POST['username_baru'] ?? '');

    if ($usernameBaru === '') {
        $pesan = "Username baru tidak boleh kosong!";
    } elseif (strlen($usernameBaru) < 3 || strlen($usernameBaru) > 30) {
        $pesan = "Username harus terdiri dari 3 sampai 30 karakter!";
    } elseif (!preg_match('/^[a-zA-Z0-9_.]+$/', $usernameBaru)) {
        $pesan = "Username hanya boleh menggunakan huruf, angka, titik, dan garis bawah!";
    } elseif ($usernameBaru === $usernameLama) {
        $pesan = "Username baru tidak boleh sama dengan username lama!";
    } else {
        // Cek username milik akun lain
        $cek = mysqli_prepare($conn, "SELECT id_user FROM users WHERE user = ? AND id_user != ?");
        mysqli_stmt_bind_param($cek, "si", $usernameBaru, $idUser);
        mysqli_stmt_execute($cek);
        $hasilCek = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasilCek) > 0) {
            $pesan = "Username tersebut sudah digunakan!";
        } else {
            // Simpan username baru
            $update = mysqli_prepare($conn, "UPDATE users SET user = ? WHERE id_user = ? AND role = 'karyawan'");
            mysqli_stmt_bind_param($update, "si", $usernameBaru, $idUser);

            if (mysqli_stmt_execute($update)) {
    $_SESSION['user'] = $usernameBaru;

    echo "<script>
        alert('Username berhasil diperbarui!');
        window.location.href = 'index.php?page=profil';
    </script>";
    exit;
}
        }
    }
}
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <div class="card card-primary card-outline shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-person-gear me-2"></i>
                        Ubah Username
                    </h3>
                </div>

                <div class="card-body">

                    <?php if ($pesan != ""): ?>
                        <div class="alert alert-<?= $jenisPesan ?> alert-dismissible fade show">
                            <?= htmlspecialchars($pesan) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="index.php?page=ubah_username">

                        <div class="mb-3">
                            <label class="form-label">Username Saat Ini</label>
                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($usernameLama) ?>"
                                readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Username Baru</label>
                            <input
                                type="text"
                                name="username_baru"
                                class="form-control"
                                placeholder="Masukkan username baru"
                                minlength="3"
                                maxlength="30"
                                required>

                            <small class="text-muted">
                                Minimal 3 karakter. Gunakan huruf, angka, titik, atau garis bawah.
                            </small>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                           <div class="d-flex justify-content-end mt-4">
    <button type="submit" name="simpan" class="btn btn-primary">
        <i class="bi bi-save me-1"></i>
        Simpan Username
    </button>
</div>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
