<?php
require_once "config/config.php";

$db = new Database();

function e($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}
$id_jasa = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$jasa = null;

if ($id_jasa > 0) {

    $jasa = $db->get("jasa", [
        "id_jasa" => $id_jasa,
        "status_verifikasi" => "disetujui"
    ]);

    if ($jasa) {
        $kategori = $db->get("kategori_jasa", [
            "id_kategori" => $jasa["id_kategori"]
        ]);
        $penyedia = $db->get("user", [
            "id_user" => $jasa["id_user"],
            "role" => "penyedia"
        ]);
        if (!$kategori || !$penyedia) {
            $jasa = null;
        } else {
            $jasa["nama_kategori"] = $kategori["nama_kategori"];
            $jasa["nama_penyedia"] = $penyedia["nama"];
        }
    }
}

$nomorWA = "";

if ($jasa && !empty($jasa["no_whatsapp"])) {
    $nomorWA = preg_replace('/\D/', '', $jasa["no_whatsapp"]);
    if (substr($nomorWA, 0, 1) === "0") {
        $nomorWA = "62" . substr($nomorWA, 1);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Detail Jasa | JasaGo</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f8fafc;
    color: #1e293b;
}

a {
    text-decoration: none;
}

.navbar {
    background: white;
    padding: 18px 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 12px rgba(0,0,0,.05);
}

.logo {
    font-size: 27px;
    font-weight: 800;
    color: #2563eb;
}

.nav-links {
    display: flex;
    gap: 25px;
}

.nav-links a {
    color: #475569;
    font-size: 14px;
    font-weight: 600;
}

.nav-links a:hover {
    color: #2563eb;
}

.btn-login {
    background: #2563eb;
    color: white !important;
    padding: 11px 22px;
    border-radius: 9px;
}

.container {
    max-width: 1050px;
    margin: 45px auto;
    padding: 0 20px;
}

.breadcrumb {
    margin-bottom: 25px;
    font-size: 14px;
    color: #64748b;
}

.breadcrumb a {
    color: #2563eb;
}

.detail-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 17px;
    overflow: hidden;
    display: grid;
    grid-template-columns: 42% 58%;
}

.detail-image {
    background: #dbeafe;
    min-height: 350px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 85px;
    overflow: hidden;
}

.detail-image img {
    width: 100%;
    height: 100%;
    min-height: 350px;
    object-fit: cover;
}

.detail-content {
    padding: 35px;
}

.category {
    display: inline-block;
    background: #eff6ff;
    color: #2563eb;
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 15px;
}

.detail-content h1 {
    font-size: 29px;
    color: #172554;
    margin-bottom: 15px;
}

.info {
    color: #64748b;
    font-size: 14px;
    margin-bottom: 12px;
}

.price-box {
    background: #eff6ff;
    padding: 18px;
    border-radius: 12px;
    margin: 23px 0;
}

.price-box small {
    color: #64748b;
    display: block;
    margin-bottom: 7px;
}

.price {
    color: #2563eb;
    font-size: 22px;
    font-weight: 800;
}

.description {
    margin-top: 28px;
    line-height: 1.8;
}

.description h3 {
    margin-bottom: 12px;
    color: #1e293b;
}

