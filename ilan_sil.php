<?php
include "baglanti.php";

// Giriş kontrolü
if (!isset($_SESSION["kullanici_id"])) {
    header("Location: giris.php");
    exit;
}

$kullanici_id = (int)$_SESSION["kullanici_id"];
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

// Sadece ilan sahibinin ilanını ve fotoğraflarını sil
$sonuc = mysqli_query($baglanti, "SELECT * FROM ilanlar WHERE id = $id AND kullanici_id = $kullanici_id");

if (mysqli_num_rows($sonuc) == 1) {
    $ilan = mysqli_fetch_assoc($sonuc);
    if ($ilan["resim"] != "" && file_exists("uploads/" . $ilan["resim"])) {
        unlink("uploads/" . $ilan["resim"]);
    }
    if (!empty($ilan["ek_resimler"])) {
        $ek_dizi = explode(",", $ilan["ek_resimler"]);
        foreach ($ek_dizi as $ek_r) {
            $ek_r = trim($ek_r);
            if ($ek_r != "" && file_exists("uploads/" . $ek_r)) {
                unlink("uploads/" . $ek_r);
            }
        }
    }
    mysqli_query($baglanti, "DELETE FROM ilanlar WHERE id = $id AND kullanici_id = $kullanici_id");
}

header("Location: ilanlarim.php");
exit;
?>