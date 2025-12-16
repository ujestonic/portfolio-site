<?php
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Geçersiz CSRF token.');
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['parola'] ?? '';
        if ($email && $password && login_user($email, $password)) {
            set_flash('success', 'Giriş başarılı.');
            $role = $_SESSION['user']['rol'];
            if ($role === 'musteri') {
                header('Location: customer_dashboard.php');
            } elseif ($role === 'personel') {
                header('Location: personel_dashboard.php');
            } else {
                header('Location: admin_dashboard.php');
            }
            exit;
        } else {
            set_flash('error', 'E-posta veya şifre hatalı.');
        }
    }
}
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<div class="card">
    <h2>Giriş Yap</h2>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
        <label for="email">E-posta</label>
        <input type="email" id="email" name="email" required>

        <label for="parola">Şifre</label>
        <input type="password" id="parola" name="parola" required>

        <button class="btn" type="submit">Giriş Yap</button>
    </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
