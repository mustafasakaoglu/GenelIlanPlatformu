<?php
if (!isset($mevcut_oz) || !is_array($mevcut_oz)) {
    $mevcut_oz = array();
}

// Form kutularını dolduran yardımcı fonksiyonlar
function oz_deger($mevcut_oz, $anahtar) {
    return isset($mevcut_oz[$anahtar]) ? htmlspecialchars($mevcut_oz[$anahtar]) : "";
}

function oz_secili($mevcut_oz, $anahtar, $secenek) {
    return (isset($mevcut_oz[$anahtar]) && $mevcut_oz[$anahtar] == $secenek) ? "selected" : "";
}

function oz_isaretli($mevcut_oz, $anahtar) {
    return (isset($mevcut_oz[$anahtar]) && $mevcut_oz[$anahtar] == "Var") ? "checked" : "";
}
?>

<div id="oz-ipucu" class="ozellik-ipucu">
    Kategori seçtiğinizde ilgili özellik kutucukları burada açılacaktır.
</div>

<!-- Emlak Özellikleri -->
<div id="oz-emlak" class="ozellik-kutusu kategori-ozellik" style="display:none;">
    <h3>Emlak Özellikleri</h3>
    <div class="form-satir">
        <div class="form-sutun">
            <label>Oda Sayısı</label>
            <select name="oz[Oda Sayısı]">
                <option value="">Seçiniz</option>
                <option value="1+0" <?php echo oz_secili($mevcut_oz, 'Oda Sayısı', '1+0'); ?>>1+0</option>
                <option value="1+1" <?php echo oz_secili($mevcut_oz, 'Oda Sayısı', '1+1'); ?>>1+1</option>
                <option value="2+1" <?php echo oz_secili($mevcut_oz, 'Oda Sayısı', '2+1'); ?>>2+1</option>
                <option value="3+1" <?php echo oz_secili($mevcut_oz, 'Oda Sayısı', '3+1'); ?>>3+1</option>
                <option value="4+1" <?php echo oz_secili($mevcut_oz, 'Oda Sayısı', '4+1'); ?>>4+1</option>
                <option value="5+1 ve üzeri" <?php echo oz_secili($mevcut_oz, 'Oda Sayısı', '5+1 ve üzeri'); ?>>5+1 ve üzeri</option>
            </select>
        </div>
        <div class="form-sutun">
            <label>Metrekare (m²)</label>
            <input type="number" name="oz[Metrekare (m²)]" min="1" value="<?php echo oz_deger($mevcut_oz, 'Metrekare (m²)'); ?>" placeholder="Örn: 140">
        </div>
    </div>
    <div class="form-satir">
        <div class="form-sutun">
            <label>Yapım Yılı</label>
            <input type="number" name="oz[Yapım Yılı]" min="1950" max="2030" value="<?php echo oz_deger($mevcut_oz, 'Yapım Yılı'); ?>" placeholder="Örn: 2018">
        </div>
        <div class="form-sutun">
            <label>Bulunduğu Kat</label>
            <input type="text" name="oz[Bulunduğu Kat]" value="<?php echo oz_deger($mevcut_oz, 'Bulunduğu Kat'); ?>" placeholder="Örn: 3">
        </div>
    </div>
    <div class="form-satir">
        <div class="form-sutun">
            <label>Kat Sayısı</label>
            <input type="number" name="oz[Kat Sayısı]" min="1" max="100" value="<?php echo oz_deger($mevcut_oz, 'Kat Sayısı'); ?>" placeholder="Örn: 5">
        </div>
        <div class="form-sutun">
            <label>Isıtma</label>
            <select name="oz[Isıtma]">
                <option value="">Seçiniz</option>
                <option value="Doğalgaz (Kombi)" <?php echo oz_secili($mevcut_oz, 'Isıtma', 'Doğalgaz (Kombi)'); ?>>Doğalgaz (Kombi)</option>
                <option value="Merkezi" <?php echo oz_secili($mevcut_oz, 'Isıtma', 'Merkezi'); ?>>Merkezi</option>
                <option value="Yerden Isıtma" <?php echo oz_secili($mevcut_oz, 'Isıtma', 'Yerden Isıtma'); ?>>Yerden Isıtma</option>
                <option value="Klima" <?php echo oz_secili($mevcut_oz, 'Isıtma', 'Klima'); ?>>Klima</option>
                <option value="Soba" <?php echo oz_secili($mevcut_oz, 'Isıtma', 'Soba'); ?>>Soba</option>
            </select>
        </div>
    </div>
    <div class="checkbox-baslik">Ek Özellikler (Olanları İşaretleyin)</div>
    <div class="checkbox-grup">
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Asansör]" value="Yok">
            <input type="checkbox" name="oz[Asansör]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Asansör'); ?>>
            Asansör
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Balkon]" value="Yok">
            <input type="checkbox" name="oz[Balkon]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Balkon'); ?>>
            Balkon
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Otopark]" value="Yok">
            <input type="checkbox" name="oz[Otopark]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Otopark'); ?>>
            Otopark
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Eşyalı]" value="Yok">
            <input type="checkbox" name="oz[Eşyalı]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Eşyalı'); ?>>
            Eşyalı
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Site İçinde]" value="Yok">
            <input type="checkbox" name="oz[Site İçinde]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Site İçinde'); ?>>
            Site İçinde
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Krediye Uygun]" value="Yok">
            <input type="checkbox" name="oz[Krediye Uygun]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Krediye Uygun'); ?>>
            Krediye Uygun
        </label>
    </div>
