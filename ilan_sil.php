<?php
include "baglanti.php";

if (!isset($_SESSION["kullanici_id"])) {
    header("Location: giris.php");
    exit;
}

$kullanici_id = (int)$_SESSION["kullanici_id"];
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$sonuc = mysqli_query($baglanti, "SELECT resim FROM ilanlar WHERE id = $id AND kullanici_id = $kullanici_id");

if (mysqli_num_rows($sonuc) == 1) {
    $ilan = mysqli_fetch_assoc($sonuc);
    if ($ilan["resim"] != "" && file_exists("uploads/" . $ilan["resim"])) {
        unlink("uploads/" . $ilan["resim"]);
    }
    mysqli_query($baglanti, "DELETE FROM ilanlar WHERE id = $id AND kullanici_id = $kullanici_id");
}

header("Location: ilanlarim.php");
exit;
?>