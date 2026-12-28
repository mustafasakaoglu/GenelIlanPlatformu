<?php
$sunucu = "localhost";
$kullanici = "root";
$sifre = "";
$veritabani = "ilan_sitesi";

$baglanti = mysqli_connect($sunucu, $kullanici, $sifre, $veritabani);

if (!$baglanti) {
    die("Veritabanı bağlantısı kurulamadı: " . mysqli_connect_error());
}

mysqli_set_charset($baglanti, "utf8mb4");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>