</div>

<!-- Vasıta Özellikleri -->
<div id="oz-vasita" class="ozellik-kutusu kategori-ozellik" style="display:none;">
    <h3>Vasıta Özellikleri</h3>
    <div class="form-satir">
        <div class="form-sutun">
            <label>Marka</label>
            <input type="text" name="oz[Marka]" value="<?php echo oz_deger($mevcut_oz, 'Marka'); ?>" placeholder="Örn: Renault">
        </div>
        <div class="form-sutun">
            <label>Model</label>
            <input type="text" name="oz[Model]" value="<?php echo oz_deger($mevcut_oz, 'Model'); ?>" placeholder="Örn: Clio">
        </div>
    </div>
    <div class="form-satir">
        <div class="form-sutun">
            <label>Model Yılı</label>
            <input type="number" name="oz[Model Yılı]" min="1950" max="2030" value="<?php echo oz_deger($mevcut_oz, 'Model Yılı'); ?>" placeholder="Örn: 2021">
        </div>
        <div class="form-sutun">
            <label>Kilometre</label>
            <input type="text" name="oz[Kilometre]" value="<?php echo oz_deger($mevcut_oz, 'Kilometre'); ?>" placeholder="Örn: 45.000 km">
        </div>
    </div>
    <div class="form-satir">
        <div class="form-sutun">
            <label>Yakıt Türü</label>
            <select name="oz[Yakıt Türü]">
                <option value="">Seçiniz</option>
                <option value="Benzin" <?php echo oz_secili($mevcut_oz, 'Yakıt Türü', 'Benzin'); ?>>Benzin</option>
                <option value="Dizel" <?php echo oz_secili($mevcut_oz, 'Yakıt Türü', 'Dizel'); ?>>Dizel</option>
                <option value="Benzin & LPG" <?php echo oz_secili($mevcut_oz, 'Yakıt Türü', 'Benzin & LPG'); ?>>Benzin & LPG</option>
                <option value="Hibrit" <?php echo oz_secili($mevcut_oz, 'Yakıt Türü', 'Hibrit'); ?>>Hibrit</option>
                <option value="Elektrik" <?php echo oz_secili($mevcut_oz, 'Yakıt Türü', 'Elektrik'); ?>>Elektrik</option>
            </select>
        </div>
        <div class="form-sutun">
            <label>Vites</label>
            <select name="oz[Vites]">
                <option value="">Seçiniz</option>
                <option value="Manuel" <?php echo oz_secili($mevcut_oz, 'Vites', 'Manuel'); ?>>Manuel</option>
                <option value="Otomatik" <?php echo oz_secili($mevcut_oz, 'Vites', 'Otomatik'); ?>>Otomatik</option>
                <option value="Yarı Otomatik" <?php echo oz_secili($mevcut_oz, 'Vites', 'Yarı Otomatik'); ?>>Yarı Otomatik</option>
            </select>
        </div>
    </div>
    <div class="form-satir">
        <div class="form-sutun">
            <label>Motor Gücü</label>
            <input type="text" name="oz[Motor Gücü]" value="<?php echo oz_deger($mevcut_oz, 'Motor Gücü'); ?>" placeholder="Örn: 110 HP">
        </div>
        <div class="form-sutun">
            <label>Renk</label>
            <input type="text" name="oz[Renk]" value="<?php echo oz_deger($mevcut_oz, 'Renk'); ?>" placeholder="Örn: Beyaz">
        </div>
    </div>
    <div class="checkbox-baslik">Araç Durumu (Olanları İşaretleyin)</div>
    <div class="checkbox-grup">
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Boyasız]" value="Yok">
            <input type="checkbox" name="oz[Boyasız]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Boyasız'); ?>>
            Boyasız
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Değişensiz]" value="Yok">
            <input type="checkbox" name="oz[Değişensiz]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Değişensiz'); ?>>
            Değişensiz
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Tramer Kayıtsız]" value="Yok">
            <input type="checkbox" name="oz[Tramer Kayıtsız]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Tramer Kayıtsız'); ?>>
            Tramer Kayıtsız
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Garantili]" value="Yok">
            <input type="checkbox" name="oz[Garantili]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Garantili'); ?>>
            Garantili
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Takas Olur]" value="Yok">
            <input type="checkbox" name="oz[Takas Olur]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Takas Olur'); ?>>
            Takas Olur
        </label>
    </div>
