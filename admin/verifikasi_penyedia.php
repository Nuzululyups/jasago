<?php
session_start();
require_once "../config/config.php";

$db = new Database();

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit;
}

$pesan = "";
$jenis_pesan = "";

if (isset($_POST["id_user"]) && isset($_POST["aksi"])) {

    $id_user = (int) $_POST["id_user"];
    $aksi = $_POST["aksi"];

    if ($aksi == "aktif" || $aksi == "ditolak") {

        $cek = $db->get("user", [
            "id_user" => $id_user,
            "role" => "penyedia",
            "status_akun" => "menunggu"
        ]);

        if ($cek) {

            $simpan = $db->save("user", [
                "status_akun" => $aksi
            ], [
                "id_user" => $id_user,
                "role" => "penyedia",
                "status_akun" => "menunggu"
            ]);

            if ($simpan == 1) {
                header("Location: verifikasi_penyedia.php?berhasil=1");
                exit;
            } else {
                $pesan = "Gagal memproses akun penyedia.";
                $jenis_pesan = "danger";
            }

        } else {
            $pesan = "Akun tidak ditemukan atau sudah diproses.";
            $jenis_pesan = "warning";
        }

    } else {
        $pesan = "Aksi persetujuan tidak valid.";
        $jenis_pesan = "warning";
    }
}

if (isset($_GET["berhasil"])) {
    $pesan = "Status akun penyedia berhasil diperbarui!";
    $jenis_pesan = "success";
}

$dataPenyedia = $db->getWhere("user", [
    "role" => "penyedia",
    "status_akun" => "menunggu"
]);

usort($dataPenyedia, function ($a, $b) {
    return $b["id_user"] - $a["id_user"];
});
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Verifikasi Penyedia | JasaGo</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <span class="navbar-brand">JasaGo - Admin</span>
            <span>Halo, <?= htmlspecialchars($_SESSION["nama"]); ?></span>
        </div>
    </nav>

    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3>Verifikasi Akun Penyedia</h3>
                <p>Periksa dan setujui pendaftaran penyedia jasa.</p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <?php if ($pesan != ""): ?>
                    <div class="alert alert-<?= htmlspecialchars($jenis_pesan); ?>">
                        <?= htmlspecialchars($pesan); ?>
                    </div>
                <?php endif; ?>

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">
                            Daftar Penyedia Menunggu Persetujuan
                        </h3>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-striped">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                           
<tbody>

    <?php $no = 1; ?>

    <?php if (count($dataPenyedia) > 0): ?>

        <?php foreach ($dataPenyedia as $row): ?>

            <tr>
                <td><?= $no++; ?></td>

                <td>
                    <?= htmlspecialchars($row["nama"]); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row["username"]); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row["email"]); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row["created_at"] ?? "-"); ?>
                </td>

                <td>
                    <form method="POST" class="d-flex gap-1">

                        <input type="hidden"
                               name="id_user"
                               value="<?= $row["id_user"]; ?>">

                        <button type="submit"
                                name="aksi"
                                value="aktif"
                                class="btn btn-success btn-sm"
                                onclick="return confirm('Setujui akun penyedia ini?')">
                            Setujui
                        </button>

                        <button type="submit"
                                name="aksi"
                                value="ditolak"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Tolak akun penyedia ini?')">
                            Tolak
                        </button>

                    </form>
                </td>
            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="6" class="text-center">
                Tidak ada pendaftaran penyedia yang menunggu.
            </td>
        </tr>

    <?php endif; ?>

</tbody>

                        </table>

                    </div>
                </div>

                <a href="dashboard.php" class="btn btn-secondary mt-3">
                    Kembali ke Dashboard
                </a>

            </div>
        </div>

    </main>
</div>

<script src="../assets/js/adminlte.js"></script>

</body>
</html>
