<?php
session_start();
require_once "../config/config.php";

$db = new Database();

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit;
}

$dataJasa = $db->getWhere("jasa", []);

usort($dataJasa, function ($a, $b) {
    return $b["id_jasa"] - $a["id_jasa"];
});

foreach ($dataJasa as $key => $row) {

    $penyedia = $db->get("user", [
        "id_user" => $row["id_user"]
    ]);

    $kategori = $db->get("kategori_jasa", [
        "id_kategori" => $row["id_kategori"]
    ]);

    $dataJasa[$key]["nama_penyedia"] = $penyedia ? $penyedia["nama"] : "-";

    $dataJasa[$key]["nama_kategori"] = $kategori ? $kategori["nama_kategori"] : "-";
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Jasa | JasaGo</title>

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
                <h3>Data Jasa</h3>
                <p>Daftar layanan jasa yang terdaftar di JasaGo.</p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Daftar Jasa Terdaftar</h3>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Jasa</th>
                                    <th>Penyedia</th>
                                    <th>Kategori</th>
                                    <th>Wilayah</th>
                                    <th>Tarif</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            
<tbody>

    <?php $no = 1; ?>

    <?php if (count($dataJasa) > 0): ?>

        <?php foreach ($dataJasa as $row): ?>

            <tr>
                <td><?= $no++; ?></td>

                <td>
                    <?= htmlspecialchars($row["nama_jasa"]); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row["nama_penyedia"]); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row["nama_kategori"]); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row["wilayah"]); ?>
                </td>

                <td>
                    Rp<?= number_format($row["tarif_min"], 0, ',', '.'); ?>
                    -
                    Rp<?= number_format($row["tarif_max"], 0, ',', '.'); ?>
                </td>

                <td>
                    <?php if ($row["status_verifikasi"] == "menunggu"): ?>

                        <span class="badge bg-warning text-dark">Menunggu</span>

                    <?php elseif ($row["status_verifikasi"] == "disetujui"): ?>

                        <span class="badge bg-success">Disetujui</span>

                    <?php else: ?>

                        <span class="badge bg-danger">Ditolak</span>

                    <?php endif; ?>
                </td>
            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="7" class="text-center">
                Belum ada data jasa.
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
