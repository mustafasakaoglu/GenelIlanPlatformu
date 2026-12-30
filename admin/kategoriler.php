<?php
include "../baglanti.php";

// Admin yetki kontrolü
if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "admin") {
    header("Location: ../giris.php");
    exit;
}

$hata = "";
$mesaj = "";

// Yeni kategori ekle
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["ekle"])) {
    $ad = mysqli_real_escape_string($baglanti, trim($_POST["kategori_adi"]));
    if ($ad != "") {
        $var_mi = mysqli_query($baglanti, "SELECT id FROM kategoriler WHERE LOWER(kategori_adi) = LOWER('$ad')");
        if (mysqli_num_rows($var_mi) > 0) {
            $hata = "Bu kategori zaten mevcut.";
        } else {
            mysqli_query($baglanti, "INSERT INTO kategoriler (kategori_adi) VALUES ('$ad')");
            $mesaj = "Kategori eklendi.";
        }
    } else {
        $hata = "Kategori adı boş olamaz.";
    }
}

// Kategori güncelle
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["guncelle"])) {
    $id = (int)$_POST["id"];
    $ad = mysqli_real_escape_string($baglanti, trim($_POST["kategori_adi"]));
    if ($id > 0 && $ad != "") {
        $var_mi = mysqli_query($baglanti, "SELECT id FROM kategoriler WHERE LOWER(kategori_adi) = LOWER('$ad') AND id != $id");
        if (mysqli_num_rows($var_mi) > 0) {
            $hata = "Bu kategori zaten mevcut.";
        } else {
            mysqli_query($baglanti, "UPDATE kategoriler SET kategori_adi = '$ad' WHERE id = $id");
            $mesaj = "Kategori güncellendi.";
        }
    }
}

// Kategori sil
if (isset($_GET["sil"])) {
    $id = (int)$_GET["sil"];
    $kontrol = mysqli_query($baglanti, "SELECT id FROM ilanlar WHERE kategori_id = $id");
    if (mysqli_num_rows($kontrol) > 0) {
        $hata = "Bu kategoride ilan bulunduğu için silinemez. Önce bu kategorideki ilanları silin.";
    } else {
        mysqli_query($baglanti, "DELETE FROM kategoriler WHERE id = $id");
        $mesaj = "Kategori silindi.";
    }
}

// Düzenlenecek kategori
$duzenle_kat = null;
if (isset($_GET["duzenle"])) {
    $id = (int)$_GET["duzenle"];
    $s = mysqli_query($baglanti, "SELECT * FROM kategoriler WHERE id = $id");
    if (mysqli_num_rows($s) == 1) {
        $duzenle_kat = mysqli_fetch_assoc($s);
    }
}

$sonuc = mysqli_query($baglanti, "SELECT * FROM kategoriler ORDER BY id ASC");

include "../header.php";
?>

<div class="kutu">
    <a href="index.php" class="btn btn-gri" style="margin-top:0; margin-bottom:15px;">← Panele Dön</a>
    <h2>Kategori Yönetimi</h2>

    <?php if ($hata != ""): ?>
        <div class="hata"><?php echo $hata; ?></div>
    <?php endif; ?>

    <?php if ($mesaj != ""): ?>
        <div class="basari"><?php echo $mesaj; ?></div>
    <?php endif; ?>

    <?php if ($duzenle_kat): ?>
        <form method="POST" style="margin-bottom:20px; max-width:400px;">
            <input type="hidden" name="id" value="<?php echo $duzenle_kat["id"]; ?>">
            <label>Kategori Adını Düzenle</label>
            <input type="text" name="kategori_adi" value="<?php echo htmlspecialchars($duzenle_kat["kategori_adi"]); ?>" required>
            <button type="submit" name="guncelle" class="btn">Güncelle</button>
            <a href="kategoriler.php" class="btn btn-gri">İptal</a>
        </form>
    <?php else: ?>
        <form method="POST" style="margin-bottom:20px; max-width:400px;">
            <label>Yeni Kategori Ekle</label>
            <input type="text" name="kategori_adi" placeholder="Örn: Elektronik" required>
            <button type="submit" name="ekle" class="btn btn-yesil">Ekle</button>
        </form>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Kategori Adı</th>
            <th>İşlem</th>
        </tr>
        <?php while ($kat = mysqli_fetch_assoc($sonuc)): ?>
            <tr>
                <td><?php echo $kat["id"]; ?></td>
                <td><?php echo htmlspecialchars($kat["kategori_adi"]); ?></td>
                <td>
                    <a href="kategoriler.php?duzenle=<?php echo $kat["id"]; ?>" class="btn" style="margin-top:0;">Düzenle</a>
                    <a href="kategoriler.php?sil=<?php echo $kat["id"]; ?>" class="btn btn-kirmizi" style="margin-top:0;" onclick="return confirm('Bu kategoriyi silmek istediğinize emin misiniz?');">Sil</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include "../footer.php"; ?>