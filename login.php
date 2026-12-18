<?php
session_start();
require_once "config/config.php";

$db = new Database();
$pesan = "";

if (isset($_POST['clogin'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $cek = $db->countWhere("user", [
        'username' => $username
    ]);

    if ($cek > 0) {

        $data = $db->get("user", [
            'username' => $username
        ]);

        if (password_verify($password, $data['password'])) {

            if ($data['status_akun'] == "aktif") {

                session_regenerate_id(true);

                $_SESSION['id_user'] = $data['id_user'];
                $_SESSION['nama'] = $data['nama'];
                $_SESSION['username'] = $data['username'];
                $_SESSION['role'] = $data['role'];

                if ($data['role'] == "admin") {
                    header("Location: admin/dashboard.php");
                    exit;
                } elseif ($data['role'] == "penyedia") {
                    header("Location: pengguna/dashboard.php");
                    exit;
                }

            } else {
                $pesan = "Akun belum aktif!";
            }

        } else {
            $pesan = "Username atau password salah!";
        }

    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | JasaGo</title>
    <link rel="stylesheet" href="assets/css/adminlte.css">
</head>
<body class="login-page bg-body-secondary">

<div class="login-box">
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <h2><b>Jasa</b>Go</h2>
            <p>Direktori Jasa Tukang & Reparasi Lokal</p>
        </div>

        <div class="card-body login-card-body">
            <p class="login-box-msg">Silakan masuk ke akun Anda</p>

            <?php if ($pesan != ""): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($pesan); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="input-group mb-3">
                    <input type="text" name="username"
                           class="form-control" placeholder="Username" required>
                </div>

                <div class="input-group mb-3">
                    <input type="password" name="password"
                           class="form-control" placeholder="Password" required>
                </div>

                <div class="d-grid">
                    <button type="submit" name="clogin" class="btn btn-primary">
                        Masuk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>