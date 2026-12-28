<?php
include "baglanti.php";

$ara       = isset($_GET["ara"]) ? trim($_GET["ara"]) : "";
$kategori  = isset($_GET["kategori"]) ? (int)$_GET["kategori"] : 0;
$konum     = isset($_GET["konum"]) ? trim($_GET["konum"]) : "";
$min_fiyat = isset($_GET["min_fiyat"]) ? trim($_GET["min_fiyat"]) : "";
$max_fiyat = isset($_GET["max_fiyat"]) ? trim($_GET["max_fiyat"]) : "";
$sirala    = isset($_GET["sirala"]) ? $_GET["sirala"] : "yeni";

$kosullar = array();

if ($ara != "") {
    $ara_temiz = mysqli_real_escape_string($baglanti, $ara);
    $kosullar[] = "(ilanlar.baslik LIKE '%$ara_temiz%' OR ilanlar.aciklama LIKE '%$ara_temiz%')";
}

if ($kategori > 0) {
    $kosullar[] = "ilanlar.kategori_id = $kategori";
}

if ($konum != "") {
    $konum_temiz = mysqli_real_escape_string($baglanti, $konum);
    $kosullar[] = "ilanlar.konum LIKE '%$konum_temiz%'";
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

$order = "ORDER BY ilanlar.id DESC";
if ($sirala == "ucuz") {
    $order = "ORDER BY ilanlar.fiyat ASC";
} elseif ($sirala == "pahali") {
    $order = "ORDER BY ilanlar.fiyat DESC";
}

$sorgu = "SELECT ilanlar.*, kategoriler.kategori_adi
          FROM ilanlar
          JOIN kategoriler ON ilanlar.kategori_id = kategoriler.id
          $where
          $order";

$sonuc = mysqli_query($baglanti, $sorgu);
$kategoriler = mysqli_query($baglanti, "SELECT * FROM kategoriler ORDER BY kategori_adi");

include "header.php";
?>

<h1>İlan Ara ve Filtrele</h1>

<div class="kutu">
    <form method="GET" class="filtre-satiri">
        <div class="filtre-alan">
            <label>Kelime Ara</label>
            <input type="text" name="ara" placeholder="Başlık veya açıklama..." value="<?php echo htmlspecialchars($ara); ?>">
        </div>

        <div class="filtre-alan">
            <label>Kategori</label>
            <select name="kategori">
                <option value="0">Tümü</option>
                <?php while ($kat = mysqli_fetch_assoc($kategoriler)): ?>
                    <option value="<?php echo $kat["id"]; ?>" <?php if ($kategori == $kat["id"]) echo "selected"; ?>>
                        <?php echo htmlspecialchars($kat["kategori_adi"]); ?>
                    </option>
                <?php endwhile; ?>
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
            <button type="submit" class="btn">Filtrele</button>
            <a href="index.php" class="btn btn-gri">Temizle</a>
        </div>
    </form>
</div>

<h3><?php echo mysqli_num_rows($sonuc); ?> ilan bulundu</h3>

<?php if (mysqli_num_rows($sonuc) == 0): ?>
    <div class="kutu">Aradığınız kriterlere uygun ilan bulunamadı.</div>
<?php else: ?>
    <div class="ilan-listesi">
        <?php while ($ilan = mysqli_fetch_assoc($sonuc)): ?>
            <div class="ilan-karti">
                <?php if ($ilan["resim"] != ""): ?>
                    <img src="uploads/<?php echo htmlspecialchars($ilan["resim"]); ?>" alt="İlan Fotoğrafı">
                <?php else: ?>
                    <div style="height:180px; background:#e5e7eb; display:flex; align-items:center; justify-content:center; color:#555;">
                        Fotoğraf Yok
                    </div>
                <?php endif; ?>

                <div class="ilan-icerik">
                    <h3><?php echo htmlspecialchars($ilan["baslik"]); ?></h3>
                    <div class="fiyat"><?php echo number_format($ilan["fiyat"], 0, ",", "."); ?> TL</div>
                    <div class="bilgi">
                        <?php echo htmlspecialchars($ilan["kategori_adi"]); ?> | <?php echo htmlspecialchars($ilan["konum"]); ?>
                    </div>
                    <a href="ilan_detay.php?id=<?php echo $ilan["id"]; ?>" class="btn">İlanı İncele</a>

                    <a href="karsilastir.php?ekle=<?php echo $ilan["id"]; ?>" class="btn btn-gri">Karşılaştır</a>
                    
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php endif; ?>

<?php include "footer.php"; ?>