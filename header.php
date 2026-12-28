<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Genel İlan Web Sitesi</title>
    <link rel="stylesheet" href="/proje/style.css">
</head>
<body>

<div class="ust-menu">
    <div class="menu-icerik">
        <a href="/proje/index.php" class="logo">Genel İlan Sitesi</a>

        <div class="menu-linkler">
            <a href="/proje/index.php">Ana Sayfa</a>
            <a href="/proje/karsilastir.php">Karşılaştır</a>

            <?php if (isset($_SESSION['kullanici_id'])): ?>
                <a href="/proje/ilan_ekle.php">İlan Ekle</a>
                <a href="/proje/ilanlarim.php">İlanlarım</a>

                <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
                    <a href="/proje/admin/index.php">Yönetim Paneli</a>
                <?php endif; ?>

                <a href="/proje/cikis.php">Çıkış (<?php echo htmlspecialchars($_SESSION['ad_soyad']); ?>)</a>
            <?php else: ?>
                <a href="/proje/giris.php">Giriş Yap</a>
                <a href="/proje/kayit.php">Kayıt Ol</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="container">