<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin | SIGANA</title>
    <link rel="stylesheet" href="{{ asset('css/sigana-theme.css') }}?v=12">
    <script src="{{ asset('js/sigana-theme.js') }}?v=6" defer></script>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: var(--sigana-page, #f3f6f5); color: var(--sigana-text, #17343a); font-family: Arial, Helvetica, sans-serif; }
        .app { min-height: 100vh; display: grid; grid-template-columns: 260px minmax(0, 1fr); }
        .sidebar { display: flex; flex-direction: column; padding: 24px 18px 18px; background: #102c3b; color: #e9f1f3; }
        .sidebar .brand { display: flex; align-items: center; gap: 12px; padding: 2px 6px 20px; border-bottom: 1px solid rgb(255 255 255 / 10%); }
        .sidebar .brand-icon { flex: 0 0 44px; width: 44px; height: 44px; overflow: hidden; border-radius: 12px; background: #fff; }
        .sidebar .brand-icon img { display: block; width: 100%; height: 100%; object-fit: cover; }
        .sidebar .brand-name { margin: 0; color: #f5fbfc; font-size: 17px; font-weight: 800; letter-spacing: .02em; }
        .sidebar .brand-caption { margin: 3px 0 0; color: #9fc0c7; font-size: 11px; }
        .nav-group { margin: 16px 8px 6px; color: #83a8b0; font-size: 10px; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
        .sidebar .nav { display: grid; gap: 5px; }
        .sidebar .nav a { display: flex; align-items: center; justify-content: space-between; min-height: 41px; padding: 0 12px; border: 1px solid transparent; border-radius: 10px; color: #c7dade; font-size: 13px; font-weight: 600; text-decoration: none; }
        .sidebar .nav a:hover { background: rgb(255 255 255 / 8%); color: #fff; }
        .sidebar .nav a.active { border-color: #2a5964; background: #1b4652; color: #fff; }
        .nav-pill { padding: 2px 8px; border-radius: 999px; background: #d97706; color: #fff; font-size: 11px; font-weight: 800; }
        .sidebar-bottom { display: grid; gap: 10px; margin-top: auto; padding-top: 18px; }
        .admin-user-box { padding: 12px; border: 1px solid rgb(255 255 255 / 10%); border-radius: 12px; background: #183d4a; font-size: 12px; }
        .admin-user-box strong { display: block; color: #fff; font-size: 13px; }
        .admin-user-box span { display: block; margin-top: 3px; color: #a7c5cc; }
        .logout-form { margin: 0; }
        .logout-button { display: flex; width: 100%; min-height: 42px; align-items: center; justify-content: center; border: 1px solid #42616a; border-radius: 10px; background: transparent; color: #e5eff1; font: inherit; font-size: 13px; font-weight: 600; text-decoration: none; cursor: pointer; }
        .logout-button:hover { background: rgb(255 255 255 / 8%); }

        .main { min-width: 0; padding: clamp(24px, 3.2vw, 42px); }
        .top-row { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 24px; }
        .eyebrow { margin: 0 0 6px; color: #087f8b; font-size: 12px; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
        h1 { margin: 0; font-size: clamp(26px, 3.2vw, 34px); letter-spacing: -.03em; }
        .intro { margin: 6px 0 0; color: var(--sigana-muted, #6d8184); font-size: 14px; }
        .btn-primary { display: inline-flex; min-height: 42px; align-items: center; justify-content: center; gap: 8px; padding: 0 18px; border-radius: 10px; background: #105361; color: #fff; font-size: 13px; font-weight: 700; text-decoration: none; }
        .btn-primary:hover { background: #0d4450; }

        .kpi-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 15px; margin-bottom: 24px; }
        .kpi-card { display: block; padding: 20px; border: 1px solid var(--sigana-line, #dfe7e4); border-radius: 16px; background: var(--sigana-surface, #fff); text-decoration: none; color: inherit; box-shadow: 0 8px 24px rgb(20 48 56 / 4%); transition: transform .15s ease, border-color .15s ease, box-shadow .15s ease; }
        .kpi-card:hover { transform: translateY(-2px); border-color: #9ec8cb; box-shadow: 0 12px 28px rgb(16 84 97 / 9%); }
        .kpi-card.alert-card { border-color: #f3d098; background: #fffbf2; }
        .kpi-label { font-size: 12px; font-weight: 700; color: var(--sigana-muted, #6d8184); }
        .kpi-value { margin: 10px 0 6px; font-size: 32px; font-weight: 800; color: #105461; letter-spacing: -.03em; }
        .kpi-card.alert-card .kpi-value { color: #b45309; }
        .kpi-link { font-size: 12px; font-weight: 700; color: #087f8b; }

        .section-title { margin: 0 0 14px; font-size: 17px; }
        .shortcut-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
        .shortcut { display: flex; flex-direction: column; gap: 6px; padding: 18px; border: 1px solid var(--sigana-line, #dfe7e4); border-radius: 15px; background: var(--sigana-surface, #fff); text-decoration: none; color: inherit; transition: border-color .15s ease, transform .15s ease; }
        .shortcut:hover { border-color: #087f8b; transform: translateY(-2px); }
        .shortcut strong { font-size: 15px; color: var(--sigana-text, #17343a); }
        .shortcut span { font-size: 12px; line-height: 1.55; color: var(--sigana-muted, #6d8184); }

        @media (max-width: 960px) { .kpi-grid, .shortcut-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 680px) { .app { display: block; } .sidebar { padding: 14px; } .sidebar-bottom { display: none; } .kpi-grid, .shortcut-grid { grid-template-columns: 1fr; } .main { padding: 20px 14px 80px; } }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar" aria-label="Navigasi Admin SIGANA">
        <div class="brand">
            <div class="brand-icon"><img src="{{ asset('images/sigana-logo.jpg') }}" alt="" width="44" height="44"></div>
            <div>
                <h2 class="brand-name">SIGANA Admin</h2>
                <p class="brand-caption">Pusat Kendali Bencana</p>
            </div>
        </div>

        <p class="nav-group">Utama</p>
        <nav class="nav">
            <a class="active" href="{{ route('admin.dashboard') }}"><span>⌂ Ringkasan</span></a>
            <a href="{{ route('admin.manage') }}#bencana-admin">
                <span>⚠ Berita &amp; Laporan</span>
                @if($stats['pending_reports'] > 0)<span class="nav-pill">{{ $stats['pending_reports'] }}</span>@endif
            </a>
            <a href="{{ route('admin.manage') }}#pantau-air-admin"><span>≈ Riwayat Pantau Air</span></a>
            <a href="{{ route('admin.manage') }}#evakuasi-admin"><span>◎ Titik Evakuasi</span></a>
        </nav>

        <p class="nav-group">Konten &amp; Sistem</p>
        <nav class="nav">
            <a href="{{ route('admin.manage') }}#tips-admin"><span>♡ Tips Keselamatan</span></a>
            <a href="{{ route('admin.manage') }}#kontak-admin"><span>☎ Nomor Darurat</span></a>
            <a href="{{ route('admin.manage') }}#informasi-admin"><span>▤ Informasi Umum</span></a>
            <a href="{{ route('admin.manage') }}#pengguna-admin"><span>♙ Akun &amp; Role</span></a>
            <a href="{{ route('admin.manage') }}#pengumuman-admin"><span>🔔 Notifikasi</span></a>
        </nav>

        <p class="nav-group">Halaman Publik</p>
        <nav class="nav">
            <a href="{{ route('peta.index') }}"><span>↗ Peta Kejadian</span></a>
            <a href="{{ route('bencana.index') }}"><span>↗ Halaman Warga</span></a>
        </nav>

        <div class="sidebar-bottom">
            <div class="admin-user-box">
                <strong>{{ auth()->user()->name }}</strong>
                <span>Administrator SIGANA</span>
            </div>
            <form class="logout-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-button" type="submit">Keluar dari akun</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <div class="top-row">
            <div>
                <p class="eyebrow">Dashboard Administrator</p>
                <h1>Ringkasan SIGANA</h1>
                <p class="intro">Pantau laporan masuk, riwayat pantau air, titik evakuasi, dan kelola konten dari satu tempat.</p>
            </div>
            <a class="btn-primary" href="{{ route('admin.manage') }}">Buka Panel Pengelolaan →</a>
        </div>

        <section class="kpi-grid" aria-label="Ringkasan statistik">
            <a class="kpi-card {{ $stats['pending_reports'] > 0 ? 'alert-card' : '' }}" href="{{ route('admin.manage') }}#bencana-admin">
                <div class="kpi-label">Laporan Menunggu Verifikasi</div>
                <div class="kpi-value">{{ $stats['pending_reports'] }}</div>
                <div class="kpi-link">Tinjau laporan masuk →</div>
            </a>
            <a class="kpi-card" href="{{ route('admin.manage') }}#bencana-admin">
                <div class="kpi-label">Total Berita Bencana</div>
                <div class="kpi-value">{{ $stats['disasters'] }}</div>
                <div class="kpi-link">Kelola data bencana →</div>
            </a>
            <a class="kpi-card" href="{{ route('admin.manage') }}#pantau-air-admin">
                <div class="kpi-label">Pantau Air (24 Jam)</div>
                <div class="kpi-value">{{ $stats['water_reports_24h'] }}</div>
                <div class="kpi-link">Lihat riwayat pantauan →</div>
            </a>
            <a class="kpi-card" href="{{ route('admin.manage') }}#evakuasi-admin">
                <div class="kpi-label">Titik Evakuasi Aktif</div>
                <div class="kpi-value">{{ $stats['evacuation_points'] }}</div>
                <div class="kpi-link">Atur posko evakuasi →</div>
            </a>
            <a class="kpi-card" href="{{ route('admin.manage') }}#pengguna-admin">
                <div class="kpi-label">Pengguna Terdaftar</div>
                <div class="kpi-value">{{ $stats['users'] }}</div>
                <div class="kpi-link">Kelola akun &amp; role →</div>
            </a>
            <a class="kpi-card" href="{{ route('admin.manage') }}#kategori-admin">
                <div class="kpi-label">Kategori Fokus</div>
                <div class="kpi-value">{{ $stats['categories'] }}</div>
                <div class="kpi-link">Banjir &amp; Gempa Bumi →</div>
            </a>
        </section>

        <h2 class="section-title">Akses Cepat Pengelolaan</h2>
        <section class="shortcut-grid" aria-label="Akses cepat modul admin">
            <a class="shortcut" href="{{ route('admin.manage') }}#bencana-admin">
                <strong>⚠ Verifikasi &amp; Berita Bencana</strong>
                <span>Setujui/tolak laporan warga, tandai titik koordinat di peta, atau publikasikan berita resmi.</span>
            </a>
            <a class="shortcut" href="{{ route('admin.manage') }}#pantau-air-admin">
                <strong>≈ Riwayat Pantau Air</strong>
                <span>Pantau semua hasil deteksi tinggi air dan foto banjir yang otomatis tersimpan dari warga.</span>
            </a>
            <a class="shortcut" href="{{ route('admin.manage') }}#evakuasi-admin">
                <strong>◎ Titik Evakuasi Resmi</strong>
                <span>Tambahkan posko evakuasi terkonfirmasi BPBD dan kaitkan dengan kejadian bencana aktif.</span>
            </a>
            <a class="shortcut" href="{{ route('admin.manage') }}#tips-admin">
                <strong>♡ Tips &amp; Mitigasi</strong>
                <span>Kelola panduan keselamatan sebelum, saat, dan sesudah banjir atau gempa bumi.</span>
            </a>
            <a class="shortcut" href="{{ route('admin.manage') }}#kontak-admin">
                <strong>☎ Nomor Darurat &amp; Informasi</strong>
                <span>Perbarui kontak instansi darurat serta artikel informasi umum untuk warga.</span>
            </a>
            <a class="shortcut" href="{{ route('admin.manage') }}#pengumuman-admin">
                <strong>🔔 Pengumuman Global</strong>
                <span>Kirim notifikasi peringatan penting ke seluruh pengguna SIGANA secara langsung.</span>
            </a>
        </section>
    </main>
</div>
</body>
</html>
