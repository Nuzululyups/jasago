<?php
require_once "config/config.php";

$db = new Database();

$keyword = trim($_GET["keyword"] ?? "");
$kategori = (int) ($_GET["kategori"] ?? 0);

$dataJasa = $db->getWhere("jasa", [
    "status_verifikasi" => "disetujui"
]);
$dataKategori = $db->getWhere("kategori_jasa", []);

usort($dataKategori, function ($a, $b) {
    return strcasecmp($a["nama_kategori"], $b["nama_kategori"]);
});
$daftarJasa = [];

foreach ($dataJasa as $jasa) {

    if ($kategori > 0 && $jasa["id_kategori"] != $kategori) {
        continue;
    }
    $dataKat = $db->get("kategori_jasa", [
        "id_kategori" => $jasa["id_kategori"]
    ]);
    $penyedia = $db->get("user", [
        "id_user" => $jasa["id_user"]
    ]);
    if (!$dataKat || !$penyedia) {
        continue;
    }
    $jasa["nama_kategori"] = $dataKat["nama_kategori"];
    $jasa["nama_penyedia"] = $penyedia["nama"];
    if ($keyword != "") {

        $teksCari = strtolower(
            $jasa["nama_jasa"] . " " .
            $jasa["deskripsi"] . " " .
            $jasa["wilayah"] . " " .
            $jasa["nama_kategori"] . " " .
            $jasa["nama_penyedia"]
        );

        if (strpos($teksCari, strtolower($keyword)) === false) {
            continue;
        }
    }

    $daftarJasa[] = $jasa;
}
usort($daftarJasa, function ($a, $b) {
    return $b["id_jasa"] <=> $a["id_jasa"];
});
function e($teks) {
    return htmlspecialchars($teks ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar Jasa | JasaGo</title>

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
    align-items: center;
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

.header {
    background: linear-gradient(135deg, #eff6ff, #dbeafe);
    padding: 55px 8%;
}

.header h1 {
    color: #172554;
    font-size: 34px;
    margin-bottom: 12px;
}

.header p {
    color: #64748b;
    font-size: 15px;
}

.container {
    padding: 45px 8% 70px;
}

.filter-box {
    background: white;
    padding: 22px;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    margin-bottom: 30px;
}

.filter-form {
    display: flex;
    gap: 12px;
}

.filter-form input,
.filter-form select {
    flex: 1;
    min-width: 0;
    padding: 13px;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    outline: none;
    font-size: 14px;
    background: white;
}

.filter-form input:focus,
.filter-form select:focus {
    border-color: #2563eb;
}

.btn-cari {
    background: #2563eb;
    color: white;
    border: none;
    padding: 13px 25px;
    border-radius: 9px;
    font-weight: 700;
    cursor: pointer;
}

.btn-cari:hover {
    background: #1d4ed8;
}

.heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 23px;
}

.heading h2 {
    font-size: 24px;
}

.heading span {
    color: #64748b;
    font-size: 13px;
}

.services {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

.card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 15px;
    overflow: hidden;
    transition: .2s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,.07);
}

.card-image {
    height: 180px;
    background: #dbeafe;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 55px;
    overflow: hidden;
}

.card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.card-content {
    padding: 20px;
}

.category-label {
    display: inline-block;
    background: #eff6ff;
    color: #2563eb;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 12px;
}

.card h3 {
    font-size: 18px;
    margin-bottom: 12px;
}

.info {
    color: #64748b;
    font-size: 13px;
    margin-bottom: 9px;
}

.price {
    color: #2563eb;
    font-size: 15px;
    font-weight: 800;
    margin: 16px 0;
}

.btn-detail {
    display: block;
    text-align: center;
    background: #2563eb;
    color: white;
    padding: 11px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
}

.btn-detail:hover {
    background: #1d4ed8;
}

.empty {
    background: white;
    border: 1px dashed #bfdbfe;
    padding: 45px 20px;
    text-align: center;
    border-radius: 14px;
    color: #64748b;
    grid-column: 1 / -1;
}

.empty h3 {
    color: #334155;
    margin-bottom: 10px;
}

.footer {
    background: #172554;
    color: white;
    text-align: center;
    padding: 35px 8%;
}

.footer p {
    color: #bfdbfe;
    font-size: 13px;
    margin-top: 10px;
}

@media(max-width: 850px) {
    .services {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 600px) {
    .navbar {
        padding: 15px 5%;
    }

    .logo {
        font-size: 22px;
    }

    .nav-links {
        gap: 10px;
    }

    .nav-links a {
        font-size: 12px;
    }

    .header {
        padding: 40px 5%;
    }

    .header h1 {
        font-size: 27px;
    }

    .container {
        padding: 35px 5%;
    }

    .filter-form {
        flex-direction: column;
    }

    .services {
        grid-template-columns: 1fr;
    }

    .heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 8px;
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

<section class="header">
    <h1>Temukan Jasa yang Anda Butuhkan</h1>
    <p>Cari berbagai layanan tukang dan reparasi di sekitar Anda.</p>
</section>

<main class="container">

    <div class="filter-box">
        <form action="daftar_jasa.php" method="GET" class="filter-form">

            <input
                type="text"
                name="keyword"
                placeholder="Cari nama jasa, wilayah, atau penyedia..."
                value="<?= e($keyword) ?>"
            >

            <select name="kategori">
                <option value="0">Semua Kategori</option>

                <?php foreach ($dataKategori as $kat): ?>
                    <option
                        value="<?= (int)$kat["id_kategori"] ?>"
                        <?= $kategori == $kat["id_kategori"] ? "selected" : "" ?>
                    >
                        <?= e($kat["nama_kategori"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn-cari">Cari</button>

        </form>
    </div>

    <div class="heading">
        <h2>Daftar Jasa Tersedia</h2>
        <span>
            <?= count($daftarJasa) ?> jasa ditemukan
        </span>
    </div>

    <div class="services">

        <?php if (count($daftarJasa) > 0): ?>

            <?php foreach ($daftarJasa as $jasa): ?>

                <div class="card">

                    <div class="card-image">
                        <?php if (!empty($jasa["foto"])): ?>
                            <img
                                src="<?= e($jasa["foto"]) ?>"
                                alt="<?= e($jasa["nama_jasa"]) ?>"
                            >
                        <?php else: ?>
                            🔧
                        <?php endif; ?>
                    </div>

                    <div class="card-content">

                        <span class="category-label">
                            <?= e($jasa["nama_kategori"]) ?>
                        </span>

                        <h3><?= e($jasa["nama_jasa"]) ?></h3>

                        <p class="info">
                            👤 <?= e($jasa["nama_penyedia"]) ?>
                        </p>

                        <p class="info">
                            📍 <?= e($jasa["wilayah"]) ?>
                        </p>

                        <div class="price">
                            Rp<?= number_format((float)$jasa["tarif_min"], 0, ",", ".") ?>
                            -
                            Rp<?= number_format((float)$jasa["tarif_max"], 0, ",", ".") ?>
                        </div>

                        <a
                            href="detail_jasa.php?id=<?= (int)$jasa["id_jasa"] ?>"
                            class="btn-detail"
                        >
                            Lihat Detail
                        </a>

                    </div>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="empty">
                <h3>Jasa Tidak Ditemukan</h3>
                <p>
                    Coba gunakan kata kunci lain atau pilih kategori berbeda.
                </p>
            </div>

        <?php endif; ?>

    </div>

</main>

<footer class="footer">
    <h2>JasaGo.</h2>
    <p>Solusi mudah menemukan jasa tukang dan reparasi lokal.</p>
    <p>&copy; 2026 JasaGo. All Rights Reserved.</p>
</footer>

</body>
</html>
