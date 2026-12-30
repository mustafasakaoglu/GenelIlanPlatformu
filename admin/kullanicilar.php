<?php
include "../baglanti.php";

// Admin yetki kontrolü
if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "admin") {
    header("Location: ../giris.php");
    exit;
}

$kendi_id = (int)$_SESSION["kullanici_id"];

// Kullanıcı silme (kendi hesabı hariç)
if (isset($_GET["sil"])) {
    $id = (int)$_GET["sil"];
    if ($id != $kendi_id) {
        mysqli_query($baglanti, "DELETE FROM kullanicilar WHERE id = $id");
    }
    header("Location: kullanicilar.php");
    exit;
}

// Rol değiştirme (admin / kullanici)
if (isset($_GET["rol_degistir"])) {
    $id = (int)$_GET["rol_degistir"];
    if ($id != $kendi_id) {
        $s = mysqli_query($baglanti, "SELECT rol FROM kullanicilar WHERE id = $id");
        if (mysqli_num_rows($s) == 1) {
            $k = mysqli_fetch_assoc($s);
            $yeni_rol = ($k["rol"] == "admin") ? "kullanici" : "admin";
            mysqli_query($baglanti, "UPDATE kullanicilar SET rol = '$yeni_rol' WHERE id = $id");
        }
    }
    header("Location: kullanicilar.php");
    exit;
}

// Kullanıcıları listele
$sonuc = mysqli_query($baglanti, "SELECT * FROM kullanicilar ORDER BY id DESC");

include "../header.php";
?>

<div class="kutu">
    <a href="index.php" class="btn btn-gri" style="margin-top:0; margin-bottom:15px;">← Panele Dön</a>
    <h2>Kullanıcı Yönetimi</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Ad Soyad</th>
            <th>E-posta</th>
            <th>Telefon</th>
            <th>Şehir</th>
            <th>Rol</th>
            <th>Kayıt Tarihi</th>
            <th>İşlem</th>
        </tr>
        <?php while ($k = mysqli_fetch_assoc($sonuc)): ?>
            <tr>
                <td><?php echo $k["id"]; ?></td>
                <td><?php echo htmlspecialchars($k["ad_soyad"]); ?></td>
                <td><?php echo htmlspecialchars($k["eposta"]); ?></td>
                <td><?php echo !empty($k["telefon"]) ? htmlspecialchars($k["telefon"]) : "-"; ?></td>
                <td><?php echo !empty($k["sehir"]) ? htmlspecialchars($k["sehir"]) : "-"; ?></td>
                <td><?php echo htmlspecialchars($k["rol"]); ?></td>
                <td><?php echo date("d.m.Y", strtotime($k["kayit_tarihi"])); ?></td>
                <td>
                    <?php if ($k["id"] != $kendi_id): ?>
                        <a href="kullanicilar.php?rol_degistir=<?php echo $k["id"]; ?>" class="btn" style="margin-top:0;">Rol Değiştir</a>
                        <a href="kullanicilar.php?sil=<?php echo $k["id"]; ?>" class="btn btn-kirmizi" style="margin-top:0;" onclick="return confirm('Bu kullanıcı ve ilanları silinecek. Emin misiniz?');">Sil</a>
                    <?php else: ?>
                        <span class="bilgi">Siz</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include "../footer.php"; ?>