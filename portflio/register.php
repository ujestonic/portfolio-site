<?php
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Geçersiz CSRF token.');
    } else {
        $name = trim($_POST['ad_soyad'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['parola'] ?? '';
        $role = $_POST['rol'] ?? 'musteri';
        $phone = trim($_POST['telefon'] ?? '');

        if ($name && $email && $password && in_array($role, ['musteri', 'personel'], true)) {
            if (find_user_by_email($email)) {
                set_flash('error', 'Bu e-posta zaten kayıtlı.');
            } else {
                $ok = register_user($name, $email, $password, $role, $phone ?: null);
                if ($ok) {
                    $msg = $role === 'personel' ? 'Başvuru alındı, yönetici onayından sonra erişebileceksiniz.' : 'Kayıt tamamlandı, giriş yapabilirsiniz.';
                    set_flash('success', $msg);
                    header('Location: login.php');
                    exit;
                }
                set_flash('error', 'Kayıt sırasında hata oluştu.');
            }
        } else {
            set_flash('error', 'Lütfen tüm alanları doldurun.');
        }
    }
}
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<div class="card">
    <h2>Kayıt Ol</h2>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
        <div class="flex">
            <div>
                <label for="ad_soyad">Ad Soyad</label>
                <input type="text" id="ad_soyad" name="ad_soyad" required>
            </div>
            <div>
                <label for="telefon">Telefon</label>
                <input type="text" id="telefon" name="telefon" placeholder="05xx...">
            </div>
        </div>
        <label for="email">E-posta</label>
        <input type="email" id="email" name="email" required>

        <label for="parola">Şifre</label>
        <input type="password" id="parola" name="parola" required>

        <label for="rol">Rol</label>
        <select name="rol" id="rol">
            <option value="musteri">Müşteri</option>
            <option value="personel">Personel</option>
        </select>

        <button class="btn" type="submit">Kaydı Tamamla</button>
    </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
