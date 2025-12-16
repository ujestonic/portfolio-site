<?php
require_once __DIR__ . '/functions.php';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EkipBul</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <div class="container navbar">
        <div><strong>EkipBul</strong> | Temizlik Pazaryeri</div>
        <div class="nav-links">
            <a href="index.php">Ana Sayfa</a>
            <?php if ($user): ?>
                <?php if ($user['rol'] === 'musteri'): ?>
                    <a href="customer_dashboard.php">Müşteri Paneli</a>
                <?php elseif ($user['rol'] === 'personel'): ?>
                    <a href="personel_dashboard.php">Personel Paneli</a>
                <?php elseif ($user['rol'] === 'admin'): ?>
                    <a href="admin_dashboard.php">Yönetici Paneli</a>
                <?php endif; ?>
                <form action="logout.php" method="post" style="margin:0;">
                    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                    <button class="btn linkish" type="submit">Çıkış</button>
                </form>
            <?php else: ?>
                <a href="login.php">Giriş</a>
                <a href="register.php">Kayıt Ol</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<div class="container">
<?php if ($flash = get_flash()): ?>
    <div class="alert <?php echo $flash['type'] === 'success' ? 'success' : 'error'; ?>"><?php echo e($flash['message']); ?></div>
<?php endif; ?>
