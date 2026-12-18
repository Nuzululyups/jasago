<?php
require_once "config/config.php";
$db = new Database();

$pesan = "";
$jenis_pesan = "";

if (isset($_POST['csimpan'])) {

    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($nama == "" || $username == "" || $email == "" || $password == "") {
        $pesan = "Semua data harus diisi!";
        $jenis_pesan = "danger";

    } elseif ($password != $konfirmasi) {
        $pesan = "Konfirmasi password tidak cocok!";
        $jenis_pesan = "danger";

    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter!";
        $jenis_pesan = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid!";
        $jenis_pesan = "danger";

    } else {

        $cek_username = $db->countWhere("user", [
            'username' => $username
        ]);

        $cek_email = $db->countWhere("user", [
            'email' => $email
        ]);

        if ($cek_username > 0 || $cek_email > 0) {
            $pesan = "Username atau email sudah digunakan!";
            $jenis_pesan = "danger";

        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $simpan = $db->insert("user", [
                'nama' => $nama,
                'username' => $username,
                'email' => $email,
                'password' => $password_hash,
                'role' => 'penyedia',
                'status_akun' => 'menunggu'
            ]);

            if ($simpan == 1) {
                $pesan = "Pendaftaran berhasil! Silakan tunggu persetujuan Admin.";
                $jenis_pesan = "success";
            } else {
                $pesan = "Pendaftaran gagal! Silakan coba kembali.";
                $jenis_pesan = "danger";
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
    <title>Daftar Penyedia Jasa | JasaGo</title>

    <link rel="stylesheet" href="assets/css/adminlte.css">

<style>
    body {
        background: #eff6ff;
        font-family: Arial, sans-serif;
        padding: 35px 15px;
    }

    .register-box {
        max-width: 480px;
        margin: auto;
        background: white;
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 5px 20px #00000012;
    }

    .logo {
        color: #2563eb;
        text-align: center;
        font-size: 30px;
        font-weight: bold;
    }

    .subtitle {
        text-align: center;
        color: #64748b;
        margin-bottom: 25px;
    }

    .form-control {
        width: 100%;
        padding: 11px;
        margin: 7px 0 15px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
    }

    .form-control:focus {
        border-color: #2563eb;
        outline: none;
        box-shadow: 0 0 0 3px #2563eb20;
    }

    .btn-register {
        width: 100%;
        background: #2563eb;
        color: white;
        padding: 12px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
    }

    .btn-register:hover {
        background: #1d4ed8;
    }

    .login-link {
        text-align: center;
        margin-top: 20px;
    }

    .login-link a {
        color: #2563eb;
        text-decoration: none;
        font-weight: bold;
    }
</style>
</head>

<body>

<div class="register-box">
    <div class="logo">JasaGo.</div>
    <p class="subtitle">Daftar sebagai Penyedia Jasa</p>

    <?php if ($pesan != ""): ?>
        <div class="alert alert-<?php echo htmlspecialchars($jenis_pesan); ?>">
            <?php echo htmlspecialchars($pesan); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <label>Nama Lengkap</label>
        <input type="text" name="nama" class="form-control"
               placeholder="Masukkan nama lengkap"
               value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>"
               required>

        <label>Username</label>
        <input type="text" name="username" class="form-control"
               placeholder="Buat username"
               value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
               required>

        <label>Email</label>
        <input type="email" name="email" class="form-control"
               placeholder="Masukkan email"
               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
               required>

        <label>Password</label>
        <input type="password" name="password" class="form-control"
               placeholder="Minimal 6 karakter"
               minlength="6" required>

        <label>Konfirmasi Password</label>
        <input type="password" name="konfirmasi" class="form-control"
               placeholder="Ulangi password"
               minlength="6" required>

        <button type="submit" name="csimpan" class="btn-register">
            Daftar Sekarang
        </button>

    </form>

    <div class="login-link">
        Sudah punya akun?
        <a href="login.php">Login di sini</a>
        <br><br>
        <a href="index.php">Kembali ke Beranda</a>
    </div>
</div>

</body>
</html>