<?php
session_start();
require_once "../config/config.php";

$db = new Database();

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit;
}

$pesan = "";

if (isset($_POST["tambah"])) {

    $nama = trim($_POST["nama_kategori"]);
    $deskripsi = trim($_POST["deskripsi"]);

    if ($nama != "") {

        try {
            $simpan = $db->insert("kategori_jasa", [
                "nama_kategori" => $nama,
                "deskripsi" => $deskripsi
            ]);

            if ($simpan) {
                header("Location: kategori.php");
                exit;
            } else {
                $pesan = "Gagal menambahkan kategori!";
            }

        } catch (PDOException $e) {
            $pesan = "Gagal menambahkan kategori!";
        }

    } else {
        $pesan = "Nama kategori tidak boleh kosong!";
    }
}

if (isset($_POST["edit"])) {

    $id = (int) $_POST["id_kategori"];
    $nama = trim($_POST["nama_kategori"]);
    $deskripsi = trim($_POST["deskripsi"]);

    if ($nama != "") {

        try {
            $simpan = $db->save("kategori_jasa", [
                "nama_kategori" => $nama,
                "deskripsi" => $deskripsi
            ], [
                "id_kategori" => $id
            ]);

            if ($simpan) {
                header("Location: kategori.php");
                exit;
            } else {
                $pesan = "Gagal mengubah kategori!";
            }

        } catch (PDOException $e) {
            $pesan = "Gagal mengubah kategori!";
        }

    } else {
        $pesan = "Nama kategori tidak boleh kosong!";
    }
}

if (isset($_GET["hapus"])) {

    $id = (int) $_GET["hapus"];

    try {
        $hapus = $db->del("kategori_jasa", [
            "id_kategori" => $id
        ]);

        if ($hapus) {
            header("Location: kategori.php");
            exit;
        } else {
            $pesan = "Gagal menghapus kategori!";
        }

    } catch (PDOException $e) {
        $pesan = "Gagal menghapus kategori. Pastikan kategori tidak sedang digunakan!";
    }
}

$data_edit = null;

if (isset($_GET["edit"])) {

    $id = (int) $_GET["edit"];

    $data_edit = $db->get("kategori_jasa", [
        "id_kategori" => $id
    ]);
}

$kategori = $db->getWhere("kategori_jasa", []);

usort($kategori, function ($a, $b) {
    return $b["id_kategori"] - $a["id_kategori"];
});
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Kategori | JasaGo</title>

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
                <h3>Data Kategori Jasa</h3>
                <p>Kelola kategori layanan JasaGo.</p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <?php if ($pesan != ""): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($pesan); ?>
                    </div>
                <?php endif; ?>

                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">
                            <?= $data_edit ? "Edit Kategori" : "Tambah Kategori"; ?>
                        </h3>
                    </div>

                    <div class="card-body">
                        <form method="POST">

                            <?php if ($data_edit): ?>
                                <input type="hidden" name="id_kategori"
                                       value="<?= $data_edit["id_kategori"]; ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label class="form-label">Nama Kategori</label>
                                <input type="text"
                                       name="nama_kategori"
                                       class="form-control"
                                       maxlength="100"
                                       value="<?= htmlspecialchars($data_edit["nama_kategori"] ?? ""); ?>"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi"
                                          class="form-control"
                                          rows="3"><?= htmlspecialchars($data_edit["deskripsi"] ?? ""); ?></textarea>
                            </div>

                            <?php if ($data_edit): ?>
                                <button type="submit" name="edit"
                                        class="btn btn-warning">
                                    Simpan Perubahan
                                </button>
                                <a href="kategori.php"
                                   class="btn btn-secondary">Batal</a>
                            <?php else: ?>
                                <button type="submit" name="tambah"
                                        class="btn btn-primary">
                                    Tambah Kategori
                                </button>
                            <?php endif; ?>

                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Daftar Kategori</h3>
                    </div>

                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        
<tbody>

    <?php $no = 1; ?>

    <?php if (count($kategori) > 0): ?>

        <?php foreach ($kategori as $row): ?>

            <tr>
                <td><?= $no++; ?></td>

                <td>
                    <?= htmlspecialchars($row["nama_kategori"]); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row["deskripsi"] ?? ""); ?>
                </td>

                <td>
                    <a href="kategori.php?edit=<?= $row["id_kategori"]; ?>"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <a href="kategori.php?hapus=<?= $row["id_kategori"]; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                        Hapus
                    </a>
                </td>
            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="4" class="text-center">
                Belum ada kategori jasa.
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
