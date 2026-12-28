<?php
include "baglanti.php";

$sonuc = mysqli_query($baglanti, "SELECT ilanlar.*, kategoriler.kategori_adi
                                   FROM ilanlar
                                   JOIN kategoriler ON ilanlar.kategori_id = kategoriler.id
                                   ORDER BY ilanlar.id DESC");

include "header.php";
?>

<h1>Son İlanlar</h1>

<?php if (mysqli_num_rows($sonuc) == 0): ?>
    <div class="kutu">Henüz ilan eklenmemiş.</div>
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
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php endif; ?>

<?php include "footer.php"; ?>