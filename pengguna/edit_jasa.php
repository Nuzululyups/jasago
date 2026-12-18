<?php
session_start();
require_once "../config/config.php";

$db = new Database();

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "penyedia") {
    header("Location: ../login.php");
    exit;
}

$id_user = (int) $_SESSION["id_user"];
$id_jasa = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$pesan = "";

$jasa = $db->get("jasa", [
    "id_jasa" => $id_jasa,
    "id_user" => $id_user
]);

if (!$jasa) {
    die("Data jasa tidak ditemukan atau bukan milik Anda.");
}
if ($jasa["status_verifikasi"] != "disetujui") {
    die("Jasa hanya dapat diedit jika sudah disetujui Admin.");
}

$kategori = $db->getWhere("kategori_jasa", []);

usort($kategori, function ($a, $b) {
    return strcmp($a["nama_kategori"], $b["nama_kategori"]);
});

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_kategori = (int) ($_POST["id_kategori"] ?? 0);
    $nama_jasa = trim($_POST["nama_jasa"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");
    $wilayah = trim($_POST["wilayah"] ?? "");
    $tarif_min = $_POST["tarif_min"] ?? "";
    $tarif_max = $_POST["tarif_max"] ?? "";
    $no_whatsapp = trim($_POST["no_whatsapp"] ?? "");

    $path_database = $jasa["foto"];
    $foto_baru = false;
    $lokasi_foto = null;

    if (
        $nama_jasa == "" ||
        $deskripsi == "" ||
        $wilayah == "" ||
        $no_whatsapp == ""
    ) {
        $pesan = "Semua data wajib diisi kecuali foto.";

    } elseif (
        !is_numeric($tarif_min) ||
        !is_numeric($tarif_max) ||
        $tarif_min < 0 ||
        $tarif_max < $tarif_min
    ) {
        $pesan = "Nominal tarif tidak valid.";

    } else {

        $cekKategori = $db->get("kategori_jasa", [
            "id_kategori" => $id_kategori
        ]);

        if (!$cekKategori) {
            $pesan = "Kategori tidak ditemukan.";
        }
    }
    $daftar_tipe = [];

    if (
        $pesan == "" &&
        isset($_FILES["foto"]) &&
        $_FILES["foto"]["error"] != UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES["foto"]["error"] != UPLOAD_ERR_OK) {
            $pesan = "Foto gagal diunggah.";

        } elseif ($_FILES["foto"]["size"] > 2 * 1024 * 1024) {
            $pesan = "Ukuran foto maksimal 2 MB.";

        } else {

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES["foto"]["tmp_name"]);
            finfo_close($finfo);

            $daftar_tipe = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            if (!isset($daftar_tipe[$mime])) {
                $pesan = "Format foto harus JPG, PNG, atau WEBP.";
            }
        }
    }

    if (
        $pesan == "" &&
        isset($_FILES["foto"]) &&
        $_FILES["foto"]["error"] == UPLOAD_ERR_OK
    ) {

        $folder = "../uploads/jasa/";

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $nama_file = bin2hex(random_bytes(16))
                     . "." . $daftar_tipe[$mime];

        $lokasi_foto = $folder . $nama_file;
        $path_database = "uploads/jasa/" . $nama_file;

        if (move_uploaded_file(
            $_FILES["foto"]["tmp_name"],
            $lokasi_foto
        )) {
            $foto_baru = true;

        } else {
            $pesan = "Gagal menyimpan foto.";
        }
    }

    if ($pesan == "") {

        $hasilUpdate = $db->save("jasa", [
            "id_kategori" => $id_kategori,
            "nama_jasa" => $nama_jasa,
            "deskripsi" => $deskripsi,
            "wilayah" => $wilayah,
            "tarif_min" => $tarif_min,
            "tarif_max" => $tarif_max,
            "no_whatsapp" => $no_whatsapp,
            "foto" => $path_database,
            "status_verifikasi" => "menunggu",
            "id_verifikator" => null
        ], [
            "id_jasa" => $id_jasa,
            "id_user" => $id_user
        ]);

        if ($hasilUpdate) {

            if ($foto_baru && !empty($jasa["foto"])) {
                $foto_lama = "../" . $jasa["foto"];

                if (file_exists($foto_lama)) {
                    unlink($foto_lama);
                }
            }

            header("Location: jasa_saya.php?berhasil_edit=1");
            exit;

        } else {

            if (
                $foto_baru &&
                $lokasi_foto !== null &&
                file_exists($lokasi_foto)
            ) {
                unlink($lokasi_foto);
            }

            $pesan = "Gagal memperbarui data jasa.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Jasa - JasaGo</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <span class="navbar-brand fw-bold">JasaGo</span>
            <a href="jasa_saya.php" class="btn btn-secondary btn-sm">
                Kembali
            </a>
        </div>
    </nav>

    <main class="app-main">
        <div class="app-content">
            <div class="container-fluid py-4">

                <h3 class="mb-4">Edit Data Jasa</h3>

                <?php if ($pesan != ""): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($pesan) ?>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">

                        <form method="POST" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label class="form-label">Kategori Jasa</label>
                                <select name="id_kategori" class="form-control" required>                               
                                    <?php foreach ($kategori as $k): ?>
                                        <option value="<?= $k["id_kategori"]; ?>"
                                            <?= $k["id_kategori"] == $jasa["id_kategori"] ? "selected" : ""; ?>>
                                            <?= htmlspecialchars($k["nama_kategori"]); ?>
                                        </option>
                                   <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Jasa</label>
                                <input type="text" name="nama_jasa"
                                    class="form-control" required
                                    value="<?= htmlspecialchars($jasa["nama_jasa"]) ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control"
                                    rows="4" required><?= htmlspecialchars($jasa["deskripsi"]) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Wilayah Layanan</label>
                                <input type="text" name="wilayah"
                                    class="form-control" required
                                    value="<?= htmlspecialchars($jasa["wilayah"]) ?>">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tarif Minimum</label>
                                    <input type="number" name="tarif_min"
                                        class="form-control" min="0" required
                                        value="<?= htmlspecialchars($jasa["tarif_min"]) ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tarif Maksimum</label>
                                    <input type="number" name="tarif_max"
                                        class="form-control" min="0" required
                                        value="<?= htmlspecialchars($jasa["tarif_max"]) ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nomor WhatsApp</label>
                                <input type="text" name="no_whatsapp"
                                    class="form-control" required
                                    value="<?= htmlspecialchars($jasa["no_whatsapp"]) ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Foto Jasa (Opsional)</label>

                                <?php if (!empty($jasa["foto"])): ?>
                                    <div class="mb-2">
                                        <img src="../<?= htmlspecialchars($jasa["foto"]) ?>"
                                            alt="Foto jasa"
                                            style="width:150px; height:110px; object-fit:cover;">
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted">Belum ada foto jasa.</p>
                                <?php endif; ?>

                                <input type="file" name="foto"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp">

                                <small class="text-muted">
                                    Kosongkan jika tidak ingin mengganti foto.
                                    Maksimal 2 MB.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
                            </button>

                            <a href="jasa_saya.php" class="btn btn-secondary">
                                Batal
                            </a>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </main>

</div>

<script src="../assets/js/adminlte.js"></script>

</body>
</html>
