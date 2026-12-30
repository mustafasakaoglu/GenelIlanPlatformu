<?php
include "baglanti.php";

// Giriş kontrolü
if (!isset($_SESSION["kullanici_id"])) {
    header("Location: giris.php");
    exit;
}

$hata = "";
$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kullanici_id = (int)$_SESSION["kullanici_id"];
    $kategori_id  = (int)$_POST["kategori_id"];
    $baslik       = mysqli_real_escape_string($baglanti, trim($_POST["baslik"]));
    $aciklama     = mysqli_real_escape_string($baglanti, trim($_POST["aciklama"]));
    $fiyat        = (float)$_POST["fiyat"];
    $konum        = mysqli_real_escape_string($baglanti, trim($_POST["konum"]));
    $durum        = mysqli_real_escape_string($baglanti, trim($_POST["durum"]));
    // Seçilen kategori özelliklerini birleştir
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
    $resim_adi    = "";
    $ek_resimler_listesi = array();

    if ($baslik == "" || $aciklama == "" || $konum == "" || $fiyat <= 0 || $kategori_id <= 0) {
        $hata = "Lütfen tüm alanları doğru şekilde doldurun.";
    } else {
        // Kapak fotoğrafı yükleme
        if (isset($_FILES["resim"]) && $_FILES["resim"]["name"] != "") {
            $uzanti = strtolower(pathinfo($_FILES["resim"]["name"], PATHINFO_EXTENSION));
            $izinli = array("jpg", "jpeg", "png", "webp");

            if (!in_array($uzanti, $izinli)) {
                $hata = "Sadece JPG, JPEG, PNG veya WEBP fotoğraf yükleyebilirsiniz.";
            } else {
                $resim_adi = time() . "_" . rand(100, 999) . "." . $uzanti;
                move_uploaded_file($_FILES["resim"]["tmp_name"], "uploads/" . $resim_adi);
            }
        }

        // Ek fotoğraflar (en fazla 9 adet, kapakla birlikte toplam 10)
        if ($hata == "" && isset($_FILES["ek_resimler"]) && is_array($_FILES["ek_resimler"]["name"])) {
            $izinli = array("jpg", "jpeg", "png", "webp");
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
                    $ek_resimler_listesi[] = $yeni_ek;
                    $yuklenen++;
                }
            }
        }

        // İlanı veritabanına ekle
        if ($hata == "") {
            $ek_resimler_str = mysqli_real_escape_string($baglanti, implode(",", $ek_resimler_listesi));
            $ekle = mysqli_query($baglanti, "INSERT INTO ilanlar (kullanici_id, kategori_id, baslik, aciklama, fiyat, konum, durum, ozellikler, resim, ek_resimler)
                                            VALUES ($kullanici_id, $kategori_id, '$baslik', '$aciklama', $fiyat, '$konum', '$durum', '$ozellikler', '$resim_adi', '$ek_resimler_str')");
            if ($ekle) {
                $mesaj = "İlanınız başarıyla eklendi!";
            } else {
                $hata = "İlan eklenirken bir hata oluştu.";
            }
        }
    }
}

$kategoriler = mysqli_query($baglanti, "SELECT * FROM kategoriler ORDER BY kategori_adi");

include "header.php";
?>

<div class="kutu form-kutusu">
    <h2>Yeni İlan Ekle</h2>

    <?php if ($hata != ""): ?>
        <div class="hata"><?php echo $hata; ?></div>
    <?php endif; ?>

    <?php if ($mesaj != ""): ?>
        <div class="basari"><?php echo $mesaj; ?> <a href="index.php">Ana Sayfaya Dön</a></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Kategori</label>
        <select name="kategori_id" id="kategori_sec" required>
            <option value="">Kategori Seçin</option>
            <?php while ($kat = mysqli_fetch_assoc($kategoriler)): ?>
                <option value="<?php echo $kat["id"]; ?>"><?php echo htmlspecialchars($kat["kategori_adi"]); ?></option>
            <?php endwhile; ?>
        </select>

        <label>İlan Başlığı</label>
        <input type="text" name="baslik" required>

        <label>Fiyat (TL)</label>
        <input type="number" name="fiyat" step="0.01" min="1" required>

        <label>Konum (İl / İlçe)</label>
        <input type="text" name="konum" placeholder="Örn: Amasya / Merkez" required>

        <label>Durum</label>
        <select name="durum" required>
            <option value="Sıfır">Sıfır</option>
            <option value="İkinci El" selected>İkinci El</option>
        </select>

        <?php
        $mevcut_oz = array();
        include "ozellik_alanlari.php";
        ?>

        <label>Açıklama</label>
        <textarea name="aciklama" required></textarea>

        <label>Kapak Fotoğrafı (isteğe bağlı)</label>
        <input type="file" name="resim" accept=".jpg,.jpeg,.png,.webp">

        <label>Ek Fotoğraflar (en fazla 9 adet, isteğe bağlı)</label>
        <input type="file" name="ek_resimler[]" accept=".jpg,.jpeg,.png,.webp" multiple>

        <button type="submit" class="btn btn-yesil">İlanı Yayınla</button>
    </form>
</div>

<?php include "footer.php"; ?>