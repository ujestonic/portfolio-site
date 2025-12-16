# EkipBul - PHP + MySQL Temizlik Pazaryeri

Kurulum ve kullanım adımlarıyla, müşteri/personel/yönetici panellerini içeren çok sayfalı PHP uygulaması.

## Kurulum
1. PHP 8+ ve MySQL kurulu olduğundan emin olun.
2. Veritabanını oluşturun:
   ```bash
   mysql -u root -p < database.sql
   ```
3. `includes/config.php` içindeki veritabanı erişim bilgilerini kendi ortamınıza göre güncelleyin.
4. Yerel sunucuyu başlatın (proje kök dizininde):
   ```bash
   php -S localhost:8000
   ```
5. Tarayıcıdan `http://localhost:8000` adresine gidin.

## Test Giriş Bilgileri
- Yönetici: `admin@ekipbul.com` / `Password123!`
- Onaylı Personel: `personel@ekipbul.com` / `Password123!`
- Müşteri: `musteri@ekipbul.com` / `Password123!`

## Öne Çıkan Sayfalar
- `index.php`: Genel tanıtım ve yönlendirmeler.
- `login.php`: Rol bazlı giriş.
- `register.php`: Müşteri veya personel kayıt, personelde otomatik "bekliyor" onayı.
- `customer_dashboard.php`: Tek seferlik rezervasyon, aylık paket talebi, tamamlanan işler için değerlendirme.
- `personel_dashboard.php`: Onaylı personeller için iş havuzu, görev listesi ve tamamla aksiyonu.
- `admin_dashboard.php`: Personel onayı, iş atama ve durum güncelleme.

## Tasarım ve Güvenlik
- Türkçe arayüz, mavi/beyaz kurumsal tema, glassmorphism kartlar.
- PHP session tabanlı kimlik doğrulama, `password_hash`/`password_verify` kullanımı.
- Tüm POST isteklerinde CSRF token kontrolü ve sunucu tarafı doğrulama.
- Çıktıların tamamında `htmlspecialchars` ile kaçışlama.

## URL Örnekleri
- Ana sayfa: [http://localhost:8000/index.php](http://localhost:8000/index.php)
- Müşteri Paneli: [http://localhost:8000/customer_dashboard.php](http://localhost:8000/customer_dashboard.php)
- Personel Paneli: [http://localhost:8000/personel_dashboard.php](http://localhost:8000/personel_dashboard.php)
- Yönetici Paneli: [http://localhost:8000/admin_dashboard.php](http://localhost:8000/admin_dashboard.php)
