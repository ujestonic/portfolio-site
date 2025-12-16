<?php
require_once __DIR__ . '/includes/auth.php';
require_role('admin');
$conn = get_db_connection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Geçersiz CSRF token.');
        header('Location: admin_dashboard.php');
        exit;
    }
    $action = $_POST['action'] ?? '';

    if ($action === 'approve_personel') {
        $personelId = (int)($_POST['personel_id'] ?? 0);
        $stmt = $conn->prepare('UPDATE users SET personel_onay_durumu = "onayli" WHERE id = ? AND rol = "personel"');
        $stmt->bind_param('i', $personelId);
        $stmt->execute();
        $stmt->close();
        set_flash('success', 'Personel onaylandı.');
    }

    if ($action === 'assign_job') {
        $orderId = (int)($_POST['order_id'] ?? 0);
        $personelId = (int)($_POST['personel_id'] ?? 0);
        $stmt = $conn->prepare('UPDATE orders SET assigned_personel_id = ?, status = "atandi" WHERE id = ?');
        $stmt->bind_param('ii', $personelId, $orderId);
        $stmt->execute();
        $stmt->close();
        set_flash('success', 'İş ataması güncellendi.');
    }

    if ($action === 'update_status') {
        $orderId = (int)($_POST['order_id'] ?? 0);
        $status = $_POST['status'] ?? 'bekliyor';
        if (in_array($status, ['bekliyor', 'atandi', 'tamamlandi'], true)) {
            $stmt = $conn->prepare('UPDATE orders SET status = ? WHERE id = ?');
            $stmt->bind_param('si', $status, $orderId);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Durum güncellendi.');
        }
    }

    header('Location: admin_dashboard.php');
    exit;
}

$pendingStmt = $conn->prepare('SELECT id, ad_soyad, email, telefon FROM users WHERE rol = "personel" AND personel_onay_durumu = "bekliyor"');
$pendingStmt->execute();
$pending = $pendingStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$pendingStmt->close();

$staffStmt = $conn->prepare('SELECT id, ad_soyad FROM users WHERE rol = "personel" AND personel_onay_durumu = "onayli"');
$staffStmt->execute();
$staff = $staffStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$staffStmt->close();

$orderStmt = $conn->prepare('SELECT o.*, m.ad_soyad as musteri_ad, p.ad_soyad as personel_ad FROM orders o JOIN users m ON o.customer_id = m.id LEFT JOIN users p ON o.assigned_personel_id = p.id ORDER BY o.created_at DESC');
$orderStmt->execute();
$orders = $orderStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$orderStmt->close();
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<div class="card">
    <h2>Yönetici Paneli</h2>
    <p>İşlem özetleri, personel onayları ve sipariş yönetimi.</p>
</div>
<div class="card">
    <h3>Onay Bekleyen Personeller</h3>
    <?php if (!$pending): ?>
        <p>Tüm personeller güncel.</p>
    <?php endif; ?>
    <?php foreach ($pending as $p): ?>
        <div class="flex" style="align-items:center;">
            <div>
                <strong><?php echo e($p['ad_soyad']); ?></strong> - <?php echo e($p['email']); ?> | <?php echo e($p['telefon']); ?>
            </div>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                <input type="hidden" name="action" value="approve_personel">
                <input type="hidden" name="personel_id" value="<?php echo e($p['id']); ?>">
                <button class="btn" type="submit">Onayla</button>
            </form>
        </div>
    <?php endforeach; ?>
</div>
<div class="card">
    <h3>Sipariş Yönetimi</h3>
    <table class="table">
        <tr>
            <th>ID</th>
            <th>Müşteri</th>
            <th>Tür</th>
            <th>Durum</th>
            <th>Adres</th>
            <th>Atanan</th>
            <th>İşlem</th>
        </tr>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td>#<?php echo e($order['id']); ?></td>
                <td><?php echo e($order['musteri_ad']); ?></td>
                <td><?php echo e($order['order_type']); ?></td>
                <td>
                    <form method="post" style="display:flex; gap:6px;">
                        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="order_id" value="<?php echo e($order['id']); ?>">
                        <select name="status">
                            <option value="bekliyor" <?php echo $order['status']==='bekliyor'?'selected':''; ?>>Bekliyor</option>
                            <option value="atandi" <?php echo $order['status']==='atandi'?'selected':''; ?>>Atandı</option>
                            <option value="tamamlandi" <?php echo $order['status']==='tamamlandi'?'selected':''; ?>>Tamamlandı</option>
                        </select>
                        <button class="btn secondary" type="submit">Güncelle</button>
                    </form>
                </td>
                <td><?php echo e($order['adres']); ?></td>
                <td><?php echo e($order['personel_ad'] ?? 'Atanmadı'); ?></td>
                <td>
                    <form method="post" style="display:flex; gap:6px;">
                        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                        <input type="hidden" name="action" value="assign_job">
                        <input type="hidden" name="order_id" value="<?php echo e($order['id']); ?>">
                        <select name="personel_id">
                            <?php foreach ($staff as $s): ?>
                                <option value="<?php echo e($s['id']); ?>" <?php echo $order['assigned_personel_id']==$s['id']?'selected':''; ?>><?php echo e($s['ad_soyad']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn" type="submit">Ata</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
