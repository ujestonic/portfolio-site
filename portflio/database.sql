CREATE DATABASE IF NOT EXISTS ekipbul CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ekipbul;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_soyad VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    parola VARCHAR(255) NOT NULL,
    rol ENUM('musteri','personel','admin') NOT NULL,
    telefon VARCHAR(50),
    personel_onay_durumu ENUM('bekliyor','onayli','reddedildi') DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    assigned_personel_id INT DEFAULT NULL,
    order_type ENUM('single','monthly') NOT NULL,
    hizmet VARCHAR(100),
    oda_sayisi INT DEFAULT NULL,
    randevu_zamani DATETIME DEFAULT NULL,
    adres TEXT,
    status ENUM('bekliyor','atandi','tamamlandi') DEFAULT 'bekliyor',
    iletisim_kisi VARCHAR(120),
    iletisim_telefon VARCHAR(50),
    pet_var_mi TINYINT(1) DEFAULT 0,
    paket_adi VARCHAR(120),
    monthly_date1 DATETIME DEFAULT NULL,
    monthly_date2 DATETIME DEFAULT NULL,
    monthly_date3 DATETIME DEFAULT NULL,
    monthly_date4 DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id) REFERENCES users(id),
    CONSTRAINT fk_orders_personel FOREIGN KEY (assigned_personel_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    musteri_id INT NOT NULL,
    personel_id INT DEFAULT NULL,
    puan INT NOT NULL,
    yorum TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reviews_order FOREIGN KEY (order_id) REFERENCES orders(id),
    CONSTRAINT fk_reviews_customer FOREIGN KEY (musteri_id) REFERENCES users(id),
    CONSTRAINT fk_reviews_personel FOREIGN KEY (personel_id) REFERENCES users(id)
) ENGINE=InnoDB;

INSERT INTO users (ad_soyad, email, parola, rol, telefon, personel_onay_durumu) VALUES
('Admin Kullanıcı', 'admin@ekipbul.com', '$2y$12$lSiYrLlBt3qkkHoD8KcP/edj1utPj5U4etmGwolCEqW/N2NsVHY3i', 'admin', '05000000000', 'onayli'),
('Örnek Müşteri', 'musteri@ekipbul.com', '$2y$12$lSiYrLlBt3qkkHoD8KcP/edj1utPj5U4etmGwolCEqW/N2NsVHY3i', 'musteri', '05000000001', 'onayli'),
('Onaylı Personel', 'personel@ekipbul.com', '$2y$12$lSiYrLlBt3qkkHoD8KcP/edj1utPj5U4etmGwolCEqW/N2NsVHY3i', 'personel', '05000000002', 'onayli');

INSERT INTO orders (customer_id, assigned_personel_id, order_type, hizmet, oda_sayisi, randevu_zamani, adres, status, iletisim_kisi, iletisim_telefon, pet_var_mi)
VALUES (2, 3, 'single', 'Genel Temizlik', 3, '2024-09-15 10:00:00', 'İstanbul, Beşiktaş', 'tamamlandi', 'Örnek Müşteri', '05000000001', 0);

INSERT INTO orders (customer_id, order_type, paket_adi, monthly_date1, monthly_date2, monthly_date3, monthly_date4, adres, status, iletisim_kisi, iletisim_telefon, pet_var_mi)
VALUES (2, 'monthly', 'Aylık Standart', '2024-09-18 09:00:00', '2024-09-25 09:00:00', '2024-10-02 09:00:00', '2024-10-09 09:00:00', 'İstanbul, Kadıköy', 'bekliyor', 'Örnek Müşteri', '05000000001', 1);

INSERT INTO reviews (order_id, musteri_id, personel_id, puan, yorum)
VALUES (1, 2, 3, 5, 'Harika temizlik, teşekkürler.');
