<?php
include "baglanti.php";

// Zaten giriş yapıldıysa ana sayfaya yönlendir
if (isset($_SESSION["kullanici_id"])) {
    header("Location: index.php");
    exit;
}

$mesaj = "";
$hata = "";

$ad = "";
$soyad = "";
$eposta_deger = "";
$telefon_deger = "";
$sehir_deger = "";

// Kayıt formu kontrolü
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad            = trim($_POST["ad"]);
    $soyad         = trim($_POST["soyad"]);
    $eposta_deger  = trim($_POST["eposta"]);
    $telefon_deger = trim($_POST["telefon"]);
    $sehir_deger   = trim($_POST["sehir"]);
    $sifre         = trim($_POST["sifre"]);
    $sifre_tekrar  = trim($_POST["sifre_tekrar"]);

    if ($ad == "" || $soyad == "" || $eposta_deger == "" || $telefon_deger == "" || $sehir_deger == "" || $sifre == "" || $sifre_tekrar == "") {
        $hata = "Lütfen tüm alanları doldurun.";
    } elseif (strlen($sifre) < 4) {
        $hata = "Şifre en az 4 karakter olmalıdır.";
    } elseif ($sifre != $sifre_tekrar) {
        $hata = "Girdiğiniz şifreler birbiriyle eşleşmiyor.";
    } else {
        $ad_soyad = mysqli_real_escape_string($baglanti, $ad . " " . $soyad);
        $eposta   = mysqli_real_escape_string($baglanti, $eposta_deger);
        $telefon  = mysqli_real_escape_string($baglanti, $telefon_deger);
        $sehir    = mysqli_real_escape_string($baglanti, $sehir_deger);

        // E-posta kontrolü ve yeni üye ekleme
        $kontrol = mysqli_query($baglanti, "SELECT id FROM kullanicilar WHERE eposta = '$eposta'");

        if (mysqli_num_rows($kontrol) > 0) {
            $hata = "Bu e-posta adresi zaten kayıtlı.";
        } else {
            $sifreli = password_hash($sifre, PASSWORD_DEFAULT);
            $ekle = mysqli_query($baglanti, "INSERT INTO kullanicilar (ad_soyad, eposta, telefon, sehir, sifre) VALUES ('$ad_soyad', '$eposta', '$telefon', '$sehir', '$sifreli')");

            if ($ekle) {
                $mesaj = "Kayıt başarılı! Şimdi giriş yapabilirsiniz.";
                $ad = "";
                $soyad = "";
                $eposta_deger = "";
                $telefon_deger = "";
                $sehir_deger = "";
            } else {
                $hata = "Kayıt sırasında bir hata oluştu.";
            }
        }
    }
}

include "header.php";
?>

<div class="kutu auth-kutu">
    <h2 class="auth-baslik">Hesap Oluştur</h2>
    <p class="auth-aciklama">Hepsİlan'a ücretsiz üye olun, hemen ilan verin.</p>

    <?php if ($hata != ""): ?>
        <div class="hata"><?php echo $hata; ?></div>
    <?php endif; ?>

    <?php if ($mesaj != ""): ?>
        <div class="basari"><?php echo $mesaj; ?> <a href="giris.php">Giriş Yap</a></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-satir">
            <div class="form-sutun">
                <label>Ad</label>
                <input type="text" name="ad" value="<?php echo htmlspecialchars($ad); ?>" required>
            </div>
            <div class="form-sutun">
                <label>Soyad</label>
                <input type="text" name="soyad" value="<?php echo htmlspecialchars($soyad); ?>" required>
            </div>
        </div>

        <label>E-posta</label>
        <input type="email" name="eposta" value="<?php echo htmlspecialchars($eposta_deger); ?>" required>

        <div class="form-satir">
            <div class="form-sutun">
                <label>Telefon Numarası</label>
                <input type="tel" name="telefon" placeholder="05XX XXX XX XX" value="<?php echo htmlspecialchars($telefon_deger); ?>" required>
            </div>
            <div class="form-sutun">
                <label>Şehir</label>
                <input type="text" name="sehir" placeholder="Örn: Amasya" value="<?php echo htmlspecialchars($sehir_deger); ?>" required>
            </div>
        </div>

        <div class="form-satir">
            <div class="form-sutun">
                <label>Şifre</label>
                <input type="password" name="sifre" required>
            </div>
            <div class="form-sutun">
                <label>Şifre Tekrar</label>
                <input type="password" name="sifre_tekrar" required>
            </div>
        </div>

        <button type="submit" class="btn btn-turuncu btn-genis">Kayıt Ol</button>
    </form>

    <div class="auth-alt-link">
        Zaten hesabınız var mı? <a href="giris.php">Giriş Yap</a>
    </div>
</div>

<?php include "footer.php"; ?>
