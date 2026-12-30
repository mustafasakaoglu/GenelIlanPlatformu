<?php
include "../baglanti.php";

// Admin yetki kontrolü
if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "admin") {
    header("Location: ../giris.php");
    exit;
}

// Uygunsuz ilanı ve fotoğraflarını sil
if (isset($_GET["sil"])) {
    $id = (int)$_GET["sil"];
    $s = mysqli_query($baglanti, "SELECT * FROM ilanlar WHERE id = $id");
    if (mysqli_num_rows($s) == 1) {
        $ilan = mysqli_fetch_assoc($s);
        if ($ilan["resim"] != "" && file_exists("../uploads/" . $ilan["resim"])) {
            unlink("../uploads/" . $ilan["resim"]);
        }
        if (!empty($ilan["ek_resimler"])) {
            $ek_dizi = explode(",", $ilan["ek_resimler"]);
            foreach ($ek_dizi as $ek_r) {
                $ek_r = trim($ek_r);
                if ($ek_r != "" && file_exists("../uploads/" . $ek_r)) {
                    unlink("../uploads/" . $ek_r);
                }
            }
        }
        mysqli_query($baglanti, "DELETE FROM ilanlar WHERE id = $id");
    }
    header("Location: ilanlar.php");
    exit;
}

// Tüm ilanları listele
$sonuc = mysqli_query($baglanti, "SELECT ilanlar.*, kategoriler.kategori_adi, kullanicilar.ad_soyad
                                   FROM ilanlar
                                   JOIN kategoriler ON ilanlar.kategori_id = kategoriler.id
                                   JOIN kullanicilar ON ilanlar.kullanici_id = kullanicilar.id
                                   ORDER BY ilanlar.id DESC");

include "../header.php";
?>

<div class="kutu">
    <a href="index.php" class="btn btn-gri" style="margin-top:0; margin-bottom:15px;">← Panele Dön</a>
    <h2>İlan Yönetimi</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Başlık</th>
            <th>İlan Sahibi</th>
            <th>Kategori</th>
            <th>Fiyat</th>
            <th>Konum</th>
            <th>İşlem</th>
        </tr>
        <?php while ($ilan = mysqli_fetch_assoc($sonuc)): ?>
            <tr>
                <td><?php echo $ilan["id"]; ?></td>
                <td><a href="../ilan_detay.php?id=<?php echo $ilan["id"]; ?>"><?php echo htmlspecialchars($ilan["baslik"]); ?></a></td>
                <td><?php echo htmlspecialchars($ilan["ad_soyad"]); ?></td>
                <td><?php echo htmlspecialchars($ilan["kategori_adi"]); ?></td>
                <td><?php echo number_format($ilan["fiyat"], 0, ",", "."); ?> TL</td>
                <td><?php echo htmlspecialchars($ilan["konum"]); ?></td>
                <td>
                    <a href="ilanlar.php?sil=<?php echo $ilan["id"]; ?>" class="btn btn-kirmizi" style="margin-top:0;" onclick="return confirm('Bu ilanı silmek istediğinize emin misiniz?');">Sil</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include "../footer.php"; ?>