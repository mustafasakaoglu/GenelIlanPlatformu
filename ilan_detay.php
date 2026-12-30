<?php
include "baglanti.php";

// İlan, kategori ve satıcı bilgilerini getir
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$sonuc = mysqli_query($baglanti, "SELECT ilanlar.*, kategoriler.kategori_adi, kullanicilar.ad_soyad, kullanicilar.telefon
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

// Kapak ve ek fotoğrafları galeri dizisine ekle
$tum_resimler = array();
if (!empty($ilan["resim"])) {
    $tum_resimler[] = $ilan["resim"];
}
if (!empty($ilan["ek_resimler"])) {
    $ek_dizi = explode(",", $ilan["ek_resimler"]);
    foreach ($ek_dizi as $ek_r) {
        $ek_r = trim($ek_r);
        if ($ek_r != "") {
            $tum_resimler[] = $ek_r;
        }
    }
}

include "header.php";
?>

<div class="kutu">
    <a href="index.php" class="btn btn-gri" style="margin-top:0;">← İlanlara Dön</a>

    <div class="detay-grid">
        <div class="detay-sol">
            <?php if (count($tum_resimler) > 0): ?>
                <img id="buyukResim" src="uploads/<?php echo htmlspecialchars($tum_resimler[0]); ?>" class="detay-resim" alt="İlan Fotoğrafı">
                <?php if (count($tum_resimler) > 1): ?>
                    <div class="galeri-kucuk">
                        <?php foreach ($tum_resimler as $sira => $r): ?>
                            <img src="uploads/<?php echo htmlspecialchars($r); ?>" class="<?php if ($sira == 0) echo 'aktif'; ?>" alt="İlan Fotoğrafı" onclick="resimDegistir(this);">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="resim-yok" style="height:360px; background:#f1f5f9; border-radius:10px;">Fotoğraf Yok</div>
            <?php endif; ?>

            <div class="detay-aciklama">
                <h3>Açıklama</h3>
                <p><?php echo nl2br(htmlspecialchars($ilan["aciklama"])); ?></p>
            </div>

            <div class="detay-harita">
                <h3>Konum: <?php echo htmlspecialchars($ilan["konum"]); ?></h3>
                <iframe
                    class="harita-cerceve"
                    src="https://maps.google.com/maps?q=<?php echo urlencode($ilan["konum"]); ?>&t=&z=13&ie=UTF8&iwloc=&output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>

        <div class="detay-sag">
            <h1><?php echo htmlspecialchars($ilan["baslik"]); ?></h1>
            <div class="fiyat" style="font-size:28px;"><?php echo number_format($ilan["fiyat"], 0, ",", "."); ?> TL</div>

            <table class="detay-tablo">
                <tr><th width="140">Kategori</th><td><?php echo htmlspecialchars($ilan["kategori_adi"]); ?></td></tr>
                <tr><th>Durum</th><td><?php echo htmlspecialchars(isset($ilan["durum"]) ? $ilan["durum"] : "Belirtilmedi"); ?></td></tr>
                <tr><th>Konum</th><td><?php echo htmlspecialchars($ilan["konum"]); ?></td></tr>
                <tr><th>İlan Sahibi</th><td><?php echo htmlspecialchars($ilan["ad_soyad"]); ?></td></tr>
                <?php if (!empty($ilan["telefon"])): ?>
                    <tr><th>Telefon</th><td><?php echo htmlspecialchars($ilan["telefon"]); ?></td></tr>
                <?php endif; ?>
                <tr><th>Eklenme Tarihi</th><td><?php echo date("d.m.Y H:i", strtotime($ilan["eklenme_tarihi"])); ?></td></tr>
                <?php
                if (!empty($ilan["ozellikler"])) {
                    $satirlar = explode("\n", $ilan["ozellikler"]);
                    foreach ($satirlar as $satir) {
                        $satir = trim($satir);
                        if (strpos($satir, ":") !== false) {
                            $parca = explode(":", $satir, 2);
                            $oz_ad = trim($parca[0]);
                            $oz_deger = trim($parca[1]);
                            if ($oz_deger == "Var") {
                                $deger_html = '<strong style="color:#059669;">Var</strong>';
                            } elseif ($oz_deger == "Yok") {
                                $deger_html = '<span style="color:#dc2626;">Yok</span>';
                            } else {
                                $deger_html = htmlspecialchars($oz_deger);
                            }
                            echo "<tr><th>" . htmlspecialchars($oz_ad) . "</th><td>" . $deger_html . "</td></tr>";
                        }
                    }
                }
                ?>
            </table>

            <a href="karsilastir.php?ekle=<?php echo $ilan["id"]; ?>" class="btn btn-turuncu" style="width:100%;">İlanı Karşılaştırmaya Ekle</a>
        </div>
    </div>
</div>

<script>
// Küçük resme tıklayınca büyük resmi değiştir
function resimDegistir(kucukResim) {
    document.getElementById("buyukResim").src = kucukResim.src;
    var tum = document.querySelectorAll(".galeri-kucuk img");
    for (var i = 0; i < tum.length; i++) {
        tum[i].classList.remove("aktif");
    }
    kucukResim.classList.add("aktif");
}
</script>

<?php include "footer.php"; ?>
