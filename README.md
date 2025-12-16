# Temizlik Hizmetleri Pazaryeri (PHP)

Tamamen Türkçe arayüze sahip, framework'süz PHP ile geliştirilmiş çok sayfalı temizlik hizmetleri pazaryeri. Müşteri, personel ve admin rollerini destekler; aylık paket planlama, sipariş durum takibi, yorumlama ve personel onay akışlarını içerir.

## Kurulum
1. `database.sql` dosyasını MySQL sunucunuza uygulayın: `mysql -u root -p < database.sql`
2. `includes/config.php` dosyasındaki veritabanı bağlantı bilgilerini kendi ortamınıza göre güncelleyin.
3. PHP yerleşik sunucusunu proje kök dizininde çalıştırın: `php -S localhost:8000` ve tarayıcıdan `http://localhost:8000` adresine gidin.

## Örnek Giriş Bilgileri
- **Admin:** `admin@site.com` / `Admin123!`
- **Müşteri:** `musteri@site.com` / `Musteri123!`
- **Onaylı Personel:** `personel@site.com` / `Personel123!`

## Sayfa Yapısı
- `index.php`: Ana sayfa, paketler ve fiyat hesaplayıcı.
- `kayit.php` & `giris.php`: Kullanıcı kaydı ve oturumu.
- `panel-musteri.php`: Aktif siparişler, zaman çizelgesi ve yorum ekleme.
- `panel-personel.php`: Personel onay kontrolü, iş havuzu ve tamamlanan işler.
- `aylik-paket-planla.php`: Giriş yapmış müşteriler için 4 haftalık planlama formu.
- `admin-panel.php`: Sipariş durum yönetimi ve personel onayları.

Tüm sayfalar responsive glassmorphism tasarımına sahiptir ve PHP session + PDO ile güvenli oturum yönetimi kullanır.
