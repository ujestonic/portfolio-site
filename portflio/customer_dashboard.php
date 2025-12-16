<?php
require_once __DIR__ . '/includes/auth.php';
require_role('musteri');
$conn = get_db_connection();
$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Geçersiz CSRF token.');
        header('Location: customer_dashboard.php');
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'create_single') {
        $service = trim($_POST['hizmet'] ?? '');
        $room = (int)($_POST['oda_sayisi'] ?? 0);
        $time = trim($_POST['randevu_zamani'] ?? '');
        $time = $time ? str_replace('T', ' ', $time) : '';
        $address = trim($_POST['adres'] ?? '');
        $contact = trim($_POST['iletisim'] ?? '');
        $phone = trim($_POST['telefon'] ?? '');
        $pet = isset($_POST['evcil']) ? 1 : 0;

        if ($service && $room > 0 && $time && $address) {
            $stmt = $conn->prepare('INSERT INTO orders (customer_id, order_type, hizmet, oda_sayisi, randevu_zamani, adres, status, iletisim_kisi, iletisim_telefon, pet_var_mi) VALUES (?,?,?,?,?,?,?,?,?,?)');
            $status = 'bekliyor';
            $stmt->bind_param('ississsssi', $user['id'], $orderType, $service, $room, $time, $address, $status, $contact, $phone, $pet);
            $orderType = 'single';
            if ($stmt->execute()) {
                set_flash('success', 'Tek seferlik randevunuz oluşturuldu.');
            } else {
                set_flash('error', 'Kayıt sırasında hata oluştu.');
            }
            $stmt->close();
        } else {
            set_flash('error', 'Lütfen tüm zorunlu alanları doldurun.');
        }
    }

    if ($action === 'create_monthly') {
        $package = trim($_POST['paket'] ?? 'Aylık Paket');
        $address = trim($_POST['adres'] ?? '');
        $contact = trim($_POST['iletisim'] ?? '');
        $phone = trim($_POST['telefon'] ?? '');
        $pet = isset($_POST['evcil']) ? 1 : 0;
        $dates = [];
        for ($i = 1; $i <= 4; $i++) {
            $dates[$i] = trim($_POST['tarih' . $i] ?? '');
            $dates[$i] = $dates[$i] ? str_replace('T', ' ', $dates[$i]) : '';
        }

        if ($address && $contact && $phone && $dates[1] && $dates[2] && $dates[3] && $dates[4]) {
            $stmt = $conn->prepare('INSERT INTO orders (customer_id, order_type, status, paket_adi, monthly_date1, monthly_date2, monthly_date3, monthly_date4, adres, iletisim_kisi, iletisim_telefon, pet_var_mi) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
            $status = 'bekliyor';
            $orderType = 'monthly';
            $stmt->bind_param('issssssssssi', $user['id'], $orderType, $status, $package, $dates[1], $dates[2], $dates[3], $dates[4], $address, $contact, $phone, $pet);
            if ($stmt->execute()) {
                set_flash('success', 'Talebiniz alınmıştır. Müşteri hizmetleri sizinle iletişime geçecektir.');
            } else {
                set_flash('error', 'Paket talebi kaydedilemedi.');
            }
            $stmt->close();
        } else {
            set_flash('error', 'Lütfen paket için tüm tarih ve iletişim alanlarını doldurun.');
        }
    }

    if ($action === 'add_review') {
        $orderId = (int)($_POST['order_id'] ?? 0);
        $rating = (int)($_POST['puan'] ?? 0);
        $comment = trim($_POST['yorum'] ?? '');
        if ($orderId && $rating >= 1 && $rating <= 5) {
            $stmt = $conn->prepare('SELECT id, assigned_personel_id FROM orders WHERE id = ? AND customer_id = ? AND status = "tamamlandi"');
            $stmt->bind_param('ii', $orderId, $user['id']);
            $stmt->execute();
            $res = $stmt->get_result();
            $order = $res->fetch_assoc();
            $stmt->close();
            if ($order) {
                $personelId = $order['assigned_personel_id'];
                $stmt = $conn->prepare('INSERT INTO reviews (order_id, musteri_id, personel_id, puan, yorum) VALUES (?,?,?,?,?)');
                $stmt->bind_param('iiiis', $orderId, $user['id'], $personelId, $rating, $comment);
                $stmt->execute();
                $stmt->close();
                set_flash('success', 'Değerlendirme kaydedildi.');
            } else {
                set_flash('error', 'Sadece tamamlanan işler için değerlendirme ekleyebilirsiniz.');
            }
        } else {
            set_flash('error', 'Puan 1-5 arasında olmalıdır.');
        }
    }

    header('Location: customer_dashboard.php');
    exit;
}

$stmt = $conn->prepare('SELECT o.*, u.ad_soyad AS personel_ad FROM orders o LEFT JOIN users u ON o.assigned_personel_id = u.id WHERE o.customer_id = ? ORDER BY o.created_at DESC');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$stmt = $conn->prepare('SELECT order_id FROM reviews WHERE musteri_id = ?');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$reviewed = array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'order_id');
$stmt->close();
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<div class="card">
    <h2>Merhaba <?php echo e($user['ad_soyad']); ?> 👋</h2>
    <p>Randevularınızı yönetin, aylık paket oluşturun ve tamamlanan işler için değerlendirme ekleyin.</p>
