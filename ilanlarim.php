<?php
include "baglanti.php";

// Giriş kontrolü
if (!isset($_SESSION["kullanici_id"])) {
    header("Location: giris.php");
    exit;
}

// Giriş yapan kullanıcının ilanlarını getir
$kullanici_id = (int)$_SESSION["kullanici_id"];
$sonuc = mysqli_query($baglanti, "SELECT ilanlar.*, kategoriler.kategori_adi
                                   FROM ilanlar
                                   JOIN kategoriler ON ilanlar.kategori_id = kategoriler.id
                                   WHERE ilanlar.kullanici_id = $kullanici_id
                                   ORDER BY ilanlar.id DESC");

include "header.php";
?>

<div class="kutu">
    <h2>İlanlarım</h2>
    <a href="ilan_ekle.php" class="btn btn-yesil">+ Yeni İlan Ekle</a>

    <?php if (mysqli_num_rows($sonuc) == 0): ?>
        <p style="margin-top:15px;">Henüz eklediğiniz bir ilan yok.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Fotoğraf</th>
                <th>Başlık</th>
                <th>Kategori</th>
                <th>Fiyat</th>
                <th>Konum</th>
                <th>İşlem</th>
            </tr>
            <?php while ($ilan = mysqli_fetch_assoc($sonuc)): ?>
                <tr>
                    <td>
                        <?php if ($ilan["resim"] != ""): ?>
                            <img src="uploads/<?php echo htmlspecialchars($ilan["resim"]); ?>" width="70" height="50" style="object-fit:cover;">
                        <?php else: ?>
                            Yok
                        <?php endif; ?>
                    </td>
                    <td><a href="ilan_detay.php?id=<?php echo $ilan["id"]; ?>"><?php echo htmlspecialchars($ilan["baslik"]); ?></a></td>
                    <td><?php echo htmlspecialchars($ilan["kategori_adi"]); ?></td>
                    <td><?php echo number_format($ilan["fiyat"], 0, ",", "."); ?> TL</td>
                    <td><?php echo htmlspecialchars($ilan["konum"]); ?></td>
                    <td>
                        <a href="ilan_duzenle.php?id=<?php echo $ilan["id"]; ?>" class="btn" style="margin-top:0;">Düzenle</a>
                        <a href="ilan_sil.php?id=<?php echo $ilan["id"]; ?>" class="btn btn-kirmizi" style="margin-top:0;" onclick="return confirm('Bu ilanı silmek istediğinize emin misiniz?');">Sil</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>
</div>

<?php include "footer.php"; ?>