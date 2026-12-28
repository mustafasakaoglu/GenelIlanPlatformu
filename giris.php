<?php
include "baglanti.php";

$hata = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $eposta = mysqli_real_escape_string($baglanti, trim($_POST["eposta"]));
    $sifre  = trim($_POST["sifre"]);

    if ($eposta == "" || $sifre == "") {
        $hata = "Lütfen e-posta ve şifrenizi girin.";
    } else {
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

<div class="kutu form-kutusu">
    <h2>Giriş Yap</h2>

    <?php if ($hata != ""): ?>
        <div class="hata"><?php echo $hata; ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>E-posta</label>
        <input type="email" name="eposta" required>

        <label>Şifre</label>
        <input type="password" name="sifre" required>

        <button type="submit" class="btn">Giriş Yap</button>
    </form>
</div>

<?php include "footer.php"; ?>