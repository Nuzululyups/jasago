
<?php
session_start();
require_once "../config/config.php";

$db = new Database();

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "penyedia") {
    header("Location: ../login.php");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: jasa_saya.php");
    exit;
}

$id_user = (int) $_SESSION["id_user"];
$id_jasa = isset($_POST["id_jasa"]) ? (int) $_POST["id_jasa"] : 0;

if ($id_jasa <= 0) {
    header("Location: jasa_saya.php");
    exit;
}
$jasa = $db->get("jasa", [
    "id_jasa" => $id_jasa,
    "id_user" => $id_user
]);
if (!$jasa || $jasa["status_verifikasi"] != "disetujui") {
    header("Location: jasa_saya.php");
    exit;
}

$hapus = $db->del("jasa", [
    "id_jasa" => $id_jasa,
    "id_user" => $id_user
]);

if ($hapus) {
    if (!empty($jasa["foto"])) {
        $lokasi_foto = "../" . $jasa["foto"];

        if (is_file($lokasi_foto)) {
            unlink($lokasi_foto);
        }
    }
    header("Location: jasa_saya.php?berhasil_hapus=1");
    exit;
} else {
    header("Location: jasa_saya.php?gagal_hapus=1");
    exit;
}
