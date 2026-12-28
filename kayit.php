<?php
include "baglanti.php";

$mesaj = "";
$hata = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad_soyad = mysqli_real_escape_string($baglanti, trim($_POST["ad_soyad"]));
    $eposta   = mysqli_real_escape_string($baglanti, trim($_POST["eposta"]));
    $sifre    = trim($_POST["sifre"]);

    if ($ad_soyad == "" || $eposta == "" || $sifre == "") {
        $hata = "Lütfen tüm alanları doldurun.";
    } else {
        $kontrol = mysqli_query($baglanti, "SELECT id FROM kullanicilar WHERE eposta = '$eposta'");

        if (mysqli_num_rows($kontrol) > 0) {
            $hata = "Bu e-posta adresi zaten kayıtlı.";
        } else {
            $sifreli = password_hash($sifre, PASSWORD_DEFAULT);
            $ekle = mysqli_query($baglanti, "INSERT INTO kullanicilar (ad_soyad, eposta, sifre) VALUES ('$ad_soyad', '$eposta', '$sifreli')");

            if ($ekle) {
                $mesaj = "Kayıt başarılı! Şimdi giriş yapabilirsiniz.";
            } else {
                $hata = "Kayıt sırasında bir hata oluştu.";
            }
        }
    }
}

include "header.php";
?>

<div class="kutu form-kutusu">
    <h2>Kayıt Ol</h2>

    <?php if ($hata != ""): ?>
        <div class="hata"><?php echo $hata; ?></div>
    <?php endif; ?>

    <?php if ($mesaj != ""): ?>
        <div class="basari"><?php echo $mesaj; ?> <a href="giris.php">Giriş Yap</a></div>
    <?php endif; ?>

    <form method="POST">
        <label>Ad Soyad</label>
        <input type="text" name="ad_soyad" required>

        <label>E-posta</label>
        <input type="email" name="eposta" required>

        <label>Şifre</label>
        <input type="password" name="sifre" required>

        <button type="submit" class="btn">Kayıt Ol</button>
    </form>
</div>

<?php include "footer.php"; ?>