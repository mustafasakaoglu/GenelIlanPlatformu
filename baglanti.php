<?php
// Veritabanı bağlantısı
$sunucu = "localhost";
$kullanici = "root";
$sifre = "";
$veritabani = "ilan_sitesi";

$baglanti = mysqli_connect($sunucu, $kullanici, $sifre, $veritabani);

if (!$baglanti) {
    die("Veritabanı bağlantısı kurulamadı: " . mysqli_connect_error());
}

// Türkçe karakter ayarı
mysqli_set_charset($baglanti, "utf8mb4");

// Oturum başlatma
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>