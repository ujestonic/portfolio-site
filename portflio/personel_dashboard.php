<?php
require_once __DIR__ . '/includes/auth.php';
require_role('personel');
$conn = get_db_connection();
$user = current_user();
$refreshStmt = $conn->prepare('SELECT ad_soyad, email, rol, personel_onay_durumu FROM users WHERE id = ? LIMIT 1');
$refreshStmt->bind_param('i', $user['id']);
$refreshStmt->execute();
$fresh = $refreshStmt->get_result()->fetch_assoc();
$refreshStmt->close();
if ($fresh) {
    $_SESSION['user'] = array_merge($user, $fresh);
    $user = $_SESSION['user'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Geçersiz CSRF token.');
        header('Location: personel_dashboard.php');
        exit;
    }
    $action = $_POST['action'] ?? '';

    if ($user['personel_onay_durumu'] !== 'onayli') {
        set_flash('error', 'Onaylanmadan işlem yapamazsınız.');
        header('Location: personel_dashboard.php');
        exit;
    }

    if ($action === 'take_job') {
        $orderId = (int)($_POST['order_id'] ?? 0);
        $stmt = $conn->prepare('UPDATE orders SET assigned_personel_id = ?, status = "atandi" WHERE id = ? AND status = "bekliyor"');
        $stmt->bind_param('ii', $user['id'], $orderId);
        $stmt->execute();
        $stmt->close();
        set_flash('success', 'İş size atandı.');
    }

    if ($action === 'complete_job') {
        $orderId = (int)($_POST['order_id'] ?? 0);
        $stmt = $conn->prepare('UPDATE orders SET status = "tamamlandi" WHERE id = ? AND assigned_personel_id = ?');
        $stmt->bind_param('ii', $orderId, $user['id']);
        $stmt->execute();
        $stmt->close();
        set_flash('success', 'İş tamamlandı olarak işaretlendi.');
    }

    header('Location: personel_dashboard.php');
    exit;
}

$ratingStmt = $conn->prepare('SELECT AVG(puan) as avg_puan, COUNT(*) as toplam FROM reviews WHERE personel_id = ?');
$ratingStmt->bind_param('i', $user['id']);
$ratingStmt->execute();
$rating = $ratingStmt->get_result()->fetch_assoc();
$ratingStmt->close();

$pool = [];
$myJobs = [];
if ($user['personel_onay_durumu'] === 'onayli') {
    $poolStmt = $conn->prepare('SELECT id, order_type, hizmet, randevu_zamani, adres, paket_adi FROM orders WHERE status = "bekliyor" ORDER BY created_at DESC');
    $poolStmt->execute();
    $pool = $poolStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $poolStmt->close();

    $myStmt = $conn->prepare('SELECT * FROM orders WHERE assigned_personel_id = ? ORDER BY created_at DESC');
    $myStmt->bind_param('i', $user['id']);
    $myStmt->execute();
    $myJobs = $myStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $myStmt->close();
}
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<div class="card">
    <h2>Personel Paneli</h2>
    <p>Hoş geldiniz <?php echo e($user['ad_soyad']); ?>. Onay durumu: <strong><?php echo e($user['personel_onay_durumu']); ?></strong></p>
</div>
<?php if ($user['personel_onay_durumu'] !== 'onayli'): ?>
    <div class="card">
        <p>Başvurunuz değerlendirme aşamasında. Onay sonrası iş havuzu ve görevlerinize erişebilirsiniz.</p>
    </div>
<?php else: ?>
    <div class="flex">
        <div class="card" style="flex:1;">
            <h3>Puan Kartı</h3>
            <p>Ortalama Puan: <strong><?php echo number_format((float)($rating['avg_puan'] ?? 0), 2); ?></strong></p>
            <p>Toplam Yorum: <strong><?php echo (int)($rating['toplam'] ?? 0); ?></strong></p>
        </div>
        <div class="card" style="flex:2;">
            <h3>İş Havuzu</h3>
            <?php foreach ($pool as $job): ?>
                <div class="card" style="margin-bottom:12px;">
                    <div class="flex">
                        <div>
                            <div class="badge">#<?php echo e($job['id']); ?> | <?php echo e($job['order_type']); ?></div>
                            <p><?php echo e($job['hizmet'] ?: $job['paket_adi']); ?></p>
                            <p><?php echo e($job['randevu_zamani'] ?: 'Aylık paket'); ?></p>
                            <p><?php echo e($job['adres']); ?></p>
                        </div>
                        <form method="post" style="min-width:180px;">
                            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                            <input type="hidden" name="action" value="take_job">
                            <input type="hidden" name="order_id" value="<?php echo e($job['id']); ?>">
                            <button class="btn" type="submit">İşi Al</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="card">
        <h3>Görevlerim</h3>
        <table class="table">
            <tr>
                <th>ID</th>
                <th>Tür</th>
                <th>Durum</th>
                <th>Zaman</th>
                <th>Adres</th>
                <th>İşlem</th>
            </tr>
            <?php foreach ($myJobs as $job): ?>
                <tr>
                    <td>#<?php echo e($job['id']); ?></td>
                    <td><?php echo e($job['order_type']); ?></td>
                    <td><span class="status <?php echo e($job['status']); ?>"><?php echo e($job['status']); ?></span></td>
                    <td><?php echo e($job['randevu_zamani'] ?: 'Aylık paket'); ?></td>
                    <td><?php echo e($job['adres']); ?></td>
                    <td>
                        <?php if ($job['status'] !== 'tamamlandi'): ?>
                            <form method="post">
                                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                                <input type="hidden" name="action" value="complete_job">
                                <input type="hidden" name="order_id" value="<?php echo e($job['id']); ?>">
                                <button class="btn secondary" type="submit">Tamamla</button>
                            </form>
                        <?php else: ?>
                            <span class="badge">Tamamlandı</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
