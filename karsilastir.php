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

// Karşılaştırmaya ilan ekle (sadece aynı kategorideki ilanlar)
if (isset($_GET["ekle"])) {
    $id = (int)$_GET["ekle"];

    if ($id > 0 && !in_array($id, $_SESSION["karsilastir"])) {
        $yeni_sorgu = mysqli_query($baglanti, "SELECT ilanlar.id, ilanlar.kategori_id, kategoriler.kategori_adi
                                               FROM ilanlar
                                               JOIN kategoriler ON ilanlar.kategori_id = kategoriler.id
                                               WHERE ilanlar.id = $id");

        if (mysqli_num_rows($yeni_sorgu) == 1) {
            $yeni_ilan = mysqli_fetch_assoc($yeni_sorgu);

            if (count($_SESSION["karsilastir"]) >= 3) {
                $_SESSION["karsilastir_hata"] = "En fazla 3 ilanı aynı anda karşılaştırabilirsiniz.";
            } elseif (count($_SESSION["karsilastir"]) > 0) {
                $ilk_id = (int)$_SESSION["karsilastir"][0];
                $ilk_sorgu = mysqli_query($baglanti, "SELECT ilanlar.kategori_id, kategoriler.kategori_adi
                                                      FROM ilanlar
                                                      JOIN kategoriler ON ilanlar.kategori_id = kategoriler.id
                                                      WHERE ilanlar.id = $ilk_id");

                if (mysqli_num_rows($ilk_sorgu) == 1) {
                    $ilk_ilan = mysqli_fetch_assoc($ilk_sorgu);

                    if ($yeni_ilan["kategori_id"] != $ilk_ilan["kategori_id"]) {
                        $_SESSION["karsilastir_hata"] = "Sadece aynı türdeki ilanlar karşılaştırılabilir! Listenizdeki kategori: "
                            . htmlspecialchars($ilk_ilan["kategori_adi"])
                            . ". Eklemek istediğiniz ilan: "
                            . htmlspecialchars($yeni_ilan["kategori_adi"])
                            . ". Farklı bir kategori için önce listeyi temizleyin.";
                    } else {
                        $_SESSION["karsilastir"][] = $id;
                    }
                } else {
                    $_SESSION["karsilastir"] = array($id);
                }
            } else {
                $_SESSION["karsilastir"][] = $id;
            }
        }
    } elseif ($id > 0 && in_array($id, $_SESSION["karsilastir"])) {
        $_SESSION["karsilastir_hata"] = "Bu ilan zaten karşılaştırma listenizde.";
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

// Seçili ilanları veritabanından çek
$ilanlar = array();
$en_dusuk_fiyat = null;
$en_uygun_baslik = "";
$en_yeni_tarih = null;
$en_yeni_baslik = "";
$aktif_kategori_id = 0;
$aktif_kategori_adi = "";

// İlanların özelliklerini (Anahtar: Değer) sakla
$tum_ozellik_adlari = array();
$ilan_ozellikleri = array();

if (count($_SESSION["karsilastir"]) > 0) {
    $id_listesi = implode(",", array_map("intval", $_SESSION["karsilastir"]));
    $sonuc = mysqli_query($baglanti, "SELECT ilanlar.*, kategoriler.kategori_adi, kullanicilar.ad_soyad
                                       FROM ilanlar
                                       JOIN kategoriler ON ilanlar.kategori_id = kategoriler.id
                                       JOIN kullanicilar ON ilanlar.kullanici_id = kullanicilar.id
                                       WHERE ilanlar.id IN ($id_listesi)");

    $gecerli_idler = array();

    while ($satir = mysqli_fetch_assoc($sonuc)) {
        $ilanlar[] = $satir;
        $gecerli_idler[] = (int)$satir["id"];

        $aktif_kategori_id = (int)$satir["kategori_id"];
        $aktif_kategori_adi = $satir["kategori_adi"];

        if ($en_dusuk_fiyat === null || $satir["fiyat"] < $en_dusuk_fiyat) {
            $en_dusuk_fiyat = $satir["fiyat"];
            $en_uygun_baslik = $satir["baslik"];
        }

        $zaman = strtotime($satir["eklenme_tarihi"]);
        if ($en_yeni_tarih === null || $zaman > $en_yeni_tarih) {
            $en_yeni_tarih = $zaman;
            $en_yeni_baslik = $satir["baslik"];
        }

        // Her satırdaki "Özellik: Değer" bilgisini ayır
        $oz_map = array();
        if (!empty($satir["ozellikler"])) {
            $oz_satirlar = explode("\n", $satir["ozellikler"]);
            foreach ($oz_satirlar as $oz_satir) {
                $oz_satir = trim($oz_satir);
                if (strpos($oz_satir, ":") !== false) {
                    $parca = explode(":", $oz_satir, 2);
                    $anahtar = trim($parca[0]);
                    $deger = trim($parca[1]);
                    if ($anahtar != "") {
                        $oz_map[$anahtar] = $deger;
                        if (!in_array($anahtar, $tum_ozellik_adlari)) {
                            $tum_ozellik_adlari[] = $anahtar;
                        }
                    }
                }
            }
        }
        $ilan_ozellikleri[$satir["id"]] = $oz_map;
    }

    $_SESSION["karsilastir"] = $gecerli_idler;
}

// İki veya daha fazla ilan arasında değerler farklı mı kontrol et
function degerler_farkli_mi($degerler) {
    $temiz = array_unique($degerler);
    return count($temiz) > 1;
}

// Küçük harfe çevirme yardımcısı
function kucuk_harf($metin) {
    $metin = trim($metin);
    return function_exists("mb_strtolower") ? mb_strtolower($metin, "UTF-8") : strtolower($metin);
}

$fiyat_degerleri = array();
$durum_degerleri = array();
$konum_degerleri = array();
$konum_kucuk_degerleri = array();
$tarih_degerleri = array();

foreach ($ilanlar as $i) {
    $fiyat_degerleri[] = $i["fiyat"];
    $durum_degerleri[] = isset($i["durum"]) ? $i["durum"] : "Belirtilmedi";
    $konum_degerleri[] = $i["konum"];
    $konum_kucuk_degerleri[] = kucuk_harf($i["konum"]);
    $tarih_degerleri[] = date("d.m.Y", strtotime($i["eklenme_tarihi"]));
}

$sutun_sayisi = count($ilanlar);

include "header.php";
?>

<div class="kutu">
    <h2>İlan Karşılaştırma</h2>

    <?php if ($hata != ""): ?>
        <div class="hata"><?php echo $hata; ?></div>
    <?php endif; ?>

    <?php if ($sutun_sayisi == 0): ?>
        <p>Karşılaştırma listeniz boş. Ana sayfadan <strong>aynı kategorideki</strong> en fazla 3 ilanı seçip ücret, konum ve özelliklerini yan yana karşılaştırabilirsiniz.</p>
        <a href="index.php" class="btn">İlanlara Git</a>
    <?php else: ?>
        <div class="basari">
            <strong>Karşılaştırılan Kategori:</strong> <?php echo htmlspecialchars($aktif_kategori_adi); ?>
            <?php if ($sutun_sayisi >= 2): ?>
                &nbsp;|&nbsp; <strong>En Uygun Fiyat:</strong> <?php echo htmlspecialchars($en_uygun_baslik); ?>
                &nbsp;|&nbsp; <strong>En Güncel:</strong> <?php echo htmlspecialchars($en_yeni_baslik); ?>
            <?php endif; ?>
        </div>

        <a href="index.php?kategori=<?php echo $aktif_kategori_id; ?>" class="btn">+ Aynı Kategoriden İlan Ekle</a>
        <a href="karsilastir.php?temizle=1" class="btn btn-kirmizi">Listeyi Temizle</a>

        <?php if ($sutun_sayisi >= 2): ?>
            <p class="bilgi" style="margin-top:12px;">Farklı olan satırlar açık turuncu renkle vurgulanmıştır.</p>
        <?php endif; ?>

        <!-- Seçilen İlanlar -->
        <div class="karsilastir-bolum">
            <div class="karsilastir-bolum-baslik">Seçilen İlanlar</div>
            <table>
                <tr>
                    <th width="190">İlan</th>
                    <?php foreach ($ilanlar as $ilan): ?>
                        <th>
                            <?php echo htmlspecialchars($ilan["baslik"]); ?><br>
                            <a href="karsilastir.php?cikar=<?php echo $ilan["id"]; ?>" style="color:#dc2626; font-size:12px;">Listeden Çıkar</a>
                        </th>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <th>Fotoğraf</th>
                    <?php foreach ($ilanlar as $ilan): ?>
                        <td>
                            <?php if ($ilan["resim"] != ""): ?>
                                <img src="uploads/<?php echo htmlspecialchars($ilan["resim"]); ?>" style="width:170px; height:115px; object-fit:cover; border-radius:6px;">
                            <?php else: ?>
                                Fotoğraf Yok
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <th>Detay</th>
                    <?php foreach ($ilanlar as $ilan): ?>
                        <td><a href="ilan_detay.php?id=<?php echo $ilan["id"]; ?>" class="btn" style="margin-top:0;">İlanı İncele</a></td>
                    <?php endforeach; ?>
                </tr>
            </table>
        </div>

        <!-- 1. Ücret Karşılaştırması -->
        <div class="karsilastir-bolum">
            <div class="karsilastir-bolum-baslik">Ücret Karşılaştırması</div>
            <table>
                <tr class="<?php if ($sutun_sayisi >= 2 && degerler_farkli_mi($fiyat_degerleri)) echo 'farkli-satir'; ?>">
                    <th width="190">Fiyat</th>
                    <?php foreach ($ilanlar as $ilan): ?>
                        <td>
                            <strong style="color: <?php echo ($sutun_sayisi >= 2 && $ilan["fiyat"] == $en_dusuk_fiyat) ? '#059669' : '#0f172a'; ?>;">
                                <?php echo number_format($ilan["fiyat"], 0, ",", "."); ?> TL
                                <?php if ($sutun_sayisi >= 2 && $ilan["fiyat"] == $en_dusuk_fiyat): ?>
                                    (En Uygun)
                                <?php endif; ?>
                            </strong>
                        </td>
                    <?php endforeach; ?>
                </tr>

                <?php if ($sutun_sayisi >= 2): ?>
                    <tr class="<?php if (degerler_farkli_mi($fiyat_degerleri)) echo 'farkli-satir'; ?>">
                        <th>Fiyat Farkı</th>
                        <?php foreach ($ilanlar as $ilan): ?>
                            <?php $fark = $ilan["fiyat"] - $en_dusuk_fiyat; ?>
                            <td>
                                <?php if ($fark == 0): ?>
                                    <strong style="color:#059669;">En Uygun Fiyat</strong>
                                <?php else: ?>
                                    <span style="color:#dc2626;">+<?php echo number_format($fark, 0, ",", "."); ?> TL daha pahalı</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endif; ?>
            </table>
        </div>

        <!-- 2. Konum Karşılaştırması -->
        <div class="karsilastir-bolum">
            <div class="karsilastir-bolum-baslik">Konum Karşılaştırması</div>
            <table>
                <tr class="<?php if ($sutun_sayisi >= 2 && degerler_farkli_mi($konum_kucuk_degerleri)) echo 'farkli-satir'; ?>">
                    <th width="190">Konum</th>
                    <?php foreach ($ilanlar as $ilan): ?>
                        <td><?php echo htmlspecialchars($ilan["konum"]); ?></td>
                    <?php endforeach; ?>
                </tr>

                <?php if ($sutun_sayisi >= 2): ?>
                    <?php $ayni_konum = !degerler_farkli_mi($konum_kucuk_degerleri); ?>
                    <tr>
                        <th>Konum Durumu</th>
                        <td colspan="<?php echo $sutun_sayisi; ?>">
                            <?php if ($ayni_konum): ?>
                                <strong style="color:#059669;">Aynı konumda</strong>
                            <?php else: ?>
                                <strong style="color:#d97706;">Farklı konumlarda</strong>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>

                <tr class="<?php if ($sutun_sayisi >= 2 && degerler_farkli_mi($tarih_degerleri)) echo 'farkli-satir'; ?>">
                    <th>Eklenme Tarihi</th>
                    <?php foreach ($ilanlar as $ilan): ?>
                        <td>
                            <?php echo date("d.m.Y", strtotime($ilan["eklenme_tarihi"])); ?>
                            <?php if ($sutun_sayisi >= 2 && strtotime($ilan["eklenme_tarihi"]) == $en_yeni_tarih): ?>
                                <strong style="color:#1d4ed8;"> (En Güncel)</strong>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>

                <tr>
                    <th>İlan Sahibi</th>
                    <?php foreach ($ilanlar as $ilan): ?>
                        <td><?php echo htmlspecialchars($ilan["ad_soyad"]); ?></td>
                    <?php endforeach; ?>
                </tr>
            </table>
        </div>

        <!-- 3. Özellikler Karşılaştırması -->
        <div class="karsilastir-bolum">
            <div class="karsilastir-bolum-baslik">Özellikler Karşılaştırması</div>
            <table>
                <tr>
                    <th width="190">Kategori</th>
                    <?php foreach ($ilanlar as $ilan): ?>
                        <td><?php echo htmlspecialchars($ilan["kategori_adi"]); ?></td>
                    <?php endforeach; ?>
                </tr>

                <tr class="<?php if ($sutun_sayisi >= 2 && degerler_farkli_mi($durum_degerleri)) echo 'farkli-satir'; ?>">
                    <th>Durum</th>
                    <?php foreach ($ilanlar as $ilan): ?>
                        <?php $d = isset($ilan["durum"]) ? $ilan["durum"] : "Belirtilmedi"; ?>
                        <td>
                            <strong style="color: <?php echo ($d == 'Sıfır') ? '#059669' : '#334155'; ?>;">
                                <?php echo htmlspecialchars($d); ?>
                            </strong>
                        </td>
                    <?php endforeach; ?>
                </tr>

                <?php if (count($tum_ozellik_adlari) > 0): ?>
                    <?php foreach ($tum_ozellik_adlari as $oz_adi): ?>
                        <?php
                        $satir_degerleri = array();
                        foreach ($ilanlar as $ilan) {
                            $satir_degerleri[] = isset($ilan_ozellikleri[$ilan["id"]][$oz_adi])
                                ? $ilan_ozellikleri[$ilan["id"]][$oz_adi]
                                : "-";
                        }
                        $farkli = ($sutun_sayisi >= 2 && degerler_farkli_mi($satir_degerleri));
                        ?>
                        <tr class="<?php if ($farkli) echo 'farkli-satir'; ?>">
                            <th><?php echo htmlspecialchars($oz_adi); ?></th>
                            <?php foreach ($satir_degerleri as $deger): ?>
                                <td>
                                    <?php if ($deger == "Var"): ?>
                                        <strong style="color:#059669;">Var</strong>
                                    <?php elseif ($deger == "Yok"): ?>
                                        <span style="color:#dc2626;">Yok</span>
                                    <?php else: ?>
                                        <?php echo htmlspecialchars($deger); ?>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <th>Ek Özellikler</th>
                        <td colspan="<?php echo $sutun_sayisi; ?>">Bu ilanlara henüz ayrı özellik eklenmemiş.</td>
                    </tr>
                <?php endif; ?>

                <tr>
                    <th>Açıklama</th>
                    <?php foreach ($ilanlar as $ilan): ?>
                        <td><?php echo nl2br(htmlspecialchars($ilan["aciklama"])); ?></td>
                    <?php endforeach; ?>
                </tr>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include "footer.php"; ?>
