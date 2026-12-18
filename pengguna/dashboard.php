<?php
session_start();
require_once "../config/config.php";

$db = new Database();

// Keamanan halaman penyedia
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "penyedia") {
    header("Location: ../login.php");
    exit;
}

$id_user = (int) $_SESSION["id_user"];

// Menghitung jumlah jasa berdasarkan status
$totalJasa = $db->countWhere("jasa", [
    "id_user" => $id_user
]);

$totalMenunggu = $db->countWhere("jasa", [
    "id_user" => $id_user,
    "status_verifikasi" => "menunggu"
]);

$totalDisetujui = $db->countWhere("jasa", [
    "id_user" => $id_user,
    "status_verifikasi" => "disetujui"
]);

$totalDitolak = $db->countWhere("jasa", [
    "id_user" => $id_user,
    "status_verifikasi" => "ditolak"
]);

// Mengambil semua jasa milik penyedia
$dataTerbaru = $db->getWhere("jasa", [
    "id_user" => $id_user
]);

// Mengurutkan jasa dari yang terbaru
usort($dataTerbaru, function ($a, $b) {
    return $b["id_jasa"] - $a["id_jasa"];
});

// Mengambil maksimal 5 jasa terbaru
$dataTerbaru = array_slice($dataTerbaru, 0, 5);

// Mengambil nama kategori setiap jasa
foreach ($dataTerbaru as $key => $row) {

    $kategori = $db->get("kategori_jasa", [
        "id_kategori" => $row["id_kategori"]
    ]);

    $dataTerbaru[$key]["nama_kategori"] =
        $kategori["nama_kategori"] ?? "-";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Penyedia | JasaGo</title>
    
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/adminlte.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- Navbar -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <button class="btn btn-light" data-lte-toggle="sidebar"
                    data-lte-target=".app-sidebar">
                <i class="bi bi-list"></i>
            </button>

            <span class="navbar-brand ms-2"><b>Jasa</b>Go</span>

            <div class="ms-auto">
                <span class="text-secondary">
                    <i class="bi bi-person-circle"></i>
                    <?= htmlspecialchars($_SESSION["nama"]); ?>
                </span>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="dashboard.php"
               class="brand-link text-decoration-none">
                <span class="brand-text fw-bold">JasaGo Penyedia</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column">

                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link active">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">KELOLA LAYANAN</li>

                    <li class="nav-item">
                        <a href="jasa_saya.php" class="nav-link">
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

    <!-- Konten utama -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-1">Dashboard</h3>
                <p class="text-secondary">
                    Ringkasan aktivitas layanan Anda di JasaGo.
                </p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <!-- Sambutan -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h4>
                            Selamat Datang,
                            <?= htmlspecialchars($_SESSION["nama"]); ?>!
                        </h4>

                        <p class="text-secondary mb-0">
                            Kelola layanan jasa Anda dan pantau status
                            verifikasi melalui dashboard JasaGo.
                        </p>
                    </div>
                </div>

                <!-- Ringkasan -->
                <div class="row">

                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-primary">
                            <div class="inner">
                                <h3><?= $totalJasa; ?></h3>
                                <p>Total Jasa</p>
                            </div>
                            <i class="small-box-icon bi bi-tools"></i>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-warning">
                            <div class="inner">
                                <h3><?= $totalMenunggu; ?></h3>
                                <p>Menunggu Verifikasi</p>
                            </div>
                            <i class="small-box-icon bi bi-clock-history"></i>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-success">
                            <div class="inner">
                                <h3><?= $totalDisetujui; ?></h3>
                                <p>Jasa Disetujui</p>
                            </div>
                            <i class="small-box-icon bi bi-check-circle"></i>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-danger">
                            <div class="inner">
                                <h3><?= $totalDitolak; ?></h3>
                                <p>Jasa Ditolak</p>
                            </div>
                            <i class="small-box-icon bi bi-x-circle"></i>
                        </div>
                    </div>

                </div>

                <!-- Jasa Terbaru -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-clock-history"></i>
                            Jasa Terbaru
                        </h3>
                    </div>

                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Jasa</th>
                                    <th>Kategori</th>
                                    <th>Wilayah</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                         
<tbody>
    <?php $no = 1; ?>

    <?php if (count($dataTerbaru) > 0): ?>

        <?php foreach ($dataTerbaru as $row): ?>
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
            <td colspan="5" class="text-center">
                Belum ada jasa yang didaftarkan.
            </td>
        </tr>

    <?php endif; ?>
</tbody>

                        </table>
                    </div>

                    <div class="card-footer">
                        <a href="jasa_saya.php" class="btn btn-primary btn-sm">
                            Lihat Semua Jasa
                        </a>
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

</body>
</html>
