<?php
session_start();
require_once "../config/config.php";

$db = new Database();

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "penyedia") {
    header("Location: ../login.php");
    exit;
}

$id_user = (int) $_SESSION["id_user"];

$dataJasa = $db->getWhere("jasa", [
    "id_user" => $id_user
]);

usort($dataJasa, function ($a, $b) {
    return $b["id_jasa"] - $a["id_jasa"];
});

foreach ($dataJasa as $key => $row) {

    $kategori = $db->get("kategori_jasa", [
        "id_kategori" => $row["id_kategori"]
    ]);

    $dataJasa[$key]["nama_kategori"] =
        $kategori["nama_kategori"] ?? "-";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Jasa Saya | JasaGo</title>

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
            <span class="navbar-brand"><b>Jasa</b>Go</span>
            <span>
                <i class="bi bi-person-circle"></i>
                <?= htmlspecialchars($_SESSION["nama"]); ?>
            </span>
        </div>
    </nav>

    <aside class="app-sidebar bg-dark shadow" data-bs-theme="darkt">

        <div class="sidebar-brand">
            <a href="dashboard.php" class="brand-link text-decoration-none">
                <span class="brand-text fw-bold">JasaGo Penyedia</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column">

                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="jasa_saya.php" class="nav-link active">
                            <i class="nav-icon bi bi-tools"></i>
                            <p>Jasa Saya</p>
                        </a>
                    </li>

                    <li class="nav-header">AKUN</li>

                    <li class="nav-item">
                        <a href="profil.php" class="nav-link">
                            <i class="nav-icon bi bi-person"></i>
                            <p>Profil Saya</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3>Jasa Saya</h3>
                <p class="text-secondary">
                    Kelola layanan jasa yang Anda tawarkan.
                </p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Daftar Jasa Saya</h3>

                        <div class="card-tools">
                            <a href="tambah_jasa.php" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle"></i>
                                Daftarkan Jasa
                            </a>
                        </div>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-striped align-middle">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Jasa</th>
                                    <th>Kategori</th>
                                    <th>Wilayah</th>
                                    <th>Tarif</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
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
                    <?= htmlspecialchars($row["nama_kategori"]); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row["wilayah"]); ?>
                </td>

                <td>
                    Rp<?= number_format($row["tarif_min"], 0, ",", "."); ?>
                    -
                    Rp<?= number_format($row["tarif_max"], 0, ",", "."); ?>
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

                <td>
                    <a href="edit_jasa.php?id=<?= $row["id_jasa"]; ?>"
                       class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <form action="hapus_jasa.php" method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus jasa ini?')">

                        <input type="hidden" name="id_jasa"
                               value="<?= $row["id_jasa"]; ?>">

                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="7" class="text-center">
                Anda belum mendaftarkan jasa.
            </td>
        </tr>

    <?php endif; ?>
</tbody>

                        </table>

                    </div>
                </div>

            </div>
        </div>
    </main>

    <footer class="app-footer">
        <strong>JasaGo</strong> &copy; 2026
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
