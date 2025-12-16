<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';

$pdo = db_connect();
$mesaj = '';
$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adSoyad = trim($_POST['ad_soyad'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $telefon = trim($_POST['telefon'] ?? '');
    $sifre = $_POST['sifre'] ?? '';
    $rol = $_POST['rol'] ?? 'musteri';

    if (!$adSoyad || !$email || !$sifre) {
        $hata = 'Lütfen tüm zorunlu alanları doldurunuz.';
    } elseif (!in_array($rol, ['musteri', 'personel'], true)) {
        $hata = 'Geçersiz kullanıcı tipi.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM kullanicilar WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $hata = 'Bu e-posta adresi zaten kayıtlı.';
        } else {
            $hash = password_hash($sifre, PASSWORD_DEFAULT);
            $personelOnay = $rol === 'personel' ? 'bekliyor' : null;
            $insert = $pdo->prepare('INSERT INTO kullanicilar (ad_soyad, email, telefon, sifre, rol, personel_onay_durumu) VALUES (?, ?, ?, ?, ?, ?)');
            $insert->execute([$adSoyad, $email, $telefon, $hash, $rol, $personelOnay]);
            redirect('giris.php?mesaj=Kaydınız%20başarıyla%20oluşturuldu');
        }
    }
}
?>
<div class="glass-card">
    <h2>Kayıt Ol</h2>
    <?php if ($mesaj): ?><div class="alert"><?php echo e($mesaj); ?></div><?php endif; ?>
    <?php if ($hata): ?><div class="alert danger"><?php echo e($hata); ?></div><?php endif; ?>
    <form method="post" autocomplete="off">
        <label>Ad Soyad</label>
        <input type="text" name="ad_soyad" required value="<?php echo e($_POST['ad_soyad'] ?? ''); ?>">

        <label>E-posta</label>
        <input type="email" name="email" required value="<?php echo e($_POST['email'] ?? ''); ?>">

        <label>Telefon Numarası</label>
        <input type="tel" name="telefon" placeholder="05xx xxx xx xx" value="<?php echo e($_POST['telefon'] ?? ''); ?>">

        <label>Şifre</label>
        <input type="password" name="sifre" required minlength="6">

        <label>Kullanıcı Tipi</label>
        <select name="rol">
            <option value="musteri">Müşteri</option>
            <option value="personel">Personel</option>
        </select>

        <button class="btn" type="submit" style="margin-top:14px;">Kaydı Tamamla</button>
    </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
