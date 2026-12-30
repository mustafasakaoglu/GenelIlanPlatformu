<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Hepsİlan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="/proje/style.css">
</head>
<body>

<!-- Üst menü -->
<div class="ust-menu">
    <div class="menu-icerik">
        <a href="/proje/index.php" class="logo">
            <svg class="logo-svg" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <rect width="36" height="36" rx="9" fill="#f97316"/>
                <path d="M10 12.5C10 11.67 10.67 11 11.5 11H18.4C18.8 11 19.18 11.16 19.46 11.44L25.56 17.54C26.15 18.13 26.15 19.08 25.56 19.66L19.66 25.56C19.08 26.15 18.13 26.15 17.54 25.56L11.44 19.46C11.16 19.18 11 18.8 11 18.4V11.5" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="14.5" cy="14.5" r="1.8" fill="#ffffff"/>
            </svg>
            <span>Heps<span class="logo-vurgu">İlan</span></span>
        </a>

        <div class="menu-linkler">
            <a href="/proje/index.php">Ana Sayfa</a>
            <?php $karsilastir_sayi = isset($_SESSION['karsilastir']) ? count($_SESSION['karsilastir']) : 0; ?>
            <a href="/proje/karsilastir.php">Karşılaştır<?php if ($karsilastir_sayi > 0) echo " ($karsilastir_sayi)"; ?></a>

            <!-- Oturum ve role göre menü linkleri -->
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