CREATE DATABASE IF NOT EXISTS temizlik_pazaryeri CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE temizlik_pazaryeri;

CREATE TABLE IF NOT EXISTS kullanicilar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_soyad VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    telefon VARCHAR(40) DEFAULT NULL,
    sifre VARCHAR(255) NOT NULL,
    rol ENUM('musteri','personel','admin') NOT NULL DEFAULT 'musteri',
    personel_onay_durumu ENUM('bekliyor','onaylandi','reddedildi') DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS siparisler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    musteri_id INT NOT NULL,
    personel_id INT DEFAULT NULL,
    siparis_tipi VARCHAR(120) NOT NULL,
    durum ENUM('Bekliyor','Atandı','Tamamlandı') NOT NULL DEFAULT 'Bekliyor',
    fiyat DECIMAL(10,2) NOT NULL DEFAULT 0,
    is_aylik TINYINT(1) DEFAULT 0,
    iletisim_ad VARCHAR(160) DEFAULT NULL,
    iletisim_tel VARCHAR(60) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_siparis_musteri FOREIGN KEY (musteri_id) REFERENCES kullanicilar(id),
    CONSTRAINT fk_siparis_personel FOREIGN KEY (personel_id) REFERENCES kullanicilar(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS siparis_detay (
    id INT AUTO_INCREMENT PRIMARY KEY,
    siparis_id INT NOT NULL,
    tarih DATE DEFAULT NULL,
    saat TIME DEFAULT NULL,
    sehir VARCHAR(80) DEFAULT NULL,
    ilce VARCHAR(80) DEFAULT NULL,
    mahalle VARCHAR(120) DEFAULT NULL,
    adres TEXT,
    evcil_hayvan TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_detay_siparis FOREIGN KEY (siparis_id) REFERENCES siparisler(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS yorumlar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    siparis_id INT NOT NULL,
    musteri_id INT NOT NULL,
    personel_id INT DEFAULT NULL,
    puan TINYINT NOT NULL,
    yorum TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_yorum_siparis FOREIGN KEY (siparis_id) REFERENCES siparisler(id),
    CONSTRAINT fk_yorum_musteri FOREIGN KEY (musteri_id) REFERENCES kullanicilar(id)
) ENGINE=InnoDB;

-- Örnek kullanıcılar
INSERT INTO kullanicilar (ad_soyad, email, telefon, sifre, rol, personel_onay_durumu) VALUES
('Admin Kullanıcı', 'admin@site.com', '05000000000', '$2y$12$hgIoaGhi5BwndvuCyPLpzuxXDt6CWTmt8.hHxuE49dHwKvg8mXzKW', 'admin', NULL),
('Deniz Müşteri', 'musteri@site.com', '05001112233', '$2y$12$OgraXDg.Vww6rkTHcV0lxeT4rkFOGqAXXx.hpVeKnLrHM7mhscn66', 'musteri', NULL),
('Elif Personel', 'personel@site.com', '05002223344', '$2y$12$ArHNO9/M8gwZ33eYnBMf4O10Pdv06VmMXc94Y/1c.DGNHYCbtpggG', 'personel', 'onaylandi');

-- Örnek siparişler
INSERT INTO siparisler (musteri_id, personel_id, siparis_tipi, durum, fiyat, is_aylik, iletisim_ad, iletisim_tel) VALUES
(2, NULL, 'Aylık Paket', 'Bekliyor', 1850, 1, 'Deniz Müşteri', '05001112233'),
(2, 3, 'Tek Sefer Temizlik', 'Tamamlandı', 750, 0, 'Deniz Müşteri', '05001112233');

-- Aylık paket için dört tarih
INSERT INTO siparis_detay (siparis_id, tarih, saat, sehir, ilce, mahalle, adres, evcil_hayvan) VALUES
(1, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '10:00', 'İstanbul', 'Kadıköy', 'Moda', 'Örnek Mahalle 1', 0),
(1, DATE_ADD(CURDATE(), INTERVAL 10 DAY), '10:00', 'İstanbul', 'Kadıköy', 'Moda', 'Örnek Mahalle 1', 0),
(1, DATE_ADD(CURDATE(), INTERVAL 17 DAY), '10:00', 'İstanbul', 'Kadıköy', 'Moda', 'Örnek Mahalle 1', 0),
(1, DATE_ADD(CURDATE(), INTERVAL 24 DAY), '10:00', 'İstanbul', 'Kadıköy', 'Moda', 'Örnek Mahalle 1', 0);

-- Tamamlanan siparişe yorum
INSERT INTO yorumlar (siparis_id, musteri_id, personel_id, puan, yorum) VALUES
(2, 2, 3, 5, 'Çok özenli ve dakikti. Teşekkürler.');
