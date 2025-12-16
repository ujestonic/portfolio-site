<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';
require_role('personel');

$pdo = db_connect();
$user = current_user();
$mesaj = '';
$hata = '';

if ($user['personel_onay_durumu'] !== 'onaylandi') {
    echo '<div class="glass-card"><h2>Onay Bekleniyor</h2><p>Hesabınız henüz doğrulanmadı. Yönetici onayının ardından iş havuzunu görebileceksiniz.</p></div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $islem = $_POST['islem'] ?? '';
    $siparisId = (int)($_POST['siparis_id'] ?? 0);

    if ($islem === 'al') {
        $guncelle = $pdo->prepare('UPDATE siparisler SET personel_id = ?, durum = "Atandı" WHERE id = ? AND personel_id IS NULL');
        $guncelle->execute([$user['id'], $siparisId]);
        $mesaj = 'İş size atandı.';
    }

    if ($islem === 'tamamla') {
        $guncelle = $pdo->prepare('UPDATE siparisler SET durum = "Tamamlandı" WHERE id = ? AND personel_id = ?');
        $guncelle->execute([$siparisId, $user['id']]);
        $mesaj = 'Sipariş tamamlandı olarak işaretlendi.';
    }
}

$puanStmt = $pdo->prepare('SELECT AVG(puan) as ortalama, COUNT(*) as toplam FROM yorumlar WHERE personel_id = ?');
$puanStmt->execute([$user['id']]);
$puan = $puanStmt->fetch();

$isHavuzu = $pdo->query('SELECT * FROM siparisler WHERE durum = "Bekliyor" AND personel_id IS NULL ORDER BY created_at DESC')->fetchAll();
$atanan = $pdo->prepare('SELECT * FROM siparisler WHERE personel_id = ? ORDER BY created_at DESC');
$atanan->execute([$user['id']]);
$atananIsler = $atanan->fetchAll();
?>
<div class="glass-card">
    <h2>Merhaba <?php echo e($user['ad_soyad']); ?> 👋</h2>
    <p style="color:#475569;">Onaylı personel paneli. İş havuzundan iş alabilir ve tamamlayabilirsiniz.</p>
    <div style="margin-top:12px; font-weight:700;">Puan Ortalaması: <?php echo $puan['toplam'] ? render_stars((float)$puan['ortalama']) : 'Henüz puan yok'; ?></div>
</div>

<?php if ($mesaj): ?><div class="alert"><?php echo e($mesaj); ?></div><?php endif; ?>
<?php if ($hata): ?><div class="alert danger"><?php echo e($hata); ?></div><?php endif; ?>

<section class="glass-card" style="margin-top:16px;">
    <h3>Açık İşler (İş Havuzu)</h3>
    <?php if (!$isHavuzu): ?>
        <p>Şu an açık iş bulunmuyor.</p>
    <?php else: ?>
        <?php foreach ($isHavuzu as $is): ?>
            <div style="border:1px solid #e2e8f0; padding:12px; border-radius:14px; margin-bottom:10px; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <strong><?php echo e($is['siparis_tipi']); ?></strong>
                    <p style="color:#475569;">Fiyat: <?php echo e($is['fiyat']); ?> ₺</p>
                </div>
                <form method="post">
                    <input type="hidden" name="siparis_id" value="<?php echo e($is['id']); ?>">
                    <button class="btn" name="islem" value="al">İşi Al</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<section class="glass-card" style="margin-top:16px;">
    <h3>Atanan İşlerim</h3>
    <?php if (!$atananIsler): ?>
        <p>Henüz size atanmış iş yok.</p>
    <?php else: ?>
        <?php foreach ($atananIsler as $is): ?>
            <div style="border:1px solid #e2e8f0; padding:12px; border-radius:14px; margin-bottom:10px; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <strong><?php echo e($is['siparis_tipi']); ?></strong>
                    <p style="color:#475569;">Durum: <?php echo e($is['durum']); ?> | Fiyat: <?php echo e($is['fiyat']); ?> ₺</p>
                </div>
                <?php if ($is['durum'] !== 'Tamamlandı'): ?>
                <form method="post">
                    <input type="hidden" name="siparis_id" value="<?php echo e($is['id']); ?>">
                    <button class="btn" name="islem" value="tamamla">Tamamlandı</button>
                </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
