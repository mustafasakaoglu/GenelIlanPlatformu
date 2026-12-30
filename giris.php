<?php
include "baglanti.php";

// Zaten giriş yapıldıysa ana sayfaya yönlendir
if (isset($_SESSION["kullanici_id"])) {
    header("Location: index.php");
    exit;
}

$hata = "";
$eposta_deger = "";

// Giriş formu kontrolü
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $eposta_deger = trim($_POST["eposta"]);
    $eposta = mysqli_real_escape_string($baglanti, $eposta_deger);
    $sifre  = trim($_POST["sifre"]);

    if ($eposta == "" || $sifre == "") {
        $hata = "Lütfen e-posta ve şifrenizi girin.";
    } else {
        // E-posta ve şifre doğrulama
        $sonuc = mysqli_query($baglanti, "SELECT * FROM kullanicilar WHERE eposta = '$eposta'");

        if (mysqli_num_rows($sonuc) == 1) {
            $kullanici = mysqli_fetch_assoc($sonuc);

            if (password_verify($sifre, $kullanici["sifre"])) {
                $_SESSION["kullanici_id"] = $kullanici["id"];
                $_SESSION["ad_soyad"]     = $kullanici["ad_soyad"];
                $_SESSION["rol"]          = $kullanici["rol"];

                header("Location: index.php");
                exit;
            } else {
                $hata = "E-posta veya şifre hatalı.";
            }
        } else {
            $hata = "E-posta veya şifre hatalı.";
        }
    }
}

include "header.php";
?>

<div class="kutu auth-kutu auth-kutu-giris">
    <h2 class="auth-baslik">Giriş Yap</h2>
    <p class="auth-aciklama">Hepsİlan hesabınıza giriş yapın.</p>

    <?php if ($hata != ""): ?>
        <div class="hata"><?php echo $hata; ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>E-posta</label>
        <input type="email" name="eposta" value="<?php echo htmlspecialchars($eposta_deger); ?>" required>

        <label>Şifre</label>
        <input type="password" name="sifre" required>

        <button type="submit" class="btn btn-turuncu btn-genis">Giriş Yap</button>
    </form>

    <div class="auth-alt-link">
        Hesabınız yok mu? <a href="kayit.php">Kayıt Ol</a>
    </div>
</div>

<?php include "footer.php"; ?>
