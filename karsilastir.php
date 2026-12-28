<?php
include "baglanti.php";

if (!isset($_SESSION["karsilastir"])) {
    $_SESSION["karsilastir"] = array();
}

$hata = "";
if (isset($_SESSION["karsilastir_hata"])) {
    $hata = $_SESSION["karsilastir_hata"];
    unset($_SESSION["karsilastir_hata"]);
}

// Karşılaştırmaya ilan ekle
if (isset($_GET["ekle"])) {
    $id = (int)$_GET["ekle"];
    if ($id > 0 && !in_array($id, $_SESSION["karsilastir"])) {
        if (count($_SESSION["karsilastir"]) >= 3) {
            $_SESSION["karsilastir_hata"] = "En fazla 3 ilanı aynı anda karşılaştırabilirsiniz.";
        } else {
            $_SESSION["karsilastir"][] = $id;
        }
    }
    header("Location: karsilastir.php");
    exit;
}

// Karşılaştırmadan tek ilan çıkar
if (isset($_GET["cikar"])) {
    $id = (int)$_GET["cikar"];
    $_SESSION["karsilastir"] = array_values(array_diff($_SESSION["karsilastir"], array($id)));
    header("Location: karsilastir.php");
    exit;
}

// Tüm listeyi temizle
if (isset($_GET["temizle"])) {
    $_SESSION["karsilastir"] = array();
    header("Location: karsilastir.php");
    exit;
}

$ilanlar = array();
$en_dusuk_fiyat = null;

if (count($_SESSION["karsilastir"]) > 0) {
    $id_listesi = implode(",", array_map("intval", $_SESSION["karsilastir"]));
    $sonuc = mysqli_query($baglanti, "SELECT ilanlar.*, kategoriler.kategori_adi, kullanicilar.ad_soyad
                                       FROM ilanlar
                                       JOIN kategoriler ON ilanlar.kategori_id = kategoriler.id
                                       JOIN kullanicilar ON ilanlar.kullanici_id = kullanicilar.id
                                       WHERE ilanlar.id IN ($id_listesi)");

    while ($satir = mysqli_fetch_assoc($sonuc)) {
        $ilanlar[] = $satir;
        if ($en_dusuk_fiyat === null || $satir["fiyat"] < $en_dusuk_fiyat) {
            $en_dusuk_fiyat = $satir["fiyat"];
        }
    }
}

include "header.php";
?>

<div class="kutu">
    <h2>İlan Karşılaştırma</h2>

    <?php if ($hata != ""): ?>
        <div class="hata"><?php echo $hata; ?></div>
    <?php endif; ?>

    <?php if (count($ilanlar) == 0): ?>
        <p>Karşılaştırma listeniz boş. Ana sayfadan en fazla 3 ilan seçebilirsiniz.</p>
        <a href="index.php" class="btn">İlanlara Git</a>
    <?php else: ?>
        <a href="index.php" class="btn">+ İlan Ekle</a>
        <a href="karsilastir.php?temizle=1" class="btn btn-kirmizi">Listeyi Temizle</a>

        <table>
            <tr>
                <th width="160">Özellik</th>
                <?php foreach ($ilanlar as $ilan): ?>
                    <th>
                        <?php echo htmlspecialchars($ilan["baslik"]); ?><br>
                        <a href="karsilastir.php?cikar=<?php echo $ilan["id"]; ?>" style="color:#b91c1c; font-size:12px;">Listeden Çıkar</a>
                    </th>
                <?php endforeach; ?>
            </tr>
            <tr>
                <th>Fotoğraf</th>
                <?php foreach ($ilanlar as $ilan): ?>
                    <td>
                        <?php if ($ilan["resim"] != ""): ?>
                            <img src="uploads/<?php echo htmlspecialchars($ilan["resim"]); ?>" style="width:160px; height:110px; object-fit:cover; border-radius:4px;">
                        <?php else: ?>
                            Fotoğraf Yok
                        <?php endif; ?>
                    </td>
                <?php endforeach; ?>
            </tr>
            <tr>
                <th>Fiyat</th>
                <?php foreach ($ilanlar as $ilan): ?>
                    <td>
                        <strong style="color: <?php echo (count($ilanlar) >= 2 && $ilan["fiyat"] == $en_dusuk_fiyat) ? '#15803d' : '#222'; ?>;">
                            <?php echo number_format($ilan["fiyat"], 0, ",", "."); ?> TL
                            <?php if (count($ilanlar) >= 2 && $ilan["fiyat"] == $en_dusuk_fiyat): ?>
                                (En Uygun)
                            <?php endif; ?>
                        </strong>
                    </td>
                <?php endforeach; ?>
            </tr>
            <tr>
                <th>Kategori</th>
                <?php foreach ($ilanlar as $ilan): ?>
                    <td><?php echo htmlspecialchars($ilan["kategori_adi"]); ?></td>
                <?php endforeach; ?>
            </tr>
            <tr>
                <th>Konum</th>
                <?php foreach ($ilanlar as $ilan): ?>
                    <td><?php echo htmlspecialchars($ilan["konum"]); ?></td>
                <?php endforeach; ?>
            </tr>
            <tr>
                <th>İlan Sahibi</th>
                <?php foreach ($ilanlar as $ilan): ?>
                    <td><?php echo htmlspecialchars($ilan["ad_soyad"]); ?></td>
                <?php endforeach; ?>
            </tr>
            <tr>
                <th>Eklenme Tarihi</th>
                <?php foreach ($ilanlar as $ilan): ?>
                    <td><?php echo date("d.m.Y", strtotime($ilan["eklenme_tarihi"])); ?></td>
                <?php endforeach; ?>
            </tr>
            <tr>
                <th>Açıklama</th>
                <?php foreach ($ilanlar as $ilan): ?>
                    <td><?php echo nl2br(htmlspecialchars($ilan["aciklama"])); ?></td>
                <?php endforeach; ?>
            </tr>
            <tr>
                <th>Detay</th>
                <?php foreach ($ilanlar as $ilan): ?>
                    <td><a href="ilan_detay.php?id=<?php echo $ilan["id"]; ?>" class="btn" style="margin-top:0;">İlanı İncele</a></td>
                <?php endforeach; ?>
            </tr>
        </table>
    <?php endif; ?>
</div>

<?php include "footer.php"; ?>