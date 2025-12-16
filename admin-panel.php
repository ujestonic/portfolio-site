<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';
require_role('admin');

$pdo = db_connect();
$mesaj = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['siparis_guncelle'])) {
        $siparisId = (int)$_POST['siparis_id'];
        $durum = $_POST['durum'];
        $guncelle = $pdo->prepare('UPDATE siparisler SET durum = ? WHERE id = ?');
        $guncelle->execute([$durum, $siparisId]);
        $mesaj = 'Sipariş durumu güncellendi.';
    }

    if (isset($_POST['personel_onay'])) {
        $kullaniciId = (int)$_POST['kullanici_id'];
        $yeniDurum = $_POST['personel_onay'];
        $onay = $pdo->prepare('UPDATE kullanicilar SET personel_onay_durumu = ? WHERE id = ?');
        $onay->execute([$yeniDurum, $kullaniciId]);
        $mesaj = 'Personel durumu güncellendi.';
    }
}

$siparisler = $pdo->query('SELECT s.*, m.ad_soyad as musteri_ad, p.ad_soyad as personel_ad FROM siparisler s
    LEFT JOIN kullanicilar m ON m.id = s.musteri_id
    LEFT JOIN kullanicilar p ON p.id = s.personel_id
    ORDER BY s.created_at DESC')->fetchAll();

$personeller = $pdo->query("SELECT * FROM kullanicilar WHERE rol = 'personel' ORDER BY created_at DESC")->fetchAll();
?>
<div class="glass-card">
    <h2>Admin Paneli</h2>
    <p style="color:#475569;">Siparişleri yönetin, durumları güncelleyin ve personel onaylarını yönetin.</p>
</div>
<?php if ($mesaj): ?><div class="alert"><?php echo e($mesaj); ?></div><?php endif; ?>

<section class="glass-card" style="margin-top:16px;">
    <h3>Tüm Siparişler</h3>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Müşteri</th><th>Personel</th><th>Tip</th><th>Durum</th><th>Fiyat</th><th>Aylık?</th><th>İşlem</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($siparisler as $siparis): ?>
                <tr>
                    <td><?php echo e($siparis['id']); ?></td>
                    <td><?php echo e($siparis['musteri_ad']); ?></td>
                    <td><?php echo e($siparis['personel_ad'] ?? 'Atanmadı'); ?></td>
                    <td><?php echo e($siparis['siparis_tipi']); ?></td>
                    <td><?php echo e($siparis['durum']); ?></td>
                    <td><?php echo e($siparis['fiyat']); ?> ₺</td>
                    <td><?php echo $siparis['is_aylik'] ? 'Aylık Paket' : '-'; ?></td>
                    <td>
                        <form method="post" style="display:flex; gap:6px; align-items:center;">
                            <input type="hidden" name="siparis_id" value="<?php echo e($siparis['id']); ?>">
                            <select name="durum">
                                <option <?php if($siparis['durum']==='Bekliyor') echo 'selected'; ?>>Bekliyor</option>
                                <option <?php if($siparis['durum']==='Atandı') echo 'selected'; ?>>Atandı</option>
                                <option <?php if($siparis['durum']==='Tamamlandı') echo 'selected'; ?>>Tamamlandı</option>
                            </select>
                            <button class="btn" name="siparis_guncelle" value="1">Kaydet</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="glass-card" style="margin-top:16px;">
    <h3>Personel Onayları</h3>
    <div style="overflow-x:auto;">
        <table>
            <thead><tr><th>Ad Soyad</th><th>E-posta</th><th>Durum</th><th>İşlem</th></tr></thead>
            <tbody>
            <?php foreach ($personeller as $p): ?>
                <tr>
                    <td><?php echo e($p['ad_soyad']); ?></td>
                    <td><?php echo e($p['email']); ?></td>
                    <td><?php echo e($p['personel_onay_durumu'] ?? 'bekliyor'); ?></td>
                    <td>
                        <form method="post" style="display:flex; gap:6px; align-items:center;">
                            <input type="hidden" name="kullanici_id" value="<?php echo e($p['id']); ?>">
                            <select name="personel_onay">
                                <option value="bekliyor" <?php if(($p['personel_onay_durumu'] ?? '')==='bekliyor') echo 'selected'; ?>>Bekliyor</option>
                                <option value="onaylandi" <?php if(($p['personel_onay_durumu'] ?? '')==='onaylandi') echo 'selected'; ?>>Onayla</option>
                                <option value="reddedildi" <?php if(($p['personel_onay_durumu'] ?? '')==='reddedildi') echo 'selected'; ?>>Reddet</option>
                            </select>
                            <button class="btn" value="1">Güncelle</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
