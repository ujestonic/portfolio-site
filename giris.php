<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';

$pdo = db_connect();
$mesaj = $_GET['mesaj'] ?? '';
$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $sifre = $_POST['sifre'] ?? '';

    if (!$email || !$sifre) {
        $hata = 'E-posta ve şifre gereklidir.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM kullanicilar WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($sifre, $user['sifre'])) {
            $_SESSION['user'] = $user;
            if ($user['rol'] === 'musteri') {
                redirect('panel-musteri.php');
            } elseif ($user['rol'] === 'personel') {
                redirect('panel-personel.php');
            } else {
                redirect('admin-panel.php');
            }
        } else {
            $hata = 'Bilgiler eşleşmiyor. Lütfen kontrol edin.';
        }
    }
}
?>
<div class="glass-card">
    <h2>Giriş Yap</h2>
    <?php if ($mesaj): ?><div class="alert"><?php echo e($mesaj); ?></div><?php endif; ?>
    <?php if ($hata): ?><div class="alert danger"><?php echo e($hata); ?></div><?php endif; ?>
    <form method="post" autocomplete="off">
        <label>E-posta</label>
        <input type="email" name="email" required value="<?php echo e($_POST['email'] ?? ''); ?>">
        <label>Şifre</label>
        <input type="password" name="sifre" required>
        <button class="btn" type="submit" style="margin-top:14px;">Giriş Yap</button>
    </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
