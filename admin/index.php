<?php
include "../baglanti.php";

// Admin yetki kontrolü
if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "admin") {
    header("Location: ../giris.php");
    exit;
}

// Özet sayıları getir
$kullanici_sayisi = mysqli_fetch_row(mysqli_query($baglanti, "SELECT COUNT(*) FROM kullanicilar"))[0];
$ilan_sayisi      = mysqli_fetch_row(mysqli_query($baglanti, "SELECT COUNT(*) FROM ilanlar"))[0];
$kategori_sayisi  = mysqli_fetch_row(mysqli_query($baglanti, "SELECT COUNT(*) FROM kategoriler"))[0];

include "../header.php";
?>

<h1>Yönetim Paneli</h1>

<div class="ilan-listesi">
    <div class="ilan-karti panel-karti">
        <h3>Toplam Kullanıcı</h3>
        <div class="fiyat" style="font-size:28px;"><?php echo $kullanici_sayisi; ?></div>
        <a href="kullanicilar.php" class="btn">Kullanıcıları Yönet</a>
    </div>

    <div class="ilan-karti panel-karti">
        <h3>Toplam İlan</h3>
        <div class="fiyat" style="font-size:28px;"><?php echo $ilan_sayisi; ?></div>
        <a href="ilanlar.php" class="btn">İlanları Yönet</a>
    </div>

    <div class="ilan-karti panel-karti">
        <h3>Toplam Kategori</h3>
        <div class="fiyat" style="font-size:28px;"><?php echo $kategori_sayisi; ?></div>
        <a href="kategoriler.php" class="btn">Kategorileri Yönet</a>
    </div>
</div>

<?php include "../footer.php"; ?>