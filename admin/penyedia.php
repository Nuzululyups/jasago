<?php
session_start();
require_once "../config/config.php";

$db = new Database();

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit;
}

$dataPenyedia = $db->getWhere("user", [
    "role" => "penyedia"
]);

usort($dataPenyedia, function ($a, $b) {
    return strtotime($b["created_at"]) - strtotime($a["created_at"]);
});
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penyedia - JasaGo</title>
    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="container-fluid p-4">

    <div class="mb-4">
        <h3><i class="bi bi-people"></i> Data Penyedia</h3>
        <p class="text-muted">Daftar seluruh akun penyedia jasa JasaGo.</p>
        <a href="dashboard.php" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Daftar Penyedia Jasa</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Status Akun</th>
                        <th>Tanggal Daftar</th>
                    </tr>
                </thead>

<tbody>

    <?php if (count($dataPenyedia) > 0): ?>

        <?php $no = 1; ?>

        <?php foreach ($dataPenyedia as $data): ?>

            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($data["nama"]); ?></td>
                <td><?= htmlspecialchars($data["username"]); ?></td>
                <td><?= htmlspecialchars($data["email"]); ?></td>

                <td>
                    <?php if ($data["status_akun"] == "aktif"): ?>
                        <span class="badge text-bg-success">Aktif</span>
                    <?php elseif ($data["status_akun"] == "menunggu"): ?>
                        <span class="badge text-bg-warning">Menunggu</span>
                    <?php else: ?>
                        <span class="badge text-bg-danger">Ditolak</span>
                    <?php endif; ?>
                </td>

                <td>
                    <?= htmlspecialchars($data["created_at"] ?? "-"); ?>
                </td>
            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="6" class="text-center">
                Belum ada data penyedia.
            </td>
        </tr>

    <?php endif; ?>

</tbody>

            </table>
        </div>
    </div>

</div>

<script src="../assets/js/adminlte.js"></script>
</body>
</html>
