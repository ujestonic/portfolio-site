<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';
require_role('musteri');

$pdo = db_connect();
$user = current_user();
$mesaj = '';
$hata = '';

// Yorum ekleme
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['yorum_ekle'])) {
    $siparisId = (int)($_POST['siparis_id'] ?? 0);
    $puan = (int)($_POST['puan'] ?? 0);
    $yorum = trim($_POST['yorum'] ?? '');

    $kontrol = $pdo->prepare('SELECT id, personel_id FROM siparisler WHERE id = ? AND musteri_id = ? AND durum = "Tamamlandı"');
    $kontrol->execute([$siparisId, $user['id']]);
    $siparis = $kontrol->fetch();

    $yorumKontrol = $pdo->prepare('SELECT 1 FROM yorumlar WHERE siparis_id = ?');
    $yorumKontrol->execute([$siparisId]);

    if (!$siparis) {
        $hata = 'Geçersiz sipariş veya henüz tamamlanmadı.';
    } elseif ($yorumKontrol->fetch()) {
        $hata = 'Bu sipariş için zaten yorum yapılmış.';
    } elseif ($puan < 1 || $puan > 5) {
        $hata = 'Puan 1 ile 5 arasında olmalıdır.';
    } else {
        $ekle = $pdo->prepare('INSERT INTO yorumlar (siparis_id, musteri_id, personel_id, puan, yorum) VALUES (?, ?, ?, ?, ?)');
        $ekle->execute([$siparisId, $user['id'], $siparis['personel_id'], $puan, $yorum]);
        $mesaj = 'Yorumunuz kaydedildi. Teşekkür ederiz!';
    }
}

$aktifStmt = $pdo->prepare('SELECT * FROM siparisler WHERE musteri_id = ? AND durum IN ("Bekliyor","Atandı") ORDER BY created_at DESC');
$aktifStmt->execute([$user['id']]);
$aktifSiparisler = $aktifStmt->fetchAll();

$gecmisStmt = $pdo->prepare('SELECT s.*, y.puan, y.yorum FROM siparisler s LEFT JOIN yorumlar y ON y.siparis_id = s.id WHERE s.musteri_id = ? AND s.durum = "Tamamlandı" ORDER BY s.created_at DESC');
$gecmisStmt->execute([$user['id']]);
$gecmisSiparisler = $gecmisStmt->fetchAll();
?>
<div class="glass-card">
    <h2>Merhaba <?php echo e($user['ad_soyad']); ?> 👋</h2>
    <p style="color:#475569;">Aktif siparişlerinizi ve geçmiş kayıtları buradan takip edebilirsiniz.</p>
</div>

<?php if ($mesaj): ?><div class="alert"><?php echo e($mesaj); ?></div><?php endif; ?>
<?php if ($hata): ?><div class="alert danger"><?php echo e($hata); ?></div><?php endif; ?>

<section class="glass-card" style="margin-top:16px;">
    <h3>Aktif Siparişler</h3>
    <?php if (!$aktifSiparisler): ?>
        <p>Şu anda aktif siparişiniz bulunmuyor.</p>
    <?php else: ?>
        <?php foreach ($aktifSiparisler as $siparis): ?>
            <div style="border:1px solid #e2e8f0; padding:12px; border-radius:14px; margin-bottom:10px;">
                <strong><?php echo e($siparis['siparis_tipi']); ?></strong> – Durum: <?php echo e($siparis['durum']); ?>
                <div class="timeline" style="margin-top:8px;">
                    <span class="<?php echo status_class('Bekliyor', $siparis['durum']); ?>">Bekliyor</span>
                    <span class="<?php echo status_class('Atandı', $siparis['durum']); ?>">Atandı</span>
                    <span class="<?php echo status_class('Tamamlandı', $siparis['durum']); ?>">Tamamlandı</span>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<section class="glass-card" style="margin-top:16px;">
    <h3>Sipariş Geçmişi & Yorum</h3>
    <?php if (!$gecmisSiparisler): ?>
        <p>Henüz tamamlanan siparişiniz yok.</p>
    <?php else: ?>
        <?php foreach ($gecmisSiparisler as $siparis): ?>
            <div style="border:1px solid #e2e8f0; padding:12px; border-radius:14px; margin-bottom:12px;">
                <div style="display:flex; justify-content:space-between;">
                    <div>
                        <strong><?php echo e($siparis['siparis_tipi']); ?></strong> – <?php echo e($siparis['durum']); ?>
                        <p style="color:#475569;">Fiyat: <?php echo e($siparis['fiyat']); ?> ₺</p>
                    </div>
                    <?php if ($siparis['puan']): ?>
                        <div style="font-size:20px; color:#f59e0b;">Puan: <?php echo render_stars((float)$siparis['puan']); ?></div>
                    <?php endif; ?>
                </div>
                <?php if ($siparis['puan']): ?>
                    <p style="color:#334155;">Yorum: <?php echo e($siparis['yorum']); ?></p>
                <?php else: ?>
                    <form method="post" style="margin-top:8px;">
                        <input type="hidden" name="siparis_id" value="<?php echo e($siparis['id']); ?>">
                        <label>Puan (1-5)</label>
                        <input type="number" name="puan" min="1" max="5" required>
                        <label>Yorumunuz</label>
                        <textarea name="yorum" rows="2" placeholder="Deneyiminizi paylaşın"></textarea>
                        <button class="btn" name="yorum_ekle" value="1" style="margin-top:8px;">Puanla ve Gönder</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