</div>

<!-- Elektronik Özellikleri -->
<div id="oz-elektronik" class="ozellik-kutusu kategori-ozellik" style="display:none;">
    <h3>Elektronik Özellikleri</h3>
    <div class="form-satir">
        <div class="form-sutun">
            <label>Marka</label>
            <input type="text" name="oz[Marka]" value="<?php echo oz_deger($mevcut_oz, 'Marka'); ?>" placeholder="Örn: Samsung / Apple">
        </div>
        <div class="form-sutun">
            <label>Model</label>
            <input type="text" name="oz[Model]" value="<?php echo oz_deger($mevcut_oz, 'Model'); ?>" placeholder="Örn: Galaxy S23">
        </div>
    </div>
    <div class="form-satir">
        <div class="form-sutun">
            <label>Hafıza / Kapasite</label>
            <input type="text" name="oz[Hafıza / Kapasite]" value="<?php echo oz_deger($mevcut_oz, 'Hafıza / Kapasite'); ?>" placeholder="Örn: 256 GB">
        </div>
        <div class="form-sutun">
            <label>Renk</label>
            <input type="text" name="oz[Renk]" value="<?php echo oz_deger($mevcut_oz, 'Renk'); ?>" placeholder="Örn: Siyah">
        </div>
    </div>
    <div class="checkbox-baslik">Ek Özellikler (Olanları İşaretleyin)</div>
    <div class="checkbox-grup">
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Garantili]" value="Yok">
            <input type="checkbox" name="oz[Garantili]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Garantili'); ?>>
            Garantili
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Faturalı]" value="Yok">
            <input type="checkbox" name="oz[Faturalı]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Faturalı'); ?>>
            Faturalı
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Kutulu]" value="Yok">
            <input type="checkbox" name="oz[Kutulu]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Kutulu'); ?>>
            Kutulu
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Takas Olur]" value="Yok">
            <input type="checkbox" name="oz[Takas Olur]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Takas Olur'); ?>>
            Takas Olur
        </label>
    </div>
</div>