</div>
<div class="flex">
    <div class="card" style="flex:2;">
        <h3>Tek Seferlik Rezervasyon</h3>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
            <input type="hidden" name="action" value="create_single">
            <label for="hizmet">Hizmet Türü</label>
            <select name="hizmet" id="hizmet" required>
                <option value="Genel Temizlik">Genel Temizlik</option>
                <option value="Ofis Temizliği">Ofis Temizliği</option>
                <option value="Taşınma Sonrası">Taşınma Sonrası</option>
            </select>
            <label for="oda_sayisi">Oda Sayısı</label>
            <input type="number" min="1" id="oda_sayisi" name="oda_sayisi" required>
            <label for="randevu_zamani">Tarih & Saat</label>
            <input type="datetime-local" id="randevu_zamani" name="randevu_zamani" required>
            <label for="adres">Adres</label>
            <textarea id="adres" name="adres" required></textarea>
            <label for="iletisim">İrtibat Kişisi</label>
            <input type="text" id="iletisim" name="iletisim" required>
            <label for="telefon">Telefon</label>
            <input type="text" id="telefon" name="telefon" required>
            <label><input type="checkbox" name="evcil"> Evcil hayvan mevcut</label>
            <button class="btn" type="submit">Rezervasyon Oluştur</button>
        </form>
    </div>
    <div class="card" style="flex:1;">
        <h3>Aylık Paket Talebi</h3>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
            <input type="hidden" name="action" value="create_monthly">
            <label for="paket">Paket</label>
            <select id="paket" name="paket">
                <option value="Aylık Standart">Aylık Standart (4 ziyaret)</option>
                <option value="Aylık Premium">Aylık Premium (4 detaylı ziyaret)</option>
            </select>
            <?php for ($i = 1; $i <= 4; $i++): ?>
                <label for="tarih<?php echo $i; ?>"><?php echo $i; ?>. Hafta Tarih & Saat</label>
                <input type="datetime-local" id="tarih<?php echo $i; ?>" name="tarih<?php echo $i; ?>" required>
            <?php endfor; ?>
            <label for="adres">Adres</label>
            <textarea id="adres" name="adres" required></textarea>
            <label for="iletisim">İrtibat Kişisi</label>
            <input type="text" id="iletisim" name="iletisim" required>
            <label for="telefon">Telefon</label>
            <input type="text" id="telefon" name="telefon" required>
            <label><input type="checkbox" name="evcil"> Evcil hayvan mevcut</label>
            <button class="btn secondary" type="submit">Aylık Paketi İste</button>
        </form>
        <p class="badge" style="margin-top:8px;">Talebiniz alınır alınmaz sizi arayacağız.</p>
    </div>
</div>
<div class="card">
    <h3>Randevularım</h3>
    <table class="table">
        <tr>
            <th>ID</th>
            <th>Tür</th>
            <th>Durum</th>
            <th>Zaman</th>
            <th>Adres</th>
            <th>Personel</th>
            <th>İşlem</th>
        </tr>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td>#<?php echo e($order['id']); ?></td>
                <td><?php echo e($order['order_type']); ?></td>
                <td><span class="status <?php echo e($order['status']); ?>"><?php echo e($order['status']); ?></span></td>
                <td>
                    <?php if ($order['order_type'] === 'single'): ?>
                        <?php echo e($order['randevu_zamani']); ?>
                    <?php else: ?>
                        <div class="timeline">
                            <div class="timeline-item">1: <?php echo e($order['monthly_date1']); ?></div>
                            <div class="timeline-item">2: <?php echo e($order['monthly_date2']); ?></div>
                            <div class="timeline-item">3: <?php echo e($order['monthly_date3']); ?></div>
                            <div class="timeline-item">4: <?php echo e($order['monthly_date4']); ?></div>
                        </div>
                    <?php endif; ?>
                </td>
                <td><?php echo nl2br(e($order['adres'])); ?></td>
                <td><?php echo e($order['personel_ad'] ?? 'TBA'); ?></td>
                <td>
                    <?php if ($order['status'] === 'tamamlandi' && !in_array($order['id'], $reviewed, true)): ?>
                        <form method="post">
                            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                            <input type="hidden" name="action" value="add_review">
                            <input type="hidden" name="order_id" value="<?php echo e($order['id']); ?>">
                            <label>Puan (1-5)</label>
                            <input type="number" min="1" max="5" name="puan" required>
                            <label>Yorum</label>
                            <textarea name="yorum" placeholder="Deneyiminizi paylaşın"></textarea>
                            <button class="btn" type="submit">Gönder</button>
                        </form>
                    <?php elseif (in_array($order['id'], $reviewed, true)): ?>
                        <span class="badge">Değerlendirildi</span>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
