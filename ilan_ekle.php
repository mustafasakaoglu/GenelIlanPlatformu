<?php
include "baglanti.php";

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
    $resim_adi    = "";

    if ($baslik == "" || $aciklama == "" || $konum == "" || $fiyat <= 0 || $kategori_id <= 0) {
        $hata = "Lütfen tüm alanları doğru şekilde doldurun.";
    } else {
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

        if ($hata == "") {
            $ekle = mysqli_query($baglanti, "INSERT INTO ilanlar (kullanici_id, kategori_id, baslik, aciklama, fiyat, konum, resim)
                                            VALUES ($kullanici_id, $kategori_id, '$baslik', '$aciklama', $fiyat, '$konum', '$resim_adi')");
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
        <select name="kategori_id" required>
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

        <label>Açıklama</label>
        <textarea name="aciklama" required></textarea>

        <label>Fotoğraf (isteğe bağlı)</label>
        <input type="file" name="resim" accept=".jpg,.jpeg,.png,.webp">

        <button type="submit" class="btn btn-yesil">İlanı Yayınla</button>
    </form>
</div>

<?php include "footer.php"; ?>