<!-- Ev & Mobilya Özellikleri -->
<div id="oz-ev" class="ozellik-kutusu kategori-ozellik" style="display:none;">
    <h3>Ev & Mobilya Özellikleri</h3>
    <div class="form-satir">
        <div class="form-sutun">
            <label>Ürün Türü</label>
            <input type="text" name="oz[Ürün Türü]" value="<?php echo oz_deger($mevcut_oz, 'Ürün Türü'); ?>" placeholder="Örn: Koltuk Takımı / Masa">
        </div>
        <div class="form-sutun">
            <label>Malzeme</label>
            <input type="text" name="oz[Malzeme]" value="<?php echo oz_deger($mevcut_oz, 'Malzeme'); ?>" placeholder="Örn: Ahşap / Kumaş">
        </div>
    </div>
    <div class="form-satir">
        <div class="form-sutun">
            <label>Renk</label>
            <input type="text" name="oz[Renk]" value="<?php echo oz_deger($mevcut_oz, 'Renk'); ?>" placeholder="Örn: Gri">
        </div>
        <div class="form-sutun">
            <label>Ölçü / Boyut</label>
            <input type="text" name="oz[Ölçü / Boyut]" value="<?php echo oz_deger($mevcut_oz, 'Ölçü / Boyut'); ?>" placeholder="Örn: 200x90 cm">
        </div>
    </div>
    <div class="checkbox-baslik">Ek Özellikler (Olanları İşaretleyin)</div>
    <div class="checkbox-grup">
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Demonte Gönderim]" value="Yok">
            <input type="checkbox" name="oz[Demonte Gönderim]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Demonte Gönderim'); ?>>
            Demonte Gönderim
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Garantili]" value="Yok">
            <input type="checkbox" name="oz[Garantili]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Garantili'); ?>>
            Garantili
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Faturalı]" value="Yok">
            <input type="checkbox" name="oz[Faturalı]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Faturalı'); ?>>
            Faturalı
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Takas Olur]" value="Yok">
            <input type="checkbox" name="oz[Takas Olur]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Takas Olur'); ?>>
            Takas Olur
        </label>
    </div>
</div>

<!-- Giyim & Aksesuar Özellikleri -->
<div id="oz-giyim" class="ozellik-kutusu kategori-ozellik" style="display:none;">
    <h3>Giyim & Aksesuar Özellikleri</h3>
    <div class="form-satir">
        <div class="form-sutun">
            <label>Marka</label>
            <input type="text" name="oz[Marka]" value="<?php echo oz_deger($mevcut_oz, 'Marka'); ?>" placeholder="Örn: Nike / Zara">
        </div>
        <div class="form-sutun">
            <label>Beden</label>
            <input type="text" name="oz[Beden]" value="<?php echo oz_deger($mevcut_oz, 'Beden'); ?>" placeholder="Örn: M / 42">
        </div>
    </div>
    <div class="form-satir">
        <div class="form-sutun">
            <label>Renk</label>
            <input type="text" name="oz[Renk]" value="<?php echo oz_deger($mevcut_oz, 'Renk'); ?>" placeholder="Örn: Lacivert">
        </div>
        <div class="form-sutun">
            <label>Cinsiyet</label>
            <select name="oz[Cinsiyet]">
                <option value="">Seçiniz</option>
                <option value="Kadın" <?php echo oz_secili($mevcut_oz, 'Cinsiyet', 'Kadın'); ?>>Kadın</option>
                <option value="Erkek" <?php echo oz_secili($mevcut_oz, 'Cinsiyet', 'Erkek'); ?>>Erkek</option>
                <option value="Unisex" <?php echo oz_secili($mevcut_oz, 'Cinsiyet', 'Unisex'); ?>>Unisex</option>
                <option value="Çocuk" <?php echo oz_secili($mevcut_oz, 'Cinsiyet', 'Çocuk'); ?>>Çocuk</option>
            </select>
        </div>
    </div>
    <div class="checkbox-baslik">Ek Özellikler (Olanları İşaretleyin)</div>
    <div class="checkbox-grup">
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Etiketli]" value="Yok">
            <input type="checkbox" name="oz[Etiketli]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Etiketli'); ?>>
            Etiketli
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Orijinal]" value="Yok">
            <input type="checkbox" name="oz[Orijinal]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Orijinal'); ?>>
            Orijinal
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Kutulu]" value="Yok">
            <input type="checkbox" name="oz[Kutulu]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Kutulu'); ?>>
            Kutulu
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Takas Olur]" value="Yok">
            <input type="checkbox" name="oz[Takas Olur]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Takas Olur'); ?>>
            Takas Olur
        </label>
    </div>