.description p {
    color: #64748b;
    font-size: 14px;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

.contact-box {
    margin-top: 28px;
    padding-top: 22px;
    border-top: 1px solid #e2e8f0;
}

.contact-box h3 {
    margin-bottom: 14px;
}

.btn-wa {
    display: block;
    background: #16a34a;
    color: white;
    text-align: center;
    padding: 14px;
    border-radius: 10px;
    font-weight: 700;
}

.btn-wa:hover {
    background: #15803d;
}

.no-wa {
    background: #f1f5f9;
    color: #64748b;
    padding: 13px;
    border-radius: 9px;
    font-size: 13px;
}

.not-found {
    background: white;
    padding: 55px 25px;
    text-align: center;
    border-radius: 15px;
    border: 1px solid #e2e8f0;
}

.not-found h2 {
    margin-bottom: 12px;
}

.not-found p {
    color: #64748b;
    margin-bottom: 22px;
}

.btn-back {
    display: inline-block;
    background: #2563eb;
    color: white;
    padding: 12px 22px;
    border-radius: 9px;
}

.footer {
    background: #172554;
    color: white;
    text-align: center;
    padding: 35px 8%;
    margin-top: 65px;
}

.footer p {
    color: #bfdbfe;
    font-size: 13px;
    margin-top: 10px;
}

@media(max-width: 700px) {
    .navbar {
        padding: 15px 5%;
    }

    .logo {
        font-size: 22px;
    }

    .nav-links {
        gap: 12px;
    }

    .nav-links a {
        font-size: 12px;
    }

    .detail-card {
        grid-template-columns: 1fr;
    }

    .detail-image,
    .detail-image img {
        min-height: 230px;
        max-height: 280px;
    }

    .detail-content {
        padding: 23px;
    }

    .detail-content h1 {
        font-size: 24px;
    }

    .price {
        font-size: 19px;
    }
}
</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">JasaGo.</div>

    <div class="nav-links">
        <a href="index.php">Beranda</a>
        <a href="daftar_jasa.php">Daftar Jasa</a>
        <a href="login.php" class="btn-login">Login</a>
    </div>
</nav>

<main class="container">

    <div class="breadcrumb">
        <a href="index.php">Beranda</a>
        /
        <a href="daftar_jasa.php">Daftar Jasa</a>
        / Detail Jasa
    </div>

    <?php if ($jasa): ?>

        <div class="detail-card">

            <div class="detail-image">
                <?php if (!empty($jasa["foto"])): ?>
                    <img
                        src="<?= e($jasa["foto"]) ?>"
                        alt="<?= e($jasa["nama_jasa"]) ?>"
                    >
                <?php else: ?>
                    🔧
                <?php endif; ?>
            </div>

            <div class="detail-content">

                <span class="category">
                    <?= e($jasa["nama_kategori"]) ?>
                </span>

                <h1><?= e($jasa["nama_jasa"]) ?></h1>

                <p class="info">
                    👤 Penyedia: <?= e($jasa["nama_penyedia"]) ?>
                </p>

                <p class="info">
                    📍 Wilayah layanan: <?= e($jasa["wilayah"]) ?>
                </p>

                <div class="price-box">
                    <small>Estimasi Tarif Jasa</small>

                    <div class="price">
                        Rp<?= number_format((float)$jasa["tarif_min"], 0, ",", ".") ?>
                        -
                        Rp<?= number_format((float)$jasa["tarif_max"], 0, ",", ".") ?>
                    </div>
                </div>

                <div class="description">
                    <h3>Deskripsi Jasa</h3>

                    <p><?= e($jasa["deskripsi"]) ?></p>
                </div>

                <div class="contact-box">
                    <h3>Hubungi Penyedia</h3>

                    <?php if ($nomorWA !== ""): ?>

                        <a
                            href="https://wa.me/<?= e($nomorWA) ?>?text=<?= rawurlencode('Halo, saya menemukan jasa ' . $jasa['nama_jasa'] . ' di JasaGo. Apakah jasa ini masih tersedia?') ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn-wa"
                        >
                            Hubungi via WhatsApp
                        </a>

                    <?php else: ?>

                        <div class="no-wa">
                            Nomor WhatsApp penyedia belum tersedia.
                        </div>

                    <?php endif; ?>
                </div>

            </div>
        </div>

    <?php else: ?>

        <div class="not-found">
            <h2>Jasa Tidak Ditemukan</h2>

            <p>
                Jasa mungkin sudah tidak tersedia atau belum disetujui oleh Admin.
            </p>

            <a href="daftar_jasa.php" class="btn-back">
                Kembali ke Daftar Jasa
            </a>
        </div>

    <?php endif; ?>

</main>

<footer class="footer">
    <h2>JasaGo.</h2>
    <p>Solusi mudah menemukan jasa tukang dan reparasi lokal.</p>
    <p>&copy; 2026 JasaGo. All Rights Reserved.</p>
</footer>

</body>
</html>
