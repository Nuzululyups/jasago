<?php
session_start();
require_once "../config/config.php";

$db = new Database();

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../login.php");
    exit;
}

$totalPenyedia = $db->countWhere("user", [
    'role' => 'penyedia'
]);

$totalMenunggu = $db->countWhere("user", [
    'role' => 'penyedia',
    'status_akun' => 'menunggu'
]);

$totalJasa = $db->count("jasa");

$totalKategori = $db->count("kategori_jasa");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Admin | JasaGo</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/adminlte.css">


<style>
    :root {
        --jasago-blue: #2563EB;
        --jasago-dark: #172554;
        --jasago-light: #DBEAFE;
    }

    body {
        background: #F8FAFC !important;
    }

    /* Navbar */
    .app-header {
        background: #FFFFFF !important;
        border-bottom: 1px solid #E2E8F0;
    }

    /* Sidebar */
    .app-sidebar {
        background: var(--jasago-dark) !important;
    }

    .sidebar-brand {
        background: #1E40AF !important;
    }

    .sidebar-menu .nav-link {
        color: #DBEAFE !important;
        border-radius: 8px;
        margin: 3px 10px;
    }

    .sidebar-menu .nav-link:hover {
        background: #1E40AF !important;
        color: #FFFFFF !important;
    }

    .sidebar-menu .nav-link.active {
        background: var(--jasago-blue) !important;
        color: #FFFFFF !important;
    }
    .app-content-header h3 {
        color: var(--jasago-light);
        font-weight: 700;
    }

    .small-box {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: 0.2s;
    }

    .small-box:hover {
        transform: translateY(-3px);
    }

    .small-box .inner h3 {
        font-weight: 700;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }

    .card-header {
        background: #FFFFFF;
        border-bottom: 1px solid #E2E8F0;
        padding: 16px 20px;
    }

    .card-title {
        color: var(--jasago-dark);
        font-weight: 700;
    }

    .card-body {
        padding: 22px;
    }

    .app-footer {
        background: #FFFFFF;
        border-top: 1px solid #E2E8F0;
    }
</style>

</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <button class="nav-link"
                            data-lte-toggle="sidebar"
                            data-lte-target=".app-sidebar">
                        <i class="bi bi-list"></i>
                    </button>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link">
                        <i class="bi bi-person-circle"></i>
                        <?= htmlspecialchars($_SESSION["nama"]); ?>
                    </span>
                </li>
            </ul>
        </div>
    </nav>

    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="dashboard.php" class="brand-link text-decoration-none">
                <span class="brand-text fw-bold">JasaGo Admin</span>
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

                    <li class="nav-header">MENU DATA</li>

                    <li class="nav-item">
                        <a href="kategori.php" class="nav-link">
                            <i class="nav-icon bi bi-grid"></i>
                            <p>Kategori Jasa</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="jasa.php" class="nav-link">
                            <i class="nav-icon bi bi-tools"></i>
                            <p>Data Jasa</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="penyedia.php" class="nav-link">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Data Penyedia</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="verifikasi_penyedia.php" class="nav-link">
                            <i class="nav-icon bi bi-person-check"></i>
                            <p>Verifikasi Penyedia</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="verifikasi.php" class="nav-link">
                            <i class="nav-icon bi bi-clipboard-check"></i>
                            <p>Verifikasi Jasa</p>
                        </a>
                    </li>

                    <li class="nav-header">AKUN</li>

                    <li class="nav-item">
                        <a href="profil.php" class="nav-link">
                            <i class="nav-icon bi bi-person-circle"></i>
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
                <h3 class="mb-1">Dashboard</h3>
                <p class="text-secondary">
                    Selamat datang di halaman Admin JasaGo.
                </p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="row">

                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-primary">
                            <div class="inner">
                                <h3><?= $totalPenyedia; ?></h3>
                                <p>Total Penyedia</p>
                            </div>
                            <i class="small-box-icon bi bi-people"></i>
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
                                <h3><?= $totalJasa; ?></h3>
                                <p>Total Jasa</p>
                            </div>
                            <i class="small-box-icon bi bi-tools"></i>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-danger">
                            <div class="inner">
                                <h3><?= $totalKategori; ?></h3>
                                <p>Total Kategori</p>
                            </div>
                            <i class="small-box-icon bi bi-grid"></i>
                        </div>
                    </div>

                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">
                            <i class="bi bi-info-circle"></i>
                            Informasi Sistem
                        </h5>
                    </div>

                    <div class="card-body">
                        <h5>Halo, Administrator!</h5>
                        <p class="mb-0">
                            Selamat mengelola data layanan dan penyedia jasa
                            melalui sistem informasi JasaGo.
                        </p>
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