<?php
// Oturumu başlatır ve gerekli ortak fonksiyonları tanımlar.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * HTML çıkışını XSS'e karşı korumak için kaçışlar.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Basit yönlendirme yardımcı fonksiyonu.
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Kullanıcı oturumda mı?
 */
function is_logged_in(): bool
{
    return isset($_SESSION['user']);
}

/**
 * Oturumdaki kullanıcı bilgisi.
 */
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**
 * Rol kontrolü yapar. Rol boşsa yalnızca giriş kontrolü yapılır.
 */
function require_role(?string $role = null): void
{
    if (!is_logged_in()) {
        redirect('giris.php?mesaj=Giriş%20yapmanız%20gerekiyor');
    }
    if ($role !== null && ($_SESSION['user']['rol'] ?? '') !== $role) {
        redirect('index.php');
    }
}

/**
 * Zaman çizelgesi durum sınıfı belirleme.
 */
function status_class(string $hedefDurum, string $mevcutDurum): string
{
    if ($mevcutDurum === 'Tamamlandı') {
        return 'timeline-step done';
    }

    if ($hedefDurum === 'Bekliyor') {
        return 'timeline-step assigned';
    }

    if ($hedefDurum === 'Atandı' && $mevcutDurum === 'Atandı') {
        return 'timeline-step assigned';
    }

    return 'timeline-step pending';
}

/**
 * Yıldız ikonlarını üretir.
 */
function render_stars(float $puan): string
{
    $rounded = round($puan);
    $output = '';
    for ($i = 1; $i <= 5; $i++) {
        $output .= $i <= $rounded ? '★' : '☆';
    }
    return $output;
}
?>
