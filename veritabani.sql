CREATE DATABASE IF NOT EXISTS ilan_sitesi
CHARACTER SET utf8mb4
COLLATE utf8mb4_turkish_ci;

USE ilan_sitesi;

CREATE TABLE kullanicilar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_soyad VARCHAR(100) NOT NULL,
    eposta VARCHAR(100) NOT NULL UNIQUE,
    telefon VARCHAR(20) DEFAULT '',
    sehir VARCHAR(60) DEFAULT '',
    sifre VARCHAR(255) NOT NULL,
    rol VARCHAR(20) NOT NULL DEFAULT 'kullanici',
    kayit_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kategoriler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_adi VARCHAR(100) NOT NULL
);

CREATE TABLE ilanlar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_id INT NOT NULL,
    kategori_id INT NOT NULL,
    baslik VARCHAR(150) NOT NULL,
    aciklama TEXT NOT NULL,
    fiyat DECIMAL(12,2) NOT NULL,
    konum VARCHAR(100) NOT NULL,
    durum VARCHAR(30) NOT NULL DEFAULT 'İkinci El',
    ozellikler TEXT,
    resim VARCHAR(255) DEFAULT '',
    ek_resimler TEXT,
    eklenme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id) ON DELETE CASCADE,
    FOREIGN KEY (kategori_id) REFERENCES kategoriler(id)
);

INSERT INTO kategoriler (kategori_adi) VALUES
('Emlak'),
('Vasıta'),
('Elektronik'),
('Ev & Mobilya'),
('Giyim & Aksesuar'),
('Genel Alışveriş');