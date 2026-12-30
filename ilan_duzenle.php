<?php
include "baglanti.php";

// Giriş kontrolü
if (!isset($_SESSION["kullanici_id"])) {
    header("Location: giris.php");
    exit;
}

$kullanici_id = (int)$_SESSION["kullanici_id"];
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

// Sadece ilan sahibinin ilanını getir
$sonuc = mysqli_query($baglanti, "SELECT * FROM ilanlar WHERE id = $id AND kullanici_id = $kullanici_id");
if (mysqli_num_rows($sonuc) == 0) {
    header("Location: ilanlarim.php");
    exit;
}

$ilan = mysqli_fetch_assoc($sonuc);
$hata = "";
$mesaj = "";

// İlan güncelleme işlemi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kategori_id = (int)$_POST["kategori_id"];
    $baslik      = mysqli_real_escape_string($baglanti, trim($_POST["baslik"]));
    $aciklama    = mysqli_real_escape_string($baglanti, trim($_POST["aciklama"]));
    $fiyat       = (float)$_POST["fiyat"];
    $konum       = mysqli_real_escape_string($baglanti, trim($_POST["konum"]));
    $durum       = mysqli_real_escape_string($baglanti, trim($_POST["durum"]));
    $ozellik_satirlar = array();
    if (isset($_POST["oz"]) && is_array($_POST["oz"])) {
        foreach ($_POST["oz"] as $oz_ad => $oz_deger) {
            $oz_ad = str_replace(":", "", trim($oz_ad));
            $oz_deger = trim($oz_deger);
            if ($oz_ad != "" && $oz_deger != "") {
                $ozellik_satirlar[] = $oz_ad . ": " . $oz_deger;
            }
        }
    }
    $ozellikler = mysqli_real_escape_string($baglanti, implode("\n", $ozellik_satirlar));
    $resim_adi   = $ilan["resim"];
    $ek_resimler_str = isset($ilan["ek_resimler"]) ? $ilan["ek_resimler"] : "";

    if ($baslik == "" || $aciklama == "" || $konum == "" || $fiyat <= 0 || $kategori_id <= 0) {
        $hata = "Lütfen tüm alanları doğru şekilde doldurun.";
    } else {
        if (isset($_FILES["resim"]) && $_FILES["resim"]["name"] != "") {
            $uzanti = strtolower(pathinfo($_FILES["resim"]["name"], PATHINFO_EXTENSION));
            $izinli = array("jpg", "jpeg", "png", "webp");

            if (!in_array($uzanti, $izinli)) {
                $hata = "Sadece JPG, JPEG, PNG veya WEBP fotoğraf yükleyebilirsiniz.";
            } else {
                if ($ilan["resim"] != "" && file_exists("uploads/" . $ilan["resim"])) {
                    unlink("uploads/" . $ilan["resim"]);
                }
                $resim_adi = time() . "_" . rand(100, 999) . "." . $uzanti;
                move_uploaded_file($_FILES["resim"]["tmp_name"], "uploads/" . $resim_adi);
            }
        }

        // Yeni ek fotoğraflar seçildiyse (en fazla 9 adet, kapakla birlikte toplam 10) eskilerini sil ve yenilerini yükle
        if ($hata == "" && isset($_FILES["ek_resimler"]) && is_array($_FILES["ek_resimler"]["name"])) {
            $secilen_var = false;
            for ($i = 0; $i < count($_FILES["ek_resimler"]["name"]); $i++) {
                if ($_FILES["ek_resimler"]["name"][$i] != "") {
                    $secilen_var = true;
                    break;
                }
            }

            if ($secilen_var) {
                $izinli = array("jpg", "jpeg", "png", "webp");
                $yeni_ek_listesi = array();
                $yuklenen = 0;

                for ($i = 0; $i < count($_FILES["ek_resimler"]["name"]); $i++) {
                    $dosya_adi = $_FILES["ek_resimler"]["name"][$i];
                    if ($dosya_adi == "") {
                        continue;
                    }
                    if ($yuklenen >= 9) {
                        break;
                    }
                    $uzanti = strtolower(pathinfo($dosya_adi, PATHINFO_EXTENSION));
                    if (!in_array($uzanti, $izinli)) {
                        $hata = "Ek fotoğraflarda sadece JPG, JPEG, PNG veya WEBP kullanabilirsiniz.";
                        break;
                    }
                    $yeni_ek = time() . "_" . rand(100, 999) . "_" . $i . "." . $uzanti;
                    if (move_uploaded_file($_FILES["ek_resimler"]["tmp_name"][$i], "uploads/" . $yeni_ek)) {
                        $yeni_ek_listesi[] = $yeni_ek;
                        $yuklenen++;
                    }
                }

                if ($hata == "") {
                    if (!empty($ilan["ek_resimler"])) {
                        $eski_ekler = explode(",", $ilan["ek_resimler"]);
                        foreach ($eski_ekler as $eski_dosya) {
                            $eski_dosya = trim($eski_dosya);
                            if ($eski_dosya != "" && file_exists("uploads/" . $eski_dosya)) {
                                unlink("uploads/" . $eski_dosya);
                            }
                        }
                    }
                    $ek_resimler_str = mysqli_real_escape_string($baglanti, implode(",", $yeni_ek_listesi));
                }
            }
        }

        if ($hata == "") {
            mysqli_query($baglanti, "UPDATE ilanlar
                                     SET kategori_id = $kategori_id, baslik = '$baslik', aciklama = '$aciklama',
                                         fiyat = $fiyat, konum = '$konum', durum = '$durum', ozellikler = '$ozellikler',
                                         resim = '$resim_adi', ek_resimler = '$ek_resimler_str'
                                     WHERE id = $id AND kullanici_id = $kullanici_id");
            $mesaj = "İlan güncellendi.";
            $sonuc = mysqli_query($baglanti, "SELECT * FROM ilanlar WHERE id = $id AND kullanici_id = $kullanici_id");
            $ilan = mysqli_fetch_assoc($sonuc);
        }
    }
}

