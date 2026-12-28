<?php
include "baglanti.php";

if (!isset($_SESSION["kullanici_id"])) {
    header("Location: giris.php");
    exit;
}

$kullanici_id = (int)$_SESSION["kullanici_id"];
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$sonuc = mysqli_query($baglanti, "SELECT * FROM ilanlar WHERE id = $id AND kullanici_id = $kullanici_id");
if (mysqli_num_rows($sonuc) == 0) {
    header("Location: ilanlarim.php");
    exit;
}

$ilan = mysqli_fetch_assoc($sonuc);
$hata = "";
$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kategori_id = (int)$_POST["kategori_id"];
    $baslik      = mysqli_real_escape_string($baglanti, trim($_POST["baslik"]));
    $aciklama    = mysqli_real_escape_string($baglanti, trim($_POST["aciklama"]));
    $fiyat       = (float)$_POST["fiyat"];
    $konum       = mysqli_real_escape_string($baglanti, trim($_POST["konum"]));
    $resim_adi   = $ilan["resim"];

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

        if ($hata == "") {
            mysqli_query($baglanti, "UPDATE ilanlar
                                     SET kategori_id = $kategori_id, baslik = '$baslik', aciklama = '$aciklama',
                                         fiyat = $fiyat, konum = '$konum', resim = '$resim_adi'
                                     WHERE id = $id AND kullanici_id = $kullanici_id");
            $mesaj = "İlan güncellendi.";
            $sonuc = mysqli_query($baglanti, "SELECT * FROM ilanlar WHERE id = $id AND kullanici_id = $kullanici_id");
            $ilan = mysqli_fetch_assoc($sonuc);
        }
    }
}

$kategoriler = mysqli_query($baglanti, "SELECT * FROM kategoriler ORDER BY kategori_adi");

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
        <select name="kategori_id" required>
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

        <label>Açıklama</label>
        <textarea name="aciklama" required><?php echo htmlspecialchars($ilan["aciklama"]); ?></textarea>

        <label>Yeni Fotoğraf (değiştirmek istemiyorsanız boş bırakın)</label>
        <input type="file" name="resim" accept=".jpg,.jpeg,.png,.webp">

        <button type="submit" class="btn">Kaydet</button>
    </form>
</div>

<?php include "footer.php"; ?>