<?php
require_once __DIR__ . '/includes/header.php';
?>
<section class="glass-card" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;align-items:center;">
    <div>
        <p style="font-weight:700;color:#1e88e5;letter-spacing:1px;">Profesyonel Temizlik Hizmetleri</p>
        <h1 style="font-size:36px;margin:10px 0 12px;">Eviniz, ofisiniz ve yaşam alanlarınız için güvenilir ekipler</h1>
        <p style="color:#475569;line-height:1.6;">Uber / Armut benzeri pazar yeri mantığıyla çalışan platformumuzda aylık paketler, tek seferlik temizlik ve özel çözümler arasından seçim yapabilirsiniz.</p>
        <div style="margin-top:16px; display:flex; gap:12px; flex-wrap:wrap;">
            <a class="btn" href="kayit.php">Hemen Kayıt Ol</a>
            <a class="btn secondary" href="giris.php">Giriş Yap</a>
        </div>
    </div>
    <div class="glass-card" style="background:linear-gradient(135deg,rgba(33,150,243,0.2),rgba(33,150,243,0.05));">
        <h3>Aylık Temizlik Takvimi</h3>
        <ul style="line-height:1.8;color:#334155;">
            <li>4 farklı tarih ve saat için planlama</li>
            <li>Evcil hayvan seçeneği</li>
            <li>Deneyimli ve onaylı personel</li>
            <li>Online sipariş takibi</li>
        </ul>
        <a class="btn" href="aylik-paket-planla.php">Paketi Planla</a>
    </div>
</section>

<section style="margin-top:32px;">
    <div class="grid grid-3">
        <?php
        $paketler = [
            ['isim' => 'Başlangıç Paketi', 'fiyat' => '1.250 ₺', 'icerik' => '2 oda + banyo, temel temizlik', 'link' => 'aylik-paket-planla.php'],
            ['isim' => 'Standart Paket', 'fiyat' => '1.750 ₺', 'icerik' => '3+1 evler için detaylı temizlik', 'link' => 'aylik-paket-planla.php'],
            ['isim' => 'Premium Paket', 'fiyat' => '2.350 ₺', 'icerik' => 'Cam silme + derinlemesine hijyen', 'link' => 'aylik-paket-planla.php'],
        ];
        foreach ($paketler as $paket): ?>
            <div class="glass-card">
                <h3><?php echo e($paket['isim']); ?></h3>
                <p style="font-size:28px;font-weight:800;color:#1e88e5;"><?php echo e($paket['fiyat']); ?></p>
                <p style="color:#475569;"><?php echo e($paket['icerik']); ?></p>
                <a class="btn" href="<?php echo e($paket['link']); ?>">Paketi Seç</a>
            </div>
        <?php endforeach; ?>
        <div class="glass-card" style="border:1px dashed rgba(30,136,229,0.4);">
            <h3>Kendi Paketini Oluştur</h3>
            <p style="color:#475569;">Saat ve metrekareye göre tahmini fiyat hesaplayın.</p>
            <label>Saat sayısı</label>
            <input type="number" id="saat" min="2" value="3">
            <label>Metrekare</label>
            <input type="number" id="metrekare" min="60" value="90">
            <label>Ekstra talepler</label>
            <select id="ekstra">
                <option value="0">Yok</option>
                <option value="150">Detaylı mutfak temizliği (+150₺)</option>
                <option value="120">Cam temizliği (+120₺)</option>
            </select>
            <div style="margin:10px 0; font-weight:700;">Tahmini Fiyat: <span id="fiyat">0 ₺</span></div>
            <a class="btn" href="giris.php">Paketi Seç</a>
        </div>
    </div>
</section>

<section style="margin-top:32px;" class="glass-card">
    <h3>Hizmet Tanıtımı</h3>
    <p style="color:#475569;line-height:1.7;">Onaylı personel ağımızla evinizin ihtiyaçlarına göre özelleştirilmiş temizlik hizmetleri sunuyoruz. Müşteri panelinden sipariş durumunu zaman çizelgesiyle takip edebilir, personelinizi puanlayabilir ve yorumlarınızla deneyiminizi paylaşabilirsiniz.</p>
</section>

<script>
const fiyatHesapla = () => {
    const saat = parseFloat(document.getElementById('saat').value || 0);
    const m2 = parseFloat(document.getElementById('metrekare').value || 0);
    const ekstra = parseFloat(document.getElementById('ekstra').value || 0);
    const baz = 300 + saat * 180 + (m2 / 20) * 50 + ekstra;
    document.getElementById('fiyat').innerText = Math.round(baz) + ' ₺';
};
['saat','metrekare','ekstra'].forEach(id => {
    const el = document.getElementById(id);
    el.addEventListener('input', fiyatHesapla);
});
fiyatHesapla();
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
