<?php
include "baglanti.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$sonuc = mysqli_query($baglanti, "SELECT ilanlar.*, kategoriler.kategori_adi, kullanicilar.ad_soyad
                                   FROM ilanlar
                                   JOIN kategoriler ON ilanlar.kategori_id = kategoriler.id
                                   JOIN kullanicilar ON ilanlar.kullanici_id = kullanicilar.id
                                   WHERE ilanlar.id = $id");

if (mysqli_num_rows($sonuc) == 0) {
    include "header.php";
    echo '<div class="kutu"><div class="hata">İlan bulunamadı.</div></div>';
    include "footer.php";
    exit;
}

$ilan = mysqli_fetch_assoc($sonuc);
include "header.php";
?>

<div class="kutu">
    <a href="index.php" class="btn btn-gri" style="margin-top:0; margin-bottom:15px;">← İlanlara Dön</a>
    <a href="karsilastir.php?ekle=<?php echo $ilan["id"]; ?>" class="btn" style="margin-top:0; margin-bottom:15px;">Karşılaştır</a>

    <?php if ($ilan["resim"] != ""): ?>
        <img src="uploads/<?php echo htmlspecialchars($ilan["resim"]); ?>" style="width:100%; max-height:420px; object-fit:contain; background:#e5e7eb; border-radius:6px; margin-bottom:15px;">
    <?php endif; ?>

    <h1><?php echo htmlspecialchars($ilan["baslik"]); ?></h1>
    <div class="fiyat" style="font-size:24px;"><?php echo number_format($ilan["fiyat"], 0, ",", "."); ?> TL</div>

    <table>
        <tr><th width="180">Kategori</th><td><?php echo htmlspecialchars($ilan["kategori_adi"]); ?></td></tr>
        <tr><th>Konum</th><td><?php echo htmlspecialchars($ilan["konum"]); ?></td></tr>
        <tr><th>İlan Sahibi</th><td><?php echo htmlspecialchars($ilan["ad_soyad"]); ?></td></tr>
        <tr><th>Eklenme Tarihi</th><td><?php echo date("d.m.Y H:i", strtotime($ilan["eklenme_tarihi"])); ?></td></tr>
    </table>

    <h3 style="margin-top:20px;">Açıklama</h3>
    <p><?php echo nl2br(htmlspecialchars($ilan["aciklama"])); ?></p>
</div>

<?php include "footer.php"; ?>