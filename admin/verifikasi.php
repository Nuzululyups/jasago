<?php
session_start();
require_once "../config/config.php";

$db = new Database();
$pesan = "";

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit;
}
if (isset($_POST["id_jasa"]) && isset($_POST["aksi"])) {

    $id_jasa = (int) $_POST["id_jasa"];
    $aksi = $_POST["aksi"];
    $id_admin = (int) $_SESSION["id_user"];

    if ($aksi == "disetujui" || $aksi == "ditolak") {

        $cek = $db->get("jasa", [
            "id_jasa" => $id_jasa,
            "status_verifikasi" => "menunggu"
        ]);

        if ($cek) {

            $simpan = $db->save("jasa", [
                "status_verifikasi" => $aksi,
                "id_verifikator" => $id_admin
            ], [
                "id_jasa" => $id_jasa,
                "status_verifikasi" => "menunggu"
            ]);

            if ($simpan == 1) {
                header("Location: verifikasi.php?berhasil=1");
                exit;
            } else {
                $pesan = "Gagal memproses verifikasi jasa.";
            }

        } else {
            $pesan = "Data jasa tidak ditemukan atau sudah diverifikasi.";
        }

    } else {
        $pesan = "Aksi verifikasi tidak valid.";
    }
}

if (isset($_GET["berhasil"])) {
    $pesan = "Verifikasi jasa berhasil diperbarui!";
}

$dataJasa = $db->getWhere("jasa", [
    "status_verifikasi" => "menunggu"
]);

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
    <title>Verifikasi Jasa | JasaGo</title>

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
                <h3>Verifikasi Jasa</h3>
                <p>Periksa dan verifikasi jasa dari penyedia.</p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <?php if ($pesan != ""): ?>
                    <div class="alert alert-info">
                        <?= htmlspecialchars($pesan); ?>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Jasa Menunggu Verifikasi</h3>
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
                    <?= htmlspecialchars($row["nama_penyedia"] ?? "-"); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row["nama_kategori"] ?? "-"); ?>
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
                    <form method="POST" class="d-flex gap-1">

                        <input type="hidden"
                               name="id_jasa"
                               value="<?= $row["id_jasa"]; ?>">

                        <button type="submit"
                                name="aksi"
                                value="disetujui"
                                class="btn btn-success btn-sm"
                                onclick="return confirm('Setujui jasa ini?')">
                            Setujui
                        </button>

                        <button type="submit"
                                name="aksi"
                                value="ditolak"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Tolak jasa ini?')">
                            Tolak
                        </button>

                    </form>
                </td>
            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="7" class="text-center">
                Tidak ada jasa yang menunggu verifikasi.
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
