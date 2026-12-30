<?php
include "baglanti.php";

// Filtre ve arama değerlerini al
$ara       = isset($_GET["ara"]) ? trim($_GET["ara"]) : "";
$kategori  = isset($_GET["kategori"]) ? (int)$_GET["kategori"] : 0;
$konum     = isset($_GET["konum"]) ? trim($_GET["konum"]) : "";
$durum     = isset($_GET["durum"]) ? trim($_GET["durum"]) : "";
$min_fiyat = isset($_GET["min_fiyat"]) ? trim($_GET["min_fiyat"]) : "";
$max_fiyat = isset($_GET["max_fiyat"]) ? trim($_GET["max_fiyat"]) : "";
$sirala    = isset($_GET["sirala"]) ? $_GET["sirala"] : "yeni";
$filtre_hata = "";

// Dinamik filtre koşulları
$kosullar = array();

if ($ara != "") {
    $ara_temiz = mysqli_real_escape_string($baglanti, $ara);
    $kosullar[] = "(ilanlar.baslik LIKE '%$ara_temiz%' OR ilanlar.aciklama LIKE '%$ara_temiz%' OR ilanlar.ozellikler LIKE '%$ara_temiz%' OR kullanicilar.ad_soyad LIKE '%$ara_temiz%')";
}
if ($kategori > 0) {
    $kosullar[] = "ilanlar.kategori_id = $kategori";
}

if ($durum != "") {
    $durum_temiz = mysqli_real_escape_string($baglanti, $durum);
    $kosullar[] = "ilanlar.durum = '$durum_temiz'";
}

if ($konum != "") {
    $konum_temiz = mysqli_real_escape_string($baglanti, $konum);
    $kosullar[] = "ilanlar.konum LIKE '%$konum_temiz%'";
}

if ($min_fiyat != "" && is_numeric($min_fiyat) && $max_fiyat != "" && is_numeric($max_fiyat) && (float)$min_fiyat > (float)$max_fiyat) {
    $filtre_hata = "Minimum fiyat, maksimum fiyattan büyük olamaz.";
}

if ($min_fiyat != "" && is_numeric($min_fiyat)) {
    $min = (float)$min_fiyat;
    $kosullar[] = "ilanlar.fiyat >= $min";
}

if ($max_fiyat != "" && is_numeric($max_fiyat)) {
    $max = (float)$max_fiyat;
    $kosullar[] = "ilanlar.fiyat <= $max";
}

$where = "";
if (count($kosullar) > 0) {
    $where = "WHERE " . implode(" AND ", $kosullar);
}

// Sıralama ayarı
$order = "ORDER BY ilanlar.id DESC";
if ($sirala == "ucuz") {
    $order = "ORDER BY ilanlar.fiyat ASC";
} elseif ($sirala == "pahali") {
    $order = "ORDER BY ilanlar.fiyat DESC";
}

// İlanları ve kategorileri çek
$sorgu = "SELECT ilanlar.*, kategoriler.kategori_adi, kullanicilar.ad_soyad
          FROM ilanlar
          JOIN kategoriler ON ilanlar.kategori_id = kategoriler.id
          JOIN kullanicilar ON ilanlar.kullanici_id = kullanicilar.id
          $where
          $order";

$sonuc = mysqli_query($baglanti, $sorgu);

$kategori_sorgu = mysqli_query($baglanti, "SELECT * FROM kategoriler ORDER BY kategori_adi");
$kategori_listesi = array();
while ($kat = mysqli_fetch_assoc($kategori_sorgu)) {
    $kategori_listesi[] = $kat;
}

include "header.php";
?>

