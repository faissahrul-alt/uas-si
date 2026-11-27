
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

if (isset($_POST['simpan'])) {
    $passwordLama = $_POST['password_lama'] ?? '';
    $passwordBaru = $_POST['password_baru'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if ($passwordLama === '' || $passwordBaru === '' || $konfirmasi === '') {
        $pesan = "Semua kolom password wajib diisi!";
    } elseif (strlen($passwordBaru) < 6) {
        $pesan = "Password baru minimal 6 karakter!";
    } elseif ($passwordBaru !== $konfirmasi) {
        $pesan = "Konfirmasi password baru tidak cocok!";
    } elseif ($passwordLama === $passwordBaru) {
        $pesan = "Password baru tidak boleh sama dengan password lama!";
    } else {
        // Ambil password lama dari database
        $stmt = mysqli_prepare(
            $conn,
            "SELECT pass FROM users WHERE id_user = ? AND role = 'karyawan'"
        );
        mysqli_stmt_bind_param($stmt, "i", $idUser);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($result);

        if (!$data || md5($passwordLama) !== $data['pass']) {
            $pesan = "Password saat ini salah!";
        } else {
            // Simpan password baru mengikuti sistem login yang digunakan
            $passwordHash = md5($passwordBaru);

            $update = mysqli_prepare(
                $conn,
                "UPDATE users SET pass = ? WHERE id_user = ? AND role = 'karyawan'"
            );
            mysqli_stmt_bind_param($update, "si", $passwordHash, $idUser);

            if (mysqli_stmt_execute($update)) {
                echo "<script>
                    alert('Password berhasil diperbarui!');
                    window.location.href = 'index.php?page=profil';
                </script>";
                exit;
            } else {
                $pesan = "Gagal memperbarui password!";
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
                        <i class="bi bi-shield-lock me-2"></i>
                        Ganti Password
                    </h3>
                </div>

                <div class="card-body">

                    <?php if ($pesan != ""): ?>
                        <div class="alert alert-<?= $jenisPesan ?> alert-dismissible fade show">
                            <?= htmlspecialchars($pesan) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="index.php?page=ganti_password">

                        <div class="mb-3">
                            <label class="form-label">Password Saat Ini</label>
                            <input
                                type="password"
                                name="password_lama"
                                class="form-control"
                                placeholder="Masukkan password saat ini"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input
                                type="password"
                                name="password_baru"
                                class="form-control"
                                placeholder="Masukkan password baru"
                                minlength="6"
                                required>
                            <small class="text-muted">
                                Password baru minimal 6 karakter.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input
                                type="password"
                                name="konfirmasi_password"
                                class="form-control"
                                placeholder="Ulangi password baru"
                                minlength="6"
                                required>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" name="simpan" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>
                                Simpan Password
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