$kategoriler = mysqli_query($baglanti, "SELECT * FROM kategoriler ORDER BY kategori_adi");

// Mevcut özellikleri kutulara ayır
$mevcut_oz = array();
if (!empty($ilan["ozellikler"])) {
    $oz_satirlar = explode("\n", $ilan["ozellikler"]);
    foreach ($oz_satirlar as $oz_satir) {
        $oz_satir = trim($oz_satir);
        if (strpos($oz_satir, ":") !== false) {
            $parca = explode(":", $oz_satir, 2);
            $anahtar = trim($parca[0]);
            if ($anahtar != "") {
                $mevcut_oz[$anahtar] = trim($parca[1]);
            }
        }
    }
}

include "header.php";
?>

<div class="kutu form-kutusu">
    <h2>İlan Düzenle</h2>

    <?php if ($hata != ""): ?>
        <div class="hata"><?php echo $hata; ?></div>
    <?php endif; ?>

    <?php if ($mesaj != ""): ?>
        <div class="basari"><?php echo $mesaj; ?> <a href="ilanlarim.php">İlanlarıma Dön</a></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Kategori</label>
        <select name="kategori_id" id="kategori_sec" required>
            <?php while ($kat = mysqli_fetch_assoc($kategoriler)): ?>
                <option value="<?php echo $kat["id"]; ?>" <?php if ($kat["id"] == $ilan["kategori_id"]) echo "selected"; ?>>
                    <?php echo htmlspecialchars($kat["kategori_adi"]); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>İlan Başlığı</label>
        <input type="text" name="baslik" value="<?php echo htmlspecialchars($ilan["baslik"]); ?>" required>

        <label>Fiyat (TL)</label>
        <input type="number" name="fiyat" step="0.01" min="1" value="<?php echo $ilan["fiyat"]; ?>" required>

        <label>Konum (İl / İlçe)</label>
        <input type="text" name="konum" value="<?php echo htmlspecialchars($ilan["konum"]); ?>" required>

        <label>Durum</label>
        <select name="durum" required>
            <option value="Sıfır" <?php if (isset($ilan["durum"]) && $ilan["durum"] == "Sıfır") echo "selected"; ?>>Sıfır</option>
            <option value="İkinci El" <?php if (!isset($ilan["durum"]) || $ilan["durum"] == "İkinci El") echo "selected"; ?>>İkinci El</option>
        </select>

        <?php include "ozellik_alanlari.php"; ?>

        <label>Açıklama</label>
        <textarea name="aciklama" required><?php echo htmlspecialchars($ilan["aciklama"]); ?></textarea>

        <label>Yeni Fotoğraf (değiştirmek istemiyorsanız boş bırakın)</label>
        <input type="file" name="resim" accept=".jpg,.jpeg,.png,.webp">

        <label>Yeni Ek Fotoğraflar (en fazla 9 adet, değiştirmek istemiyorsanız boş bırakın)</label>
        <input type="file" name="ek_resimler[]" accept=".jpg,.jpeg,.png,.webp" multiple>

        <button type="submit" class="btn">Kaydet</button>
    </form>
</div>

<?php include "footer.php"; ?>