<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';
require_role('musteri');

$pdo = db_connect();
$user = current_user();
$mesaj = '';
$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tarihler = $_POST['tarih'] ?? [];
    $saatler = $_POST['saat'] ?? [];
    $evcil = $_POST['evcil'] === 'evet' ? 1 : 0;
    $adSoyad = trim($_POST['iletisim_ad'] ?? $user['ad_soyad']);
    $telefon = trim($_POST['iletisim_tel'] ?? '');
    $sehir = trim($_POST['sehir'] ?? '');
    $ilce = trim($_POST['ilce'] ?? '');
    $mahalle = trim($_POST['mahalle'] ?? '');
    $adres = trim($_POST['adres'] ?? '');

    if (count(array_filter($tarihler)) < 4 || count(array_filter($saatler)) < 4) {
        $hata = 'Lütfen dört farklı tarih ve saat seçiniz.';
    } else {
        $fiyat = 1850;
        $siparis = $pdo->prepare('INSERT INTO siparisler (musteri_id, siparis_tipi, durum, fiyat, is_aylik, iletisim_ad, iletisim_tel) VALUES (?, "Aylık Paket", "Bekliyor", ?, 1, ?, ?)');
        $siparis->execute([$user['id'], $fiyat, $adSoyad, $telefon]);
        $siparisId = $pdo->lastInsertId();

        $detay = $pdo->prepare('INSERT INTO siparis_detay (siparis_id, tarih, saat, sehir, ilce, mahalle, adres, evcil_hayvan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        for ($i = 0; $i < 4; $i++) {
            $detay->execute([
                $siparisId,
                $tarihler[$i] ?? null,
                $saatler[$i] ?? null,
                $sehir,
                $ilce,
                $mahalle,
                $adres,
                $evcil,
            ]);
        }

        $mesaj = 'Talebiniz alınmıştır. Müşteri hizmetleri sizinle iletişime geçecektir.';
    }
}
?>
<div class="glass-card">
    <h2>Aylık Paket Planlama</h2>
    <p style="color:#475569;">4 haftalık temizlik planınızı oluşturun. Tüm alanlar doldurulmalıdır.</p>
</div>
<?php if ($mesaj): ?><div class="alert"><?php echo e($mesaj); ?></div><?php endif; ?>
<?php if ($hata): ?><div class="alert danger"><?php echo e($hata); ?></div><?php endif; ?>

<form method="post" class="glass-card" style="margin-top:16px;">
    <div class="grid grid-2">
        <?php for ($i = 0; $i < 4; $i++): ?>
            <div>
                <label><?php echo $i + 1; ?>. Tarih</label>
                <input type="date" name="tarih[]" required>
                <label>Saat</label>
                <input type="time" name="saat[]" required>
            </div>
        <?php endfor; ?>
    </div>
    <label>Evde evcil hayvan var mı?</label>
    <select name="evcil">
        <option value="hayir">Hayır</option>
        <option value="evet">Evet</option>
    </select>

    <h3>İletişim Bilgileri</h3>
    <label>Ad Soyad</label>
    <input type="text" name="iletisim_ad" value="<?php echo e($user['ad_soyad']); ?>" required>
    <label>Telefon</label>
    <input type="tel" name="iletisim_tel" placeholder="05xx xxx xx xx" required>

    <h3>Adres Bilgileri</h3>
    <label>Şehir</label>
    <input type="text" name="sehir" required>
    <label>İlçe</label>
    <input type="text" name="ilce" required>
    <label>Mahalle</label>
    <input type="text" name="mahalle" required>
    <label>Açık Adres</label>
    <textarea name="adres" rows="2" required></textarea>

    <button class="btn" type="submit" style="margin-top:12px;">Planlamayı Gönder</button>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