</div>

<!-- Genel Alışveriş ve Diğer Kategoriler -->
<div id="oz-genel" class="ozellik-kutusu kategori-ozellik" style="display:none;">
    <h3>Ürün Özellikleri</h3>
    <div class="form-satir">
        <div class="form-sutun">
            <label>Marka</label>
            <input type="text" name="oz[Marka]" value="<?php echo oz_deger($mevcut_oz, 'Marka'); ?>" placeholder="Örn: Bosch / IKEA">
        </div>
        <div class="form-sutun">
            <label>Model / Tür</label>
            <input type="text" name="oz[Model / Tür]" value="<?php echo oz_deger($mevcut_oz, 'Model / Tür'); ?>" placeholder="Örn: Standart">
        </div>
    </div>
    <div class="form-satir">
        <div class="form-sutun">
            <label>Renk</label>
            <input type="text" name="oz[Renk]" value="<?php echo oz_deger($mevcut_oz, 'Renk'); ?>" placeholder="Örn: Siyah">
        </div>
        <div class="form-sutun">
            <label>Alım Yılı</label>
            <input type="number" name="oz[Alım Yılı]" min="1980" max="2030" value="<?php echo oz_deger($mevcut_oz, 'Alım Yılı'); ?>" placeholder="Örn: 2024">
        </div>
    </div>
    <div class="checkbox-baslik">Ek Özellikler (Olanları İşaretleyin)</div>
    <div class="checkbox-grup">
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Garantili]" value="Yok">
            <input type="checkbox" name="oz[Garantili]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Garantili'); ?>>
            Garantili
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Faturalı]" value="Yok">
            <input type="checkbox" name="oz[Faturalı]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Faturalı'); ?>>
            Faturalı
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Kutulu]" value="Yok">
            <input type="checkbox" name="oz[Kutulu]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Kutulu'); ?>>
            Kutulu
        </label>
        <label class="checkbox-etiket">
            <input type="hidden" name="oz[Takas Olur]" value="Yok">
            <input type="checkbox" name="oz[Takas Olur]" value="Var" <?php echo oz_isaretli($mevcut_oz, 'Takas Olur'); ?>>
            Takas Olur
        </label>
    </div>
</div>

<script>
// Seçili kategoriye göre ilgili kutuları aç
function ozellikleriGoster() {
    var secim = document.getElementById("kategori_sec");
    var ipucu = document.getElementById("oz-ipucu");
    var bloklar = document.querySelectorAll(".kategori-ozellik");

    for (var i = 0; i < bloklar.length; i++) {
        bloklar[i].style.display = "none";
        var alanlar = bloklar[i].querySelectorAll("input, select");
        for (var j = 0; j < alanlar.length; j++) {
            alanlar[j].disabled = true;
        }
    }

    if (!secim || secim.value === "") {
        ipucu.style.display = "block";
        return;
    }

    ipucu.style.display = "none";
    var ad = secim.options[secim.selectedIndex].text.toLocaleLowerCase("tr-TR");
    var hedefId = "oz-genel";

    if (ad.indexOf("vas") !== -1) {
        hedefId = "oz-vasita";
    } else if (ad.indexOf("emlak") !== -1) {
        hedefId = "oz-emlak";
    } else if (ad.indexOf("elektronik") !== -1) {
        hedefId = "oz-elektronik";
    } else if (ad.indexOf("mobilya") !== -1 || ad.indexOf("ev &") !== -1) {
        hedefId = "oz-ev";
    } else if (ad.indexOf("giyim") !== -1) {
        hedefId = "oz-giyim";
    }

    var hedef = document.getElementById(hedefId);
    if (hedef) {
        hedef.style.display = "block";
        var aktifAlanlar = hedef.querySelectorAll("input, select");
        for (var k = 0; k < aktifAlanlar.length; k++) {
            aktifAlanlar[k].disabled = false;
        }
    }
}

document.getElementById("kategori_sec").addEventListener("change", ozellikleriGoster);
ozellikleriGoster();
</script>
