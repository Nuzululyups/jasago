<?php
session_start();
require_once "../config/config.php";

$db = new Database();

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "penyedia") {
    header("Location: ../login.php");
    exit;
}

$id_user = (int) $_SESSION["id_user"];
$pesan = "";
$jenis_pesan = "danger";
$tab_aktif = "profil";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$profil = $db->get("user", [
    "id_user" => $id_user,
    "role" => "penyedia"
]);

if (!$profil) {
    die("Data profil tidak ditemukan.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        die("Permintaan tidak valid. Silakan muat ulang halaman.");
    }

    $aksi = $_POST["aksi"] ?? "";

    if ($aksi == "edit_profil") {

        $tab_aktif = "profil";

        $nama = trim($_POST["nama"] ?? "");
        $username = trim($_POST["username"] ?? "");
        $email = trim($_POST["email"] ?? "");

        if ($nama == "" || $username == "" || $email == "") {

            $pesan = "Semua kolom profil wajib diisi.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $pesan = "Format email tidak valid.";

        } else {

            $cek_username = $db->get("user", [
                "username" => $username
            ]);

            $cek_email = $db->get("user", [
                "email" => $email
            ]);

            if (
                ($cek_username && $cek_username["id_user"] != $id_user) ||
                ($cek_email && $cek_email["id_user"] != $id_user)
            ) {

                $pesan = "Username atau email sudah digunakan akun lain.";

            } else {

                $update = $db->save("user", [
                    "nama" => $nama,
                    "username" => $username,
                    "email" => $email
                ], [
                    "id_user" => $id_user,
                    "role" => "penyedia"
                ]);

                if ($update) {

                    $_SESSION["nama"] = $nama;

                    $profil["nama"] = $nama;
                    $profil["username"] = $username;
                    $profil["email"] = $email;

                    $pesan = "Profil berhasil diperbarui!";
                    $jenis_pesan = "success";

                } else {

                    $pesan = "Gagal memperbarui profil.";
                }
            }
        }
    }

    elseif ($aksi == "ganti_password") {

        $tab_aktif = "password";

        $password_lama = $_POST["password_lama"] ?? "";
        $password_baru = $_POST["password_baru"] ?? "";
        $konfirmasi = $_POST["konfirmasi_password"] ?? "";

        if (
            $password_lama == "" ||
            $password_baru == "" ||
            $konfirmasi == ""
        ) {

            $pesan = "Semua kolom password wajib diisi.";

        } elseif (!password_verify($password_lama, $profil["password"])) {

            $pesan = "Password lama yang kamu masukkan salah.";

        } elseif (strlen($password_baru) < 8) {

            $pesan = "Password baru minimal 8 karakter.";

        } elseif ($password_baru != $konfirmasi) {

            $pesan = "Konfirmasi password baru tidak cocok.";

        } elseif ($password_lama == $password_baru) {

            $pesan = "Password baru tidak boleh sama dengan password lama.";

        } else {

            $password_hash = password_hash(
                $password_baru,
                PASSWORD_DEFAULT
            );

            $update = $db->save("user", [
                "password" => $password_hash
            ], [
                "id_user" => $id_user,
                "role" => "penyedia"
            ]);

            if ($update) {

                $profil["password"] = $password_hash;

                $pesan = "Password berhasil diganti!";
                $jenis_pesan = "success";

            } else {

                $pesan = "Gagal mengganti password.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Profil Saya | JasaGo</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/adminlte.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">

            <span class="navbar-brand fw-bold">
                JasaGo
            </span>

            <a href="dashboard.php" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

        </div>
    </nav>
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-1">Profil Saya</h3>

                <p class="text-secondary">
                    Kelola informasi dan keamanan akun penyedia jasa.
                </p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="row justify-content-center">
                    <div class="col-lg-8">

                        <div class="card mb-4">

                            <div class="card-body text-center">

                                <i class="bi bi-person-circle text-primary"
                                   style="font-size: 75px;"></i>

                                <h4 class="mt-2 mb-1">
                                    <?= htmlspecialchars($profil["nama"]); ?>
                                </h4>

                                <span class="badge bg-primary">
                                    Penyedia Jasa
                                </span>

                                <p class="text-secondary mt-2 mb-0">
                                    <?= htmlspecialchars($profil["email"]); ?>
                                </p>

                            </div>
                        </div>

                        <?php if ($pesan != ""): ?>

                            <div class="alert alert-<?= $jenis_pesan; ?> alert-dismissible fade show">

                                <?= htmlspecialchars($pesan); ?>

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="alert">
                                </button>

                            </div>

                        <?php endif; ?>

                        <div class="card">

                            <div class="card-header p-0">

                                <ul class="nav nav-tabs">

                                    <li class="nav-item">
                                        <button
                                            class="nav-link <?= $tab_aktif == 'profil' ? 'active' : ''; ?>"
                                            data-bs-toggle="tab"
                                            data-bs-target="#tab-profil"
                                            type="button">

                                            <i class="bi bi-person"></i>
                                            Edit Profil

                                        </button>
                                    </li>

                                    <li class="nav-item">
                                        <button
                                            class="nav-link <?= $tab_aktif == 'password' ? 'active' : ''; ?>"
                                            data-bs-toggle="tab"
                                            data-bs-target="#tab-password"
                                            type="button">

                                            <i class="bi bi-shield-lock"></i>
                                            Ganti Password

                                        </button>
                                    </li>

                                </ul>

                            </div>

                            <div class="card-body">

                                <div class="tab-content">
                                    <div
                                        class="tab-pane fade <?= $tab_aktif == 'profil' ? 'show active' : ''; ?>"
                                        id="tab-profil">

                                        <h5 class="mb-3">
                                            Informasi Profil
                                        </h5>

                                        <form method="POST">

                                            <input type="hidden"
                                                   name="csrf_token"
                                                   value="<?= htmlspecialchars($_SESSION["csrf_token"]); ?>">

                                            <input type="hidden"
                                                   name="aksi"
                                                   value="edit_profil">

                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Nama Lengkap
                                                </label>

                                                <input type="text"
                                                       name="nama"
                                                       class="form-control"
                                                       value="<?= htmlspecialchars($profil["nama"]); ?>"
                                                       required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Username
                                                </label>

                                                <input type="text"
                                                       name="username"
                                                       class="form-control"
                                                       value="<?= htmlspecialchars($profil["username"]); ?>"
                                                       required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Email
                                                </label>

                                                <input type="email"
                                                       name="email"
                                                       class="form-control"
                                                       value="<?= htmlspecialchars($profil["email"]); ?>"
                                                       required>
                                            </div>

                                            <button type="submit"
                                                    class="btn btn-primary">

                                                <i class="bi bi-save"></i>
                                                Simpan Perubahan

                                            </button>

                                        </form>

                                    </div>

                                    <div
                                        class="tab-pane fade <?= $tab_aktif == 'password' ? 'show active' : ''; ?>"
                                        id="tab-password">

                                        <h5 class="mb-3">
                                            Keamanan Akun
                                        </h5>

                                        <form method="POST">

                                            <input type="hidden"
                                                   name="csrf_token"
                                                   value="<?= htmlspecialchars($_SESSION["csrf_token"]); ?>">

                                            <input type="hidden"
                                                   name="aksi"
                                                   value="ganti_password">

                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Password Lama
                                                </label>

                                                <div class="input-group">

                                                    <input type="password"
                                                           name="password_lama"
                                                           id="password_lama"
                                                           class="form-control"
                                                           placeholder="Masukkan password lama"
                                                           required>

                                                    <button class="btn btn-outline-secondary"
                                                            type="button"
                                                            onclick="togglePassword('password_lama', this)">
                                                        <i class="bi bi-eye"></i>
                                                    </button>

                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Password Baru
                                                </label>

                                                <div class="input-group">

                                                    <input type="password"
                                                           name="password_baru"
                                                           id="password_baru"
                                                           class="form-control"
                                                           placeholder="Minimal 8 karakter"
                                                           minlength="8"
                                                           required>

                                                    <button class="btn btn-outline-secondary"
                                                            type="button"
                                                            onclick="togglePassword('password_baru', this)">
                                                        <i class="bi bi-eye"></i>
                                                    </button>

                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Konfirmasi Password Baru
                                                </label>

                                                <div class="input-group">

                                                    <input type="password"
                                                           name="konfirmasi_password"
                                                           id="konfirmasi_password"
                                                           class="form-control"
                                                           placeholder="Ulangi password baru"
                                                           minlength="8"
                                                           required>

                                                    <button class="btn btn-outline-secondary"
                                                            type="button"
                                                            onclick="togglePassword('konfirmasi_password', this)">
                                                        <i class="bi bi-eye"></i>
                                                    </button>

                                                </div>
                                            </div>

                                            <button type="submit"
                                                    class="btn btn-warning">

                                                <i class="bi bi-key"></i>
                                                Simpan Password Baru

                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>
                        </div>
                        <div class="card mt-4">

                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="bi bi-info-circle"></i>
                                    Informasi Akun
                                </h5>
                            </div>

                            <div class="card-body">

                                <div class="row mb-3">
                                    <div class="col-sm-4 fw-bold">
                                        Role
                                    </div>

                                    <div class="col-sm-8">
                                        Penyedia Jasa
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4 fw-bold">
                                        Status Akun
                                    </div>

                                    <div class="col-sm-8">

                                        <?php if ($profil["status_akun"] == "aktif"): ?>

                                            <span class="badge bg-success">
                                                Aktif
                                            </span>

                                        <?php elseif ($profil["status_akun"] == "menunggu"): ?>

                                            <span class="badge bg-warning text-dark">
                                                Menunggu
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-danger">
                                                Ditolak
                                            </span>

                                        <?php endif; ?>

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-4 fw-bold">
                                        Tanggal Bergabung
                                    </div>

                                    <div class="col-sm-8">
                                        <?= date("d-m-Y", strtotime($profil["created_at"])); ?>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </main>

    <footer class="app-footer">
        <strong>JasaGo</strong> &copy; 2026

        <div class="float-end d-none d-sm-inline">
            Direktori Jasa Tukang & Reparasi Lokal
        </div>
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>

<script>
function togglePassword(id, tombol) {

    const input = document.getElementById(id);
    const icon = tombol.querySelector("i");

    if (input.type === "password") {

        input.type = "text";
        icon.classList.replace("bi-eye", "bi-eye-slash");

    } else {

        input.type = "password";
        icon.classList.replace("bi-eye-slash", "bi-eye");

    }
}
</script>

</body>
</html>
