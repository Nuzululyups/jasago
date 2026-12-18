<?php
require_once "config/config.php";

$db = new Database();

function e($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

$queryKategori = $db->getWhere("kategori_jasa", []);

usort($queryKategori, function ($a, $b) {
    return strcmp($a["nama_kategori"], $b["nama_kategori"]);
});

$queryJasa = $db->getWhere("jasa", [
    "status_verifikasi" => "disetujui"
]);

usort($queryJasa, function ($a, $b) {
    return $b["id_jasa"] <=> $a["id_jasa"];
});

$queryJasa = array_slice($queryJasa, 0, 6);

foreach ($queryJasa as $key => $jasa) {

    $kategori = $db->get("kategori_jasa", [
        "id_kategori" => $jasa["id_kategori"]
    ]);

    $penyedia = $db->get("user", [
        "id_user" => $jasa["id_user"],
        "role" => "penyedia"
    ]);

    if (!$kategori || !$penyedia) {
        unset($queryJasa[$key]);
        continue;
    }

    $queryJasa[$key]["nama_kategori"] = $kategori["nama_kategori"];
    $queryJasa[$key]["nama_penyedia"] = $penyedia["nama"];
}

$queryJasa = array_values($queryJasa);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>JasaGo | Temukan Jasa Lokal</title>

    <style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', Arial, sans-serif; background: #f8fafc; color: #1e293b; }
a { text-decoration: none; }
.navbar { background: white; padding: 18px 8%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 12px rgba(0,0,0,.05); position: sticky; top: 0; z-index: 100; }
.logo { font-size: 27px; font-weight: 800; color: #2563eb; }
.nav-links { display: flex; align-items: center; gap: 25px; }
.nav-links a { color: #475569; font-size: 14px; font-weight: 600; }
.nav-links a:hover { color: #2563eb; }
.btn-login { background: #2563eb; color: white !important; padding: 11px 22px; border-radius: 9px; }
.btn-login:hover { background: #1d4ed8; }
.hero { padding: 85px 8%; background: linear-gradient(135deg, #eff6ff, #dbeafe); text-align: center; }
.hero-label { display: inline-block; background: white; color: #2563eb; padding: 8px 16px; border-radius: 30px; font-size: 13px; font-weight: 700; margin-bottom: 22px; }
.hero h1 { font-size: 46px; line-height: 1.2; margin-bottom: 18px; color: #172554; }
.hero h1 span { color: #2563eb; }
.hero p { font-size: 17px; color: #64748b; line-height: 1.7; }
.search { margin: 32px auto 0; max-width: 620px; display: flex; background: white; padding: 8px; border-radius: 12px; box-shadow: 0 8px 25px rgba(37,99,235,.12); }
.search input { flex: 1; min-width: 0; border: none; outline: none; padding: 13px 16px; font-size: 14px; }
.search button { background: #2563eb; color: white; border: none; padding: 13px 25px; border-radius: 9px; font-weight: 700; cursor: pointer; }
.search button:hover { background: #1d4ed8; }
.section { padding: 65px 8%; }
.section-heading { display: flex; justify-content: space-between; align-items: center; gap: 15px; margin-bottom: 28px; }
.section-heading h2 { font-size: 27px; color: #1e293b; }
.section-heading p { color: #64748b; font-size: 14px; margin-top: 7px; }
.see-all { color: #2563eb; font-weight: 700; font-size: 14px; }
.categories { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
.category { background: white; padding: 25px 15px; text-align: center; border-radius: 14px; border: 1px solid #e2e8f0; transition: .2s; }
.category:hover { transform: translateY(-5px); border-color: #93c5fd; box-shadow: 0 8px 22px rgba(37,99,235,.09); }
.category-icon { width: 55px; height: 55px; margin: 0 auto 13px; display: flex; align-items: center; justify-content: center; background: #eff6ff; border-radius: 14px; font-size: 27px; }
.category h4 { color: #334155; font-size: 14px; }
.services { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
.service-card { background: white; border-radius: 15px; overflow: hidden; border: 1px solid #e2e8f0; transition: .2s; }
.service-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,.07); }
.service-image { height: 175px; background: #dbeafe; display: flex; justify-content: center; align-items: center; font-size: 55px; overflow: hidden; }
.service-image img { width: 100%; height: 100%; object-fit: cover; }
.service-content { padding: 20px; }
.service-category { display: inline-block; background: #eff6ff; color: #2563eb; padding: 6px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; margin-bottom: 12px; }
.service-content h3 { font-size: 18px; margin-bottom: 9px; color: #1e293b; }
.service-content p { font-size: 13px; color: #64748b; line-height: 1.6; margin-bottom: 9px; }
.service-price { color: #2563eb; font-size: 15px; font-weight: 800; margin: 15px 0; }
.service-button { display: block; text-align: center; background: #2563eb; color: white; padding: 11px; border-radius: 9px; font-size: 13px; font-weight: 700; }
.service-button:hover { background: #1d4ed8; }
.empty { background: white; border: 1px dashed #bfdbfe; border-radius: 14px; padding: 40px 20px; text-align: center; color: #64748b; grid-column: 1 / -1; }
.cta { margin: 0 8% 65px; padding: 45px 25px; background: #2563eb; color: white; text-align: center; border-radius: 18px; }
.cta h2 { font-size: 27px; margin-bottom: 12px; }
.cta p { margin-bottom: 22px; color: #dbeafe; }
.cta a { display: inline-block; background: white; color: #2563eb; padding: 12px 23px; border-radius: 9px; font-weight: 700; }
.footer { background: #172554; color: white; padding: 35px 8%; text-align: center; }
.footer p { color: #bfdbfe; font-size: 13px; margin-top: 10px; }
@media(max-width: 850px) {
    .categories { grid-template-columns: repeat(2, 1fr); }
    .services { grid-template-columns: repeat(2, 1fr); }
    .hero h1 { font-size: 36px; }
}
@media(max-width: 600px) {
    .navbar { padding: 15px 5%; }
    .nav-links { gap: 12px; }
    .nav-links a { font-size: 12px; }
    .logo { font-size: 22px; }
    .hero { padding: 65px 5%; }
    .hero h1 { font-size: 30px; }
    .hero p { font-size: 14px; }
    .search button { padding: 12px 15px; }
    .section { padding: 45px 5%; }
    .section-heading h2 { font-size: 22px; }
    .services { grid-template-columns: 1fr; }
    .cta { margin: 0 5% 45px; }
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
        <a href="register.php">Daftar Penyedia</a>
    </div>
</nav>

<section class="hero">
    <div class="hero-label">Temukan Jasa Lokal dengan Mudah</div>

    <h1>Butuh Tukang atau Reparasi?<br>
        <span>Temukan di JasaGo!</span>
    </h1>

    <p>
        Temukan penyedia jasa sesuai kebutuhan Anda.
        Praktis, mudah, dan langsung terhubung dengan penyedia.
    </p>

    <form action="daftar_jasa.php" method="GET" class="search">
        <input
            type="text"
            name="keyword"
            placeholder="Contoh: servis AC, tukang bangunan..."
        >
        <button type="submit">Cari Jasa</button>
    </form>
</section>

<section class="section">
    <div class="section-heading">
        <div>
            <h2>Kategori Jasa</h2>
            <p>Pilih kategori sesuai kebutuhan Anda.</p>
        </div>
    </div>

    <div class="categories">

        <?php if (!empty($queryKategori)): ?>

            <?php foreach ($queryKategori as $kategori): ?>

                <a href="daftar_jasa.php?kategori=<?= (int)$kategori['id_kategori'] ?>">
                    <div class="category">
                        <div class="category-icon">🔧</div>
                        <h4><?= e($kategori['nama_kategori']) ?></h4>
                    </div>
                </a>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="empty">Belum ada kategori jasa.</div>

        <?php endif; ?>

    </div>
</section>

<section class="section" style="padding-top: 0;">
    <div class="section-heading">
        <div>
            <h2>Jasa Terbaru</h2>
            <p>Temukan layanan yang tersedia di JasaGo.</p>
        </div>

        <a href="daftar_jasa.php" class="see-all">Lihat Semua →</a>
    </div>

    <div class="services">

        <?php if (!empty($queryJasa)): ?>

            <?php foreach ($queryJasa as $jasa): ?>

                <div class="service-card">

                    <div class="service-image">
                        <?php if (!empty($jasa['foto'])): ?>
                            <img
                                src="<?= e($jasa['foto']) ?>"
                                alt="<?= e($jasa['nama_jasa']) ?>"
                            >
                        <?php else: ?>
                            🔧
                        <?php endif; ?>
                    </div>

                    <div class="service-content">

                        <span class="service-category">
                            <?= e($jasa['nama_kategori']) ?>
                        </span>

                        <h3><?= e($jasa['nama_jasa']) ?></h3>

                        <p>👤 <?= e($jasa['nama_penyedia']) ?></p>

                        <p>📍 <?= e($jasa['wilayah']) ?></p>

                        <div class="service-price">
                            Rp<?= number_format((float)$jasa['tarif_min'], 0, ',', '.') ?>
                            -
                            Rp<?= number_format((float)$jasa['tarif_max'], 0, ',', '.') ?>
                        </div>

                        <a
                            href="detail_jasa.php?id=<?= (int)$jasa['id_jasa'] ?>"
                            class="service-button"
                        >
                            Lihat Detail
                        </a>

                    </div>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="empty">
                <h3>Belum Ada Jasa Tersedia</h3>
                <p>Jasa yang sudah disetujui admin akan tampil di sini.</p>
            </div>

        <?php endif; ?>

    </div>
</section>

<section class="cta">
    <h2>Anda Menyediakan Jasa?</h2>
    <p>Daftarkan layanan Anda dan jangkau lebih banyak pelanggan.</p>
    <a href="register.php">Daftar sebagai Penyedia</a>
</section>

<footer class="footer">
    <h2>JasaGo.</h2>
    <p>Solusi mudah menemukan jasa tukang dan reparasi lokal.</p>
    <p>&copy; 2026 JasaGo. All Rights Reserved.</p>
</footer>

</body>
</html>