<div class="hero">
    <h1>Aradığın İlanı Kolayca Bul</h1>
    <p>Emlak, vasıta ve genel alışveriş ilanlarını filtrele, incele ve yan yana karşılaştır.</p>

    <div class="kategori-bar">
        <a href="index.php" class="kategori-pill <?php if ($kategori == 0) echo 'aktif'; ?>">Tümü</a>
        <?php foreach ($kategori_listesi as $kat): ?>
            <a href="index.php?kategori=<?php echo $kat["id"]; ?>" class="kategori-pill <?php if ($kategori == $kat["id"]) echo 'aktif'; ?>">
                <?php echo htmlspecialchars($kat["kategori_adi"]); ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<div class="kutu">
    <form method="GET" class="filtre-satiri">
        <div class="filtre-alan">
            <label>Kelime Ara</label>
            <input type="text" name="ara" placeholder="Başlık, açıklama veya satıcı adı..." value="<?php echo htmlspecialchars($ara); ?>">
        </div>

        <div class="filtre-alan">
            <label>Kategori</label>
            <select name="kategori">
                <option value="0">Tümü</option>
                <?php foreach ($kategori_listesi as $kat): ?>
                    <option value="<?php echo $kat["id"]; ?>" <?php if ($kategori == $kat["id"]) echo "selected"; ?>>
                        <?php echo htmlspecialchars($kat["kategori_adi"]); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filtre-alan">
            <label>Durum</label>
            <select name="durum">
                <option value="">Tümü</option>
                <option value="Sıfır" <?php if ($durum == "Sıfır") echo "selected"; ?>>Sıfır</option>
                <option value="İkinci El" <?php if ($durum == "İkinci El") echo "selected"; ?>>İkinci El</option>
            </select>
        </div>

        <div class="filtre-alan">
            <label>Konum</label>
            <input type="text" name="konum" placeholder="Örn: Amasya" value="<?php echo htmlspecialchars($konum); ?>">
        </div>

        <div class="filtre-alan">
            <label>Min Fiyat</label>
            <input type="number" name="min_fiyat" min="0" value="<?php echo htmlspecialchars($min_fiyat); ?>">
        </div>

        <div class="filtre-alan">
            <label>Max Fiyat</label>
            <input type="number" name="max_fiyat" min="0" value="<?php echo htmlspecialchars($max_fiyat); ?>">
        </div>

        <div class="filtre-alan">
            <label>Sıralama</label>
            <select name="sirala">
                <option value="yeni" <?php if ($sirala == "yeni") echo "selected"; ?>>En Yeni</option>
                <option value="ucuz" <?php if ($sirala == "ucuz") echo "selected"; ?>>Önce En Ucuz</option>
                <option value="pahali" <?php if ($sirala == "pahali") echo "selected"; ?>>Önce En Pahalı</option>
            </select>
        </div>

        <div>
            <button type="submit" class="btn btn-turuncu">Filtrele</button>
            <a href="index.php" class="btn btn-gri">Temizle</a>
        </div>
    </form>
</div>

<div class="sonuc-baslik">
    <span>Güncel İlanlar</span>
    <span class="sonuc-sayisi"><?php echo mysqli_num_rows($sonuc); ?> ilan bulundu</span>
</div>

<?php if ($filtre_hata != ""): ?>
    <div class="hata"><?php echo $filtre_hata; ?></div>
<?php endif; ?>

<?php if (mysqli_num_rows($sonuc) == 0): ?>
    <div class="hata">Aradığınız kriterlere uygun ilan bulunamadı.</div>
<?php else: ?>
    <div class="ilan-listesi">
        <?php while ($ilan = mysqli_fetch_assoc($sonuc)): ?>
            <div class="ilan-karti">
                <div class="kart-resim">
                    <span class="etiket"><?php echo htmlspecialchars($ilan["kategori_adi"]); ?></span>
                    <?php if ($ilan["resim"] != ""): ?>
                        <img src="uploads/<?php echo htmlspecialchars($ilan["resim"]); ?>" alt="İlan Fotoğrafı">
                    <?php else: ?>
                        <div class="resim-yok">Fotoğraf Yok</div>
                    <?php endif; ?>
                </div>

                <div class="ilan-icerik">
                    <h3><?php echo htmlspecialchars($ilan["baslik"]); ?></h3>
                    <div class="fiyat"><?php echo number_format($ilan["fiyat"], 0, ",", "."); ?> TL</div>
                    <div class="bilgi"><?php echo htmlspecialchars($ilan["konum"]); ?><?php if (!empty($ilan["durum"])) echo " &bull; " . htmlspecialchars($ilan["durum"]); ?></div>

                    <div class="kart-butonlar">
                        <a href="ilan_detay.php?id=<?php echo $ilan["id"]; ?>" class="btn">İlanı İncele</a>
                        <a href="karsilastir.php?ekle=<?php echo $ilan["id"]; ?>" class="btn btn-gri">Karşılaştır</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php endif; ?>

<?php include "footer.php"; ?>