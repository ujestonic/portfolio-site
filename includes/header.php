<?php
require_once __DIR__ . '/functions.php';
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Temizlik Hizmetleri Pazaryeri</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f3f6fb;
            --primary: #1e88e5;
            --glass: rgba(255, 255, 255, 0.6);
            --shadow: 0 15px 40px rgba(30, 136, 229, 0.18);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: radial-gradient(circle at 10% 20%, #d9e9ff 0, transparent 30%),
                        radial-gradient(circle at 80% 0%, #e1f1ff 0, transparent 25%),
                        var(--bg);
            color: #0f172a;
            min-height: 100vh;
        }
        header {
            padding: 18px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            backdrop-filter: blur(12px);
            position: sticky;
            top: 0;
            background: rgba(243, 246, 251, 0.8);
            z-index: 10;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        }
        nav a {
            margin-left: 14px;
            text-decoration: none;
            color: #0f172a;
            font-weight: 600;
            padding: 10px 16px;
            border-radius: 12px;
            transition: all .2s ease;
        }
        nav a:hover { background: rgba(30, 136, 229, 0.08); color: var(--primary); }
        .btn {
            background: linear-gradient(135deg, #2196f3, #1e88e5);
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: var(--shadow);
        }
        .btn.secondary {
            background: rgba(255,255,255,0.75);
            color: #0f172a;
            box-shadow: none;
        }
        .container { width: min(1200px, 92vw); margin: 0 auto; padding: 32px 0 64px; }
        .glass-card {
            background: var(--glass);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: var(--shadow);
            border-radius: 18px;
            padding: 22px;
            backdrop-filter: blur(14px);
        }
        .grid { display: grid; gap: 20px; }
        .grid-3 { grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); }
        .grid-2 { grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
        form label { display: block; margin: 10px 0 6px; font-weight: 600; }
        form input, form select, form textarea {
            width: 100%; padding: 10px 12px; border-radius: 12px; border: 1px solid #cbd5e1;
            background: #fff; font-size: 15px;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        .timeline { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }
        .timeline-step { padding: 8px 14px; border-radius: 12px; font-weight: 700; }
        .timeline-step.pending { background: #e3f2fd; color: #1e88e5; }
        .timeline-step.assigned { background: #e8f5e9; color: #2e7d32; }
        .timeline-step.done { background: #f3e5f5; color: #6a1b9a; }
        .alert { padding: 12px 14px; border-radius: 12px; background: #e3f2fd; color: #0d47a1; margin-bottom: 12px; }
        .danger { background: #ffebee; color: #c62828; }
        footer { text-align: center; padding: 24px; color: #475569; }
        @media (max-width: 640px) {
            header { flex-direction: column; gap: 10px; position: sticky; }
            nav { display: flex; flex-wrap: wrap; justify-content: center; }
        }
    </style>
</head>
<body>
<header>
    <div class="logo" style="font-weight:800;font-size:20px;color:var(--primary);">Temizlik Pazaryeri</div>
    <nav>
        <a href="index.php">Ana Sayfa</a>
        <a href="kayit.php">Kayıt Ol</a>
        <a href="giris.php">Giriş Yap</a>
        <?php if (is_logged_in()): ?>
            <?php if ($_SESSION['user']['rol'] === 'musteri'): ?>
                <a href="panel-musteri.php">Müşteri Paneli</a>
                <a href="aylik-paket-planla.php">Aylık Paket</a>
            <?php elseif ($_SESSION['user']['rol'] === 'personel'): ?>
                <a href="panel-personel.php">Personel Paneli</a>
            <?php elseif ($_SESSION['user']['rol'] === 'admin'): ?>
                <a href="admin-panel.php">Admin Paneli</a>
            <?php endif; ?>
            <a href="logout.php">Çıkış</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
