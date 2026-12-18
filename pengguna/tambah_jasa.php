<?php
session_start();
require_once "../config/config.php";

$db = new Database();

// Cek login penyedia
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "penyedia") {
    header("Location: ../login.php");
    exit;
}

$id_user = (int) $_SESSION["id_user"];
$pesan = "";

// Mengambil daftar kategori
$kategori = $db->getWhere("kategori_jasa", []);

// Mengurutkan kategori berdasarkan nama
usort($kategori, function ($a, $b) {
    return strcmp($a["nama_kategori"], $b["nama_kategori"]);
});

// PROSES FORM PENDAFTARAN
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_kategori = (int) ($_POST["id_kategori"] ?? 0);
    $nama_jasa = trim($_POST["nama_jasa"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");
    $wilayah = trim($_POST["wilayah"] ?? "");
    $tarif_min = $_POST["tarif_min"] ?? "";
    $tarif_max = $_POST["tarif_max"] ?? "";
    $no_whatsapp = trim($_POST["no_whatsapp"] ?? "");

    // Validasi tarif
    if (
        !is_numeric($tarif_min) ||
        !is_numeric($tarif_max) ||
        $tarif_min < 0 ||
        $tarif_max < $tarif_min
    ) {
        $pesan = "Tarif tidak valid. Periksa kembali tarif minimum dan maksimum.";
    }

    // Validasi kategori
    if ($pesan == "") {
        $cekKategori = $db->get("kategori_jasa", [
            "id_kategori" => $id_kategori
        ]);

        if (!$cekKategori) {
            $pesan = "Kategori tidak ditemukan.";
        }
    }

    // VALIDASI DAN UPLOAD FOTO (OPSIONAL)
    $path_database = null;
    $lokasi_foto = null;
    $daftar_tipe = [];

    if (
        isset($_FILES["foto"]) &&
        $_FILES["foto"]["error"] != UPLOAD_ERR_NO_FILE
    ) {
        if ($_FILES["foto"]["error"] != UPLOAD_ERR_OK) {
            $pesan = "Terjadi kesalahan saat mengunggah foto.";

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

    // SIMPAN DATA JASA
    if ($pesan == "") {

        // Upload foto jika penyedia memilih foto
        if (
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

            if (!move_uploaded_file(
                $_FILES["foto"]["tmp_name"],
                $lokasi_foto
            )) {
                $pesan = "Gagal mengunggah foto. Coba lagi.";
            }
        }

        // Simpan data jasa menggunakan Database
        if ($pesan == "") {

            $hasilSimpan = $db->insert("jasa", [
                "id_user" => $id_user,
                "id_kategori" => $id_kategori,
                "id_verifikator" => null,
                "nama_jasa" => $nama_jasa,
                "deskripsi" => $deskripsi,
                "wilayah" => $wilayah,
                "tarif_min" => $tarif_min,
                "tarif_max" => $tarif_max,
                "no_whatsapp" => $no_whatsapp,
                "foto" => $path_database,
                "status_verifikasi" => "menunggu"
            ]);

            if ($hasilSimpan) {
                header("Location: dashboard.php?berhasil=1");
                exit;

            } else {
                // Hapus foto jika data gagal disimpan
                if (
                    $lokasi_foto !== null &&
                    file_exists($lokasi_foto)
                ) {
                    unlink($lokasi_foto);
                }

                $pesan = "Gagal menyimpan data jasa. Silakan coba lagi.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftarkan Jasa | JasaGo</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <span class="navbar-brand"><b>Jasa</b>Go</span>
            <span>Halo, <?= htmlspecialchars($_SESSION["nama"]); ?></span>
        </div>
    </nav>

    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3>Daftarkan Jasa</h3>
                <p>Lengkapi informasi layanan jasa Anda.</p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Form Pendaftaran Jasa</h3>
                    </div>

                    <div class="card-body">

                        <?php if ($pesan != ""): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($pesan); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label class="form-label">Nama Jasa</label>
                                <input type="text"
                                       name="nama_jasa"
                                       class="form-control"
                                       maxlength="150"
                                       placeholder="Contoh: Jasa Perbaikan Kulkas"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kategori Jasa</label>
                                <select name="id_kategori"
                                        class="form-select" required>
                                    <option value="">-- Pilih Kategori --</option>

                                    <?php foreach ($kategori as $kat): ?>
                                        <option value="<?= $kat["id_kategori"]; ?>">
                                           <?= htmlspecialchars($kat["nama_kategori"]); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi Jasa</label>
                                <textarea name="deskripsi"
                                          class="form-control"
                                          rows="4"
                                          placeholder="Jelaskan layanan yang ditawarkan..."
                                          required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Wilayah Layanan</label>
                                <input type="text"
                                       name="wilayah"
                                       class="form-control"
                                       maxlength="150"
                                       placeholder="Contoh: Purwokerto dan sekitarnya"
                                       required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tarif Minimum (Rp)</label>
                                    <input type="number"
                                           name="tarif_min"
                                           class="form-control"
                                           min="0"
                                           step="0.01"
                                           placeholder="50000"
                                           required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tarif Maksimum (Rp)</label>
                                    <input type="number"
                                           name="tarif_max"
                                           class="form-control"
                                           min="0"
                                           step="0.01"
                                           placeholder="150000"
                                           required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nomor WhatsApp</label>
                                <input type="tel"
                                       name="no_whatsapp"
                                       class="form-control"
                                       maxlength="20"
                                       placeholder="Contoh: 081234567890"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Foto Jasa</label>
                                <input type="file"
                                       name="foto"
                                       class="form-control"
                                       accept=".jpg,.jpeg,.png,.webp">
                                <small class="text-muted">
                                    Foto bersifat opsional. Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Daftarkan Jasa
                            </button>

                            <a href="dashboard.php" class="btn btn-secondary">
                                Kembali
                            </a>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
