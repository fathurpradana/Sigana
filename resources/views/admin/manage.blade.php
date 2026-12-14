<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola SIGANA | Admin</title>
    <link rel="stylesheet" href="{{ asset('css/sigana-theme.css') }}?v=12">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="{{ asset('js/sigana-theme.js') }}?v=6" defer></script>
    <style>
        :root { --teal:#105461; --teal2:#174f5a; --page:#f3f6f5; --line:#dfe7e4; --text:#17343a; --muted:#6f8287; --red:#c84b37; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; background:var(--sigana-page,var(--page)); color:var(--sigana-text,var(--text)); font-family:Arial,Helvetica,sans-serif; }
        .app { min-height:100vh; display:grid; grid-template-columns:265px minmax(0,1fr); }

        /* Sidebar Admin */
        .sidebar { display:flex; flex-direction:column; padding:22px 16px 18px; background:#102c3b; color:#e9f1f3; }
        .sidebar .brand { display:flex; align-items:center; gap:12px; padding:2px 6px 18px; border-bottom:1px solid rgb(255 255 255 / 10%); }
        .sidebar .brand-icon { flex:0 0 44px; width:44px; height:44px; overflow:hidden; border-radius:12px; background:#fff; }
        .sidebar .brand-icon img { display:block; width:100%; height:100%; object-fit:cover; }
        .sidebar .brand-name { margin:0; color:#f5fbfc; font-size:17px; font-weight:800; }
        .sidebar .brand-caption { margin:3px 0 0; color:#9fc0c7; font-size:11px; }
        .admin-nav-search { width:100%; min-height:38px; margin:14px 0 8px; padding:8px 11px; border:1px solid rgb(255 255 255 / 16%); border-radius:10px; background:rgb(255 255 255 / 8%); color:#fff; font:inherit; font-size:12px; }
        .admin-nav-search::placeholder { color:#9fbcc3; }
        .nav-group { margin:12px 8px 5px; color:#83a8b0; font-size:10px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }
        .sidebar .nav { display:grid; gap:4px; }
        .sidebar .nav a { display:flex; align-items:center; justify-content:space-between; gap:8px; min-height:40px; padding:0 11px; border:1px solid transparent; border-radius:10px; color:#c7dade; font-size:13px; font-weight:600; text-decoration:none; }
        .sidebar .nav a:hover { background:rgb(255 255 255 / 8%); color:#fff; }
        .sidebar .nav a.active { border-color:#2a5964; background:#1b4652; color:#fff; }
        .nav-badge { padding:2px 7px; border-radius:999px; background:rgb(255 255 255 / 16%); color:#fff; font-size:10px; font-weight:800; flex-shrink:0; }
        .nav-badge.warn { background:#d97706; }
        .admin-nav-empty { margin:6px 10px; color:#9fbcc3; font-size:12px; }
        .sidebar-bottom { display:grid; gap:9px; margin-top:auto; padding-top:16px; }
        .admin-user-box { padding:11px 12px; border:1px solid rgb(255 255 255 / 10%); border-radius:11px; background:#183d4a; font-size:12px; }
        .admin-user-box strong { display:block; color:#fff; font-size:13px; }
        .admin-user-box span { display:block; margin-top:2px; color:#a7c5cc; }
        .logout-form { margin:0; }
        .logout-button { display:flex; width:100%; min-height:40px; align-items:center; justify-content:center; border:1px solid #42616a; border-radius:10px; background:transparent; color:#e5eff1; font:inherit; font-size:13px; font-weight:600; text-decoration:none; cursor:pointer; }
        .logout-button:hover { background:rgb(255 255 255 / 8%); }

        /* Main Area */
        .admin-main { min-width:0; padding:clamp(22px,2.8vw,36px); }
        .admin-top { display:flex; align-items:flex-end; justify-content:space-between; gap:14px; flex-wrap:wrap; margin-bottom:20px; }
        .eyebrow { margin:0 0 5px; color:#087f8b; font-size:11px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }
        .page-title { margin:0; font-size:clamp(24px,3vw,32px); letter-spacing:-.03em; }
        .lead { margin:5px 0 0; color:var(--sigana-muted,var(--muted)); font-size:13px; }
        .top-controls { display:flex; align-items:center; gap:9px; flex-wrap:wrap; }

        /* Compact KPI Strip */
        .stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; margin-bottom:20px; }
        .stat-link { display:block; text-decoration:none; color:inherit; }
        .stat { padding:15px 17px; border:1px solid var(--sigana-line,var(--line)); border-radius:14px; background:var(--sigana-surface,#fff); transition:transform .15s ease,border-color .15s ease; }
        .stat-link:hover .stat { transform:translateY(-2px); border-color:#9bc5c7; }
        .stat span { display:block; color:var(--sigana-muted,var(--muted)); font-size:12px; font-weight:600; }
        .stat strong { display:block; margin-top:6px; color:var(--teal); font-size:24px; font-weight:800; }
        .stat.warn strong { color:#b45309; }

        /* Flash & Alerts */
        .flash { margin:0 0 16px; padding:12px 15px; border:1px solid #b9dfca; border-radius:11px; background:#effaf2; color:#246c42; font-size:13px; font-weight:600; }
        .errors { margin:0 0 16px; padding:12px 15px 12px 32px; border:1px solid #f1c5bb; border-radius:11px; background:#fff4f1; color:#a63827; font-size:13px; }

        /* Panels & Records */
        .panel { margin:0 0 22px; padding:clamp(18px,2.2vw,24px); border:1px solid var(--sigana-line,var(--line)); border-radius:16px; background:var(--sigana-surface,#fff); box-shadow:0 8px 26px rgb(20 48 56 / 4%); }
        .panel[hidden] { display:none !important; }
        .panel-head { display:flex; align-items:flex-start; justify-content:space-between; gap:12px; padding-bottom:14px; margin-bottom:16px; border-bottom:1px solid var(--sigana-line,#edf1f0); }
        .panel h2 { margin:0; font-size:20px; letter-spacing:-.02em; }
        .panel p.hint { margin:5px 0 0; color:var(--sigana-muted,var(--muted)); font-size:13px; line-height:1.55; }

        .create-box { margin-bottom:16px; padding:14px 16px; border:1px dashed #b9d1d4; border-radius:13px; background:var(--sigana-surface-soft,#f8fbfa); }
        .create-box summary,.record summary { display:inline-flex; align-items:center; gap:6px; min-height:36px; cursor:pointer; color:var(--teal); font-weight:700; font-size:13px; }
        .create-box form,.record form { margin-top:13px; }

        .form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
        .field { display:grid; gap:6px; font-size:12px; font-weight:700; }
        .field.full { grid-column:1/-1; }
        .field input,.field select,.field textarea { width:100%; min-height:40px; padding:9px 11px; border:1px solid var(--sigana-line,var(--line)); border-radius:9px; background:var(--sigana-surface,#fff); color:var(--sigana-text,var(--text)); font:inherit; font-weight:400; }
        .field textarea { min-height:85px; resize:vertical; }
        .field small { color:var(--sigana-muted,var(--muted)); font-weight:400; }

        .button { display:inline-flex; align-items:center; justify-content:center; gap:6px; min-height:39px; padding:8px 14px; border:1px solid transparent; border-radius:9px; background:var(--teal); color:#fff; font:inherit; font-size:12px; font-weight:700; text-decoration:none; cursor:pointer; transition:transform .12s ease,opacity .12s ease; }
        .button:hover { transform:translateY(-1px); }
        .button.secondary { border-color:var(--sigana-line,var(--line)); background:var(--sigana-surface,#fff); color:var(--teal); }
        .button.danger { border-color:#f2d5ce; background:#fff2ef; color:var(--red); }
        .form-actions { display:flex; flex-wrap:wrap; gap:8px; margin-top:12px; }

        .record-list { display:grid; gap:11px; }
        .record { padding:15px 16px; border:1px solid var(--sigana-line,var(--line)); border-radius:13px; background:var(--sigana-surface,#fff); }
        .record-top { display:flex; justify-content:space-between; gap:14px; align-items:flex-start; }
        .record-top strong { font-size:14px; }
        .record-meta { margin-top:5px; color:var(--sigana-muted,var(--muted)); font-size:12px; line-height:1.55; }
        .record details { margin-top:10px; }
        .record textarea { min-height:75px; }
        .record .delete-form { display:inline; margin:0; }
        .record-flex { display:flex; gap:14px; align-items:flex-start; flex-wrap:wrap; }
        .water-thumb { width:88px; height:68px; border-radius:10px; object-fit:cover; border:1px solid var(--sigana-line,var(--line)); flex-shrink:0; }
        .empty { padding:20px; border:1px dashed var(--sigana-line,var(--line)); border-radius:12px; color:var(--sigana-muted,var(--muted)); font-size:13px; text-align:center; }

        /* Status & Level Pills */
        .pill { display:inline-flex; align-items:center; gap:5px; padding:4px 10px; border-radius:999px; font-size:11px; font-weight:800; white-space:nowrap; }
        .pill.neutral { background:#e8f3f2; color:var(--teal); }
        .pill.safe,.pill.approved { background:#e8f6ed; color:#1f6840; }
        .pill.warning,.pill.pending { background:#fff4db; color:#9a5b08; }
        .pill.alert { background:#ffe8d6; color:#b54708; }
        .pill.danger,.pill.rejected { background:#fde7e4; color:#a3261d; }
        .pill-row { display:flex; align-items:center; gap:7px; flex-wrap:wrap; margin-bottom:4px; }

        .role-form { display:flex; gap:7px; align-items:center; }
        .role-form select { padding:8px 10px; border:1px solid var(--sigana-line,var(--line)); border-radius:8px; background:var(--sigana-surface,#fff); color:var(--sigana-text,var(--text)); }
        .table-wrap { overflow-x:auto; border:1px solid var(--sigana-line,#e5ecea); border-radius:12px; }
        table { width:100%; min-width:620px; border-collapse:collapse; font-size:13px; }
        th,td { padding:11px 12px; border-bottom:1px solid var(--sigana-line,var(--line)); text-align:left; vertical-align:middle; }
        th { background:var(--sigana-surface-soft,#f7faf9); color:var(--sigana-muted,var(--muted)); font-size:12px; font-weight:700; white-space:nowrap; }

        .record-pagination { display:flex; align-items:center; justify-content:space-between; gap:10px; margin:14px 0 2px; }
        .record-pagination a,.record-pagination span { display:inline-flex; min-height:36px; align-items:center; padding:0 12px; border:1px solid var(--sigana-line,var(--line)); border-radius:9px; background:var(--sigana-surface,#fff); color:var(--sigana-text,var(--text)); font-size:12px; text-decoration:none; }
        .record-pagination span { border-color:transparent; background:transparent; color:var(--sigana-muted,var(--muted)); }

        .verification-map-block { position:relative; z-index:0; isolation:isolate; overflow:hidden; margin:14px 0; padding:14px; border:1px solid var(--sigana-line,var(--line)); border-radius:12px; background:var(--sigana-surface-soft,#f8fbfa); }
        .verification-map-block p { margin:0 0 10px; color:var(--sigana-muted,var(--muted)); font-size:12px; line-height:1.5; }
        .verification-map { position:relative; z-index:0; width:100%; height:280px; overflow:hidden; border:1px solid var(--sigana-line,var(--line)); border-radius:10px; background:#e4eff0; }
        .verification-map-block .map-coordinate-readout { margin:9px 0 0; color:var(--teal); font-weight:700; }
        .evacuation-link-form { display:flex; align-items:flex-end; flex-wrap:wrap; gap:9px; margin-top:12px; }
        .evacuation-link-form .field { flex:1 1 320px; margin:0; }
        .leaflet-container { z-index:0 !important; }
        .leaflet-control-container,.leaflet-top,.leaflet-bottom { z-index:10 !important; }

        @media(max-width:960px) { .stats { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        @media(max-width:680px) { .app { display:block; } .sidebar { padding:14px; } .sidebar-bottom { display:none; } .admin-main { padding:18px 14px 80px; } .form-grid,.stats { grid-template-columns:1fr; } .record-top { flex-direction:column; } }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar" aria-label="Navigasi pengelolaan admin">
        <div class="brand">
            <div class="brand-icon"><img src="{{ asset('images/sigana-logo.jpg') }}" alt="" width="44" height="44"></div>
            <div>
                <h2 class="brand-name">SIGANA Admin</h2>
                <p class="brand-caption">Panel Pengelolaan</p>
            </div>
        </div>

        <input class="admin-nav-search" id="adminNavSearch" type="search" placeholder="Cari menu admin..." aria-label="Cari menu admin">

        <p class="nav-group">Data Bencana</p>
        <nav class="nav" id="adminNavLinks">
            <a href="#bencana-admin" data-tab="bencana-admin">
                <span>⚠ Berita &amp; Laporan</span>
                @if($stats['pending_reports'] > 0)<span class="nav-badge warn">{{ $stats['pending_reports'] }}</span>@endif
            </a>
            <a href="#pantau-air-admin" data-tab="pantau-air-admin">
                <span>≈ Pantau Air</span>
                <span class="nav-badge">{{ $waterLevelStats['total'] ?? 0 }}</span>
            </a>
            <a href="#evakuasi-admin" data-tab="evakuasi-admin"><span>◎ Titik Evakuasi</span></a>
            <a href="#kategori-admin" data-tab="kategori-admin"><span>▦ Kategori Fokus</span></a>
            <a href="#tips-admin" data-tab="tips-admin"><span>♡ Tips Keselamatan</span></a>
            <a href="#kontak-admin" data-tab="kontak-admin"><span>☎ Nomor Darurat</span></a>
            <a href="#informasi-admin" data-tab="informasi-admin"><span>▤ Informasi Umum</span></a>
            <a href="#pengguna-admin" data-tab="pengguna-admin"><span>♙ Akun &amp; Role</span></a>
            <a href="#pengumuman-admin" data-tab="pengumuman-admin"><span>🔔 Notifikasi</span></a>
        </nav>
        <p class="admin-nav-empty" id="adminNavEmpty" hidden>Menu tidak ditemukan.</p>

        <p class="nav-group">Tautan Cepat</p>
        <nav class="nav">
            <a href="{{ route('admin.dashboard') }}"><span>⌂ Ringkasan Admin</span></a>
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

    <main class="admin-main" id="adminMainScroll">
        <div class="admin-top">
            <div>
                <p class="eyebrow">Pusat Pengelolaan SIGANA</p>
                <h1 class="page-title" id="activeSectionHeading">Berita &amp; Laporan Bencana</h1>
                <p class="lead">Pilih menu di sebelah kiri untuk berpindah bagian dengan cepat tanpa perlu scroll panjang.</p>
            </div>
            <div class="top-controls">
                <button class="button secondary" id="toggleAllPanels" type="button">Tampilkan semua bagian</button>
            </div>
        </div>

        @if(session('status'))<p class="flash" role="status">{{ session('status') }}</p>@endif
        @if($errors->any())<ul class="errors">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif

        <section class="stats" aria-label="Ringkasan data">
            <a class="stat-link" href="#bencana-admin" data-tab-jump="bencana-admin"><article class="stat {{ $stats['pending_reports'] > 0 ? 'warn' : '' }}"><span>Menunggu verifikasi</span><strong>{{ $stats['pending_reports'] }}</strong></article></a>
            <a class="stat-link" href="#bencana-admin" data-tab-jump="bencana-admin"><article class="stat"><span>Berita bencana</span><strong>{{ $stats['disasters'] }}</strong></article></a>
            <a class="stat-link" href="#pantau-air-admin" data-tab-jump="pantau-air-admin"><article class="stat"><span>Riwayat pantau air</span><strong>{{ $waterLevelStats['total'] ?? 0 }}</strong></article></a>
            <a class="stat-link" href="#pengguna-admin" data-tab-jump="pengguna-admin"><article class="stat"><span>Pengguna terdaftar</span><strong>{{ $stats['users'] }}</strong></article></a>
        </section>

        <section class="panel" id="bencana-admin" data-panel-title="Berita &amp; Laporan Bencana">
            <div class="panel-head"><div><h2>Berita &amp; laporan bencana</h2><p class="hint">Tinjau laporan warga yang masuk, tentukan koordinat di peta, atau publikasikan berita resmi.</p></div></div>
            <details class="create-box"><summary>＋ Tambah berita bencana baru</summary>
                <form method="POST" action="{{ route('admin.disasters.store') }}" enctype="multipart/form-data">@csrf
                    <div class="form-grid">
                        <label class="field">Judul<input name="title" maxlength="255" required></label>
                        <label class="field">Jenis bencana<select name="category_id" required><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></label>
                        <label class="field">Lokasi<input name="location" maxlength="255" required></label>
                        <label class="field">Waktu kejadian<input type="datetime-local" name="occurred_at" value="{{ now('Asia/Jakarta')->format('Y-m-d\TH:i') }}" required></label>
                        <label class="field">Status<select name="status"><option>Dilaporkan</option><option>Dipantau</option><option>Aktif</option><option>Selesai</option></select></label>
                        <label class="field">Foto berita<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required><small>JPG, PNG, WebP; maksimal 4 MB.</small></label>
                        <label class="field">Latitude (opsional)<input type="number" name="latitude" step="any" min="-90" max="90"></label>
                        <label class="field">Longitude (opsional)<input type="number" name="longitude" step="any" min="-180" max="180"></label>
                        <label class="field full">Keterangan<textarea name="description" maxlength="10000" required></textarea></label>
                    </div><div class="form-actions"><button class="button">Simpan berita</button></div>
                </form>
            </details>
            <div class="record-list">
                @forelse($disasters as $item)
                    @php
                        $verClass = match($item->verification_status) {
                            'Disetujui' => 'approved',
                            'Ditolak' => 'rejected',
                            default => 'pending',
                        };
                    @endphp
                    <article class="record">
                        <div class="record-top">
                            <div>
                                <div class="pill-row">
                                    <strong>{{ $item->title }}</strong>
                                    <span class="pill {{ $verClass }}">{{ $item->verification_status }}</span>
                                    <span class="pill neutral">{{ $item->status }}</span>
                                </div>
                                <div class="record-meta">{{ $item->category_name ?: 'Tanpa kategori' }} · {{ $item->location }}</div>
                            </div>
                            <span class="pill neutral">#{{ $item->id }}</span>
                        </div>
                        <details data-verification-details><summary>Verifikasi / edit berita</summary>
                            <div class="verification-map-block" data-verification-map data-latitude="{{ $item->latitude ?? '' }}" data-longitude="{{ $item->longitude ?? '' }}">
                                <p><strong>Lokasi dari pelapor:</strong> {{ $item->location }}<br>Pilih titik kejadian yang tepat pada peta sebelum menyetujui laporan.</p>
                                <div class="verification-map" id="verification-map-{{ $item->id }}" aria-label="Peta untuk memilih titik lokasi bencana"></div>
                                <p class="map-coordinate-readout" data-coordinate-readout>@if($item->latitude !== null && $item->longitude !== null) Titik tersimpan: {{ $item->latitude }}, {{ $item->longitude }} @else Belum ada titik lokasi dipilih. @endif</p>
                                <div class="form-actions">
                                    <form class="verification-approve-form" method="POST" action="{{ route('admin.disasters.verify', $item->id) }}">@csrf @method('PUT')<input type="hidden" name="verification_status" value="Disetujui"><input type="hidden" name="latitude" value="{{ $item->latitude ?? '' }}"><input type="hidden" name="longitude" value="{{ $item->longitude ?? '' }}"><button class="button">Setujui &amp; tampilkan</button></form>
                                    <form method="POST" action="{{ route('admin.disasters.verify', $item->id) }}" onsubmit="return confirm('Tolak atau sembunyikan laporan ini dari pengguna?')">@csrf @method('PUT')<input type="hidden" name="verification_status" value="Ditolak"><button class="button danger">Tolak / sembunyikan</button></form>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('admin.disasters.update', $item->id) }}" enctype="multipart/form-data">@csrf @method('PUT')
                                <div class="form-grid">
                                    <label class="field">Judul<input name="title" value="{{ $item->title }}" required></label>
                                    <label class="field">Kategori<select name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}" @selected($item->category_id == $category->id)>{{ $category->name }}</option>@endforeach</select></label>
                                    <label class="field">Lokasi<input name="location" value="{{ $item->location }}" required></label>
                                    <label class="field">Waktu kejadian<input type="datetime-local" name="occurred_at" value="{{ \Illuminate\Support\Carbon::parse($item->occurred_at, 'UTC')->setTimezone('Asia/Jakarta')->format('Y-m-d\TH:i') }}" required></label>
                                    <label class="field">Status<select name="status">@foreach(['Dilaporkan','Dipantau','Aktif','Selesai'] as $status)<option @selected($item->status === $status)>{{ $status }}</option>@endforeach</select></label>
                                    <label class="field">Ganti foto<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"><small>Biarkan kosong untuk mempertahankan foto saat ini.</small></label>
                                    <label class="field">Latitude<input type="number" name="latitude" step="any" value="{{ $item->latitude }}"></label>
                                    <label class="field">Longitude<input type="number" name="longitude" step="any" value="{{ $item->longitude }}"></label>
                                    <label class="field full">Keterangan<textarea name="description" required>{{ $item->description }}</textarea></label>
                                </div>
                                <div class="form-actions"><button class="button">Simpan perubahan</button></div>
                            </form>
                            <form class="delete-form" method="POST" action="{{ route('admin.disasters.destroy', $item->id) }}" onsubmit="return confirm('Hapus berita bencana ini?')">@csrf @method('DELETE')<button class="button danger" style="margin-top:10px">Hapus berita</button></form>
                        </details>
                    </article>
                @empty<p class="empty">Belum ada berita bencana.</p>@endforelse
            </div>
            @include('partials.pagination-simple', ['paginator' => $disasters, 'anchor' => 'bencana-admin', 'label' => 'laporan bencana'])
        </section>

        <section class="panel" id="pantau-air-admin" data-panel-title="Riwayat Pantau Air">
            <div class="panel-head">
                <div>
                    <h2>Riwayat Pantau Air</h2>
                    <p class="hint">Semua hasil deteksi banjir dari halaman Pantau Air otomatis masuk di sini. Total: <strong>{{ $waterLevelStats['total'] ?? 0 }}</strong> · 24 jam terakhir: <strong>{{ $waterLevelStats['last_24h'] ?? 0 }}</strong>@if(!empty($waterLevelStats['max_cm_24h'])) · Tertinggi 24 jam: <strong>≈ {{ number_format((float)$waterLevelStats['max_cm_24h'], 1, ',', '.') }} cm</strong>@endif.</p>
                </div>
            </div>
            @unless($hasWaterLevelReports)
                <p class="empty">Tabel pengukuran air belum tersedia. Jalankan <code>database/migrations/create_water_level_reports.sql</code> di Supabase SQL Editor.</p>
            @else
                <div class="record-list">
                    @forelse($waterLevelReports as $item)
                        @php $levelMeta = \App\Http\Controllers\WaterLevelReportController::classifyLevel((float)$item->water_level_cm); @endphp
                        <article class="record">
                            <div class="record-top">
                                <div class="record-flex">
                                    @if(!empty($item->photo_path))
                                        <a href="{{ route('water-level.photo', $item->id) }}" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer">
                                            <img class="water-thumb" src="{{ route('water-level.photo', $item->id) }}" alt="Foto pantauan banjir" loading="lazy">
                                        </a>
                                    @endif
                                    <div>
                                        <div class="pill-row">
                                            <strong>≈ {{ number_format((float)$item->water_level_cm, 1, ',', '.') }} cm</strong>
                                            <span class="pill {{ $levelMeta['tone'] }}">{{ $levelMeta['icon'] }} {{ $levelMeta['label'] }}</span>
                                        </div>
                                        <div class="record-meta">{{ $item->reporter_name ?: 'Pengunjung' }} · {{ \Illuminate\Support\Carbon::parse($item->measured_at)->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y, H.i') }} WIB · Keyakinan AI: {{ $item->measurement_confidence ?? '—' }}</div>
                                        <div class="record-meta">Patokan visual: {{ $item->measurement_reference ?? 'Tidak tercatat' }}</div>
                                        @if($item->notes)<div class="record-meta">Kondisi: {{ $item->notes }}</div>@endif
                                        <div class="record-meta"><a href="{{ route('water-level.photo', $item->id) }}" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer" style="color:#087f8b;font-weight:700;text-decoration:none">Buka foto penuh ↗</a></div>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('admin.water-level-reports.destroy', $item->id) }}" onsubmit="return confirm('Hapus riwayat pantauan air ini beserta fotonya?')">@csrf @method('DELETE')<button class="button danger">Hapus</button></form>
                            </div>
                        </article>
                    @empty
                        <p class="empty">Belum ada riwayat pantauan air yang tersimpan.</p>
                    @endforelse
                </div>
                @include('partials.pagination-simple', ['paginator' => $waterLevelReports, 'anchor' => 'pantau-air-admin', 'label' => 'riwayat pantau air'])
            @endunless
        </section>

        <section class="panel" id="evakuasi-admin" data-panel-title="Titik Evakuasi Resmi">
            <div class="panel-head"><div><h2>Titik evakuasi resmi</h2><p class="hint">Tambahkan posko evakuasi terkonfirmasi BPBD/pemerintah beserta koordinat dan kaitkan ke kejadian bencana.</p></div></div>
            @unless($hasEvacuationPoints)
                <p class="empty">Tabel titik evakuasi belum dibuat. Jalankan skrip <code>database/migrations/create_evacuation_points.sql</code> di Supabase SQL Editor terlebih dahulu.</p>
            @endunless
            @if($hasEvacuationPoints)
            <details class="create-box"><summary>＋ Tambah titik evakuasi baru</summary>
                <form method="POST" action="{{ route('admin.evacuation-points.store') }}">@csrf
                    <div class="form-grid">
                        <label class="field">Nama tempat<input name="name" maxlength="180" required placeholder="Contoh: Posko Evakuasi Kecamatan"></label>
                        <label class="field full">Kejadian yang menjadi tujuan evakuasi<select name="disaster_id" required><option value="">Pilih kejadian terverifikasi</option>@foreach($evacuationDisasters as $disaster)<option value="{{ $disaster->id }}" @selected((string)old('disaster_id') === (string)$disaster->id)>{{ $disaster->category }} · {{ $disaster->title }} — {{ $disaster->location }}</option>@endforeach</select></label>
                        <label class="field full">Alamat<input name="address" maxlength="255" required></label>
                        <label class="field">Latitude<input id="evacuationLatitude" type="number" name="latitude" step="any" min="-90" max="90" required></label>
                        <label class="field">Longitude<input id="evacuationLongitude" type="number" name="longitude" step="any" min="-180" max="180" required></label>
                        <div class="field full"><span>Pilih lokasi posko pada peta</span><div id="evacuationPointPicker" role="application" aria-label="Peta untuk memilih lokasi posko evakuasi" style="height:300px;width:100%;border:1px solid #dce7e4;border-radius:12px;overflow:hidden;background:#e8f2f2"></div><small id="evacuationPointPickerStatus">Klik peta untuk mengisi koordinat posko.</small></div>
                        <label class="field">Kapasitas orang (opsional)<input type="number" name="capacity" min="1" max="2000000"></label>
                        <label class="field">Sumber konfirmasi resmi<input name="source" maxlength="255" required placeholder="Nama BPBD / URL pengumuman resmi"></label>
                        <label class="field">Terakhir dikonfirmasi<input type="date" name="verified_at" max="{{ now()->toDateString() }}" value="{{ now()->toDateString() }}" required></label>
                    </div>
                    <div class="form-actions"><button class="button">Simpan titik resmi</button></div>
                </form>
            </details>
            <div class="record-list">
            @forelse($evacuationPoints as $item)
                <article class="record">
                    <div class="record-top">
                        <div>
                            <div class="pill-row"><strong>{{ $item->name }}</strong><span class="pill neutral">{{ ucfirst($item->hazard_type) }}</span></div>
                            <div class="record-meta">{{ $item->address }} · {{ $item->latitude }}, {{ $item->longitude }}{{ $item->capacity ? ' · kapasitas '.number_format($item->capacity, 0, ',', '.').' orang' : '' }}</div>
                            <div class="record-meta">Sumber: {{ $item->source }} · Dikonfirmasi: {{ $item->verified_at }}</div>
                            <div class="record-meta">Kejadian: <strong>{{ $item->disaster_title ?: 'Belum dikaitkan' }}</strong></div>
                        </div>
                        <form method="POST" action="{{ route('admin.evacuation-points.destroy', $item->id) }}" onsubmit="return confirm('Hapus titik ini dari daftar rekomendasi evakuasi?')">@csrf @method('DELETE')<button class="button danger">Hapus</button></form>
                    </div>
                    <form class="evacuation-link-form" method="POST" action="{{ route('admin.evacuation-points.update', $item->id) }}">@csrf @method('PUT')<label class="field">Kaitkan dengan kejadian<select name="disaster_id" required><option value="">Pilih kejadian terverifikasi</option>@foreach($evacuationDisasters as $disaster)<option value="{{ $disaster->id }}" @selected((string)$item->disaster_id === (string)$disaster->id)>{{ $disaster->category }} · {{ $disaster->title }} — {{ $disaster->location }}</option>@endforeach</select></label><button class="button">Simpan keterkaitan</button></form>
                </article>
            @empty
                <p class="empty">Belum ada titik evakuasi resmi. Tambahkan titik yang sudah dikonfirmasi BPBD di atas.</p>
            @endforelse
            </div>
            @include('partials.pagination-simple', ['paginator' => $evacuationPoints, 'anchor' => 'evakuasi-admin', 'label' => 'titik evakuasi'])
            @endif
        </section>

        <section class="panel" id="kategori-admin" data-panel-title="Kategori Fokus SIGANA">
            <div class="panel-head"><div><h2>Kategori fokus SIGANA</h2><p class="hint">SIGANA saat ini berfokus pada Banjir dan Gempa Bumi.</p></div></div>
            <div class="record-list">@forelse($categories as $item)<article class="record"><div class="record-top"><div><strong>{{ $item->name }}</strong><div class="record-meta">{{ $item->description }}</div></div></div></article>@empty<p class="empty">Kategori Banjir dan Gempa belum tersedia di database.</p>@endforelse</div>
        </section>

        <section class="panel" id="tips-admin" data-panel-title="Tips Keselamatan">
            <div class="panel-head"><div><h2>Tips keselamatan</h2><p class="hint">Panduan mitigasi yang tampil pada halaman Tips &amp; darurat.</p></div></div>
            <details class="create-box"><summary>＋ Tambah tips baru</summary><form method="POST" action="{{ route('admin.tips.store') }}">@csrf<div class="form-grid"><label class="field">Judul<input name="title" required maxlength="255"></label><label class="field">Kategori<select name="category_id"><option value="">Panduan umum</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></label><label class="field">Tahap<select name="phase"><option>Sebelum</option><option>Saat</option><option>Sesudah</option></select></label><label class="field">Referensi gambar (opsional)<input name="image" maxlength="255" placeholder="URL atau path gambar"></label><label class="field full">Isi tips<textarea name="content" required maxlength="10000"></textarea></label></div><div class="form-actions"><button class="button">Tambah tips</button></div></form></details>
            <div class="record-list">@forelse($tips as $item)<article class="record"><div class="record-top"><div><div class="pill-row"><strong>{{ $item->title }}</strong><span class="pill neutral">{{ $item->phase }}</span></div><div class="record-meta">{{ $item->category_name ?: 'Panduan umum' }}</div></div></div><details><summary>Edit tips</summary><form method="POST" action="{{ route('admin.tips.update', $item->id) }}">@csrf @method('PUT')<div class="form-grid"><label class="field">Judul<input name="title" value="{{ $item->title }}" required></label><label class="field">Kategori<select name="category_id"><option value="">Panduan umum</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected($item->category_id == $category->id)>{{ $category->name }}</option>@endforeach</select></label><label class="field">Tahap<select name="phase">@foreach(['Sebelum','Saat','Sesudah'] as $phase)<option @selected($item->phase === $phase)>{{ $phase }}</option>@endforeach</select></label><label class="field">Referensi gambar<input name="image" value="{{ $item->image }}"></label><label class="field full">Isi<textarea name="content" required>{{ $item->content }}</textarea></label></div><div class="form-actions"><button class="button">Simpan perubahan</button></div></form><form class="delete-form" method="POST" action="{{ route('admin.tips.destroy', $item->id) }}" onsubmit="return confirm('Hapus tips ini?')">@csrf @method('DELETE')<button class="button danger" style="margin-top:10px">Hapus tips</button></form></details></article>@empty<p class="empty">Belum ada tips.</p>@endforelse</div>
            @include('partials.pagination-simple', ['paginator' => $tips, 'anchor' => 'tips-admin', 'label' => 'tips keselamatan'])
        </section>

        <section class="panel" id="kontak-admin" data-panel-title="Nomor Darurat">
            <div class="panel-head"><div><h2>Nomor darurat</h2><p class="hint">Pastikan nomor yang dimasukkan benar dan aktif sebelum ditampilkan ke publik.</p></div></div>
            <details class="create-box"><summary>＋ Tambah kontak darurat</summary><form method="POST" action="{{ route('admin.contacts.store') }}">@csrf<div class="form-grid"><label class="field">Nama layanan<input name="name" required maxlength="255"></label><label class="field">Instansi<input name="agency" maxlength="150"></label><label class="field">Nomor telepon<input name="phone" required maxlength="30"></label><label class="field">Alamat<input name="address" maxlength="255"></label><label class="field full">Keterangan<textarea name="description" maxlength="3000"></textarea></label></div><div class="form-actions"><button class="button">Tambah kontak</button></div></form></details>
            <div class="record-list">@forelse($contacts as $item)<article class="record"><div class="record-top"><div><strong>{{ $item->agency ?: $item->name }} · {{ $item->phone }}</strong><div class="record-meta">{{ $item->description }}</div></div></div><details><summary>Edit kontak</summary><form method="POST" action="{{ route('admin.contacts.update', $item->id) }}">@csrf @method('PUT')<div class="form-grid"><label class="field">Nama layanan<input name="name" value="{{ $item->name }}" required></label><label class="field">Instansi<input name="agency" value="{{ $item->agency }}"></label><label class="field">Nomor telepon<input name="phone" value="{{ $item->phone }}" required></label><label class="field">Alamat<input name="address" value="{{ $item->address }}"></label><label class="field full">Keterangan<textarea name="description">{{ $item->description }}</textarea></label></div><div class="form-actions"><button class="button">Simpan perubahan</button></div></form><form class="delete-form" method="POST" action="{{ route('admin.contacts.destroy', $item->id) }}" onsubmit="return confirm('Hapus nomor darurat ini?')">@csrf @method('DELETE')<button class="button danger" style="margin-top:10px">Hapus kontak</button></form></details></article>@empty<p class="empty">Belum ada kontak darurat.</p>@endforelse</div>
            @include('partials.pagination-simple', ['paginator' => $contacts, 'anchor' => 'kontak-admin', 'label' => 'kontak darurat'])
        </section>

        <section class="panel" id="informasi-admin" data-panel-title="Informasi Umum">
            <div class="panel-head"><div><h2>Informasi umum</h2><p class="hint">Kelola artikel dan informasi resmi SIGANA pada halaman Tentang.</p></div></div>
            <details class="create-box"><summary>＋ Tambah informasi umum</summary><form method="POST" action="{{ route('admin.information.store') }}">@csrf<div class="form-grid"><label class="field">Judul<input name="title" required maxlength="255"></label><label class="field">Waktu publikasi<input type="datetime-local" name="published_at"></label><label class="field full">URL gambar (opsional)<input name="image" maxlength="255"></label><label class="field full">Isi informasi<textarea name="content" required maxlength="20000"></textarea></label></div><div class="form-actions"><button class="button">Tambah informasi</button></div></form></details>
            <div class="record-list">@forelse($information as $item)<article class="record"><div class="record-top"><div><strong>{{ $item->title }}</strong><div class="record-meta">{{ $item->published_at ?: 'Belum dijadwalkan' }}</div></div></div><details><summary>Edit informasi</summary><form method="POST" action="{{ route('admin.information.update', $item->id) }}">@csrf @method('PUT')<div class="form-grid"><label class="field">Judul<input name="title" value="{{ $item->title }}" required></label><label class="field">Waktu publikasi<input type="datetime-local" name="published_at" value="{{ $item->published_at ? \Illuminate\Support\Carbon::parse($item->published_at, 'UTC')->setTimezone('Asia/Jakarta')->format('Y-m-d\TH:i') : '' }}"></label><label class="field full">URL gambar<input name="image" value="{{ $item->image }}"></label><label class="field full">Isi<textarea name="content" required>{{ $item->content }}</textarea></label></div><div class="form-actions"><button class="button">Simpan perubahan</button></div></form><form class="delete-form" method="POST" action="{{ route('admin.information.destroy', $item->id) }}" onsubmit="return confirm('Hapus informasi ini?')">@csrf @method('DELETE')<button class="button danger" style="margin-top:10px">Hapus informasi</button></form></details></article>@empty<p class="empty">Belum ada informasi umum.</p>@endforelse</div>
            @include('partials.pagination-simple', ['paginator' => $information, 'anchor' => 'informasi-admin', 'label' => 'informasi umum'])
        </section>

        <section class="panel" id="pengguna-admin" data-panel-title="Akun &amp; Role Pengguna">
            <div class="panel-head"><div><h2>Akun &amp; role pengguna</h2><p class="hint">Promosikan pengguna tepercaya menjadi admin atau hapus akun pengguna yang tidak diperlukan.</p></div></div>
            <div class="table-wrap"><table><thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead><tbody>@forelse($users as $item)<tr><td><strong>{{ $item->name }}</strong></td><td>{{ $item->email }}</td><td><span class="pill {{ $item->role === 'admin' ? 'approved' : 'neutral' }}">{{ $item->role }}</span></td><td>@if($item->id !== auth()->id())<div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center"><form class="role-form" method="POST" action="{{ route('admin.users.role', $item->id) }}">@csrf @method('PUT')<select name="role"><option value="user" @selected($item->role !== 'admin')>Pengguna</option><option value="admin" @selected($item->role === 'admin')>Admin</option></select><button class="button secondary">Simpan</button></form>@if($item->role !== 'admin')<form method="POST" action="{{ route('admin.users.destroy', $item->id) }}" onsubmit="return confirm('Hapus akun pengguna ini?')" style="margin:0">@csrf @method('DELETE')<button class="button danger">Hapus</button></form>@endif</div>@else<span class="pill neutral">Akun aktif</span>@endif</td></tr>@empty<tr><td colspan="4">Belum ada akun.</td></tr>@endforelse</tbody></table></div>
            @include('partials.pagination-simple', ['paginator' => $users, 'anchor' => 'pengguna-admin', 'label' => 'akun pengguna'])
        </section>

        <section class="panel" id="pengumuman-admin" data-panel-title="Notifikasi &amp; Pengumuman">
            <div class="panel-head"><div><h2>Notifikasi &amp; pengumuman</h2><p class="hint">Pengumuman global akan dikirim ke seluruh pengguna yang mengaktifkan notifikasi.</p></div></div>
            <details class="create-box"><summary>＋ Kirim pengumuman global</summary><form method="POST" action="{{ route('admin.announcements.store') }}">@csrf<div class="form-grid"><label class="field">Judul<input name="title" required maxlength="255"></label><label class="field">Jenis<input name="type" value="Informasi" required maxlength="50"></label><label class="field full">Pesan<textarea name="message" required maxlength="5000"></textarea></label></div><div class="form-actions"><button class="button">Kirim pengumuman</button></div></form></details>
            <div class="record-list">@forelse($notifications as $item)<article class="record"><div class="record-top"><div><div class="pill-row"><strong>{{ $item->title }}</strong><span class="pill neutral">{{ $item->type }}</span></div><div class="record-meta">{{ $item->user_id ? 'Pengguna #'.$item->user_id : 'Semua pengguna' }} · {{ $item->created_at }}</div><p style="margin:7px 0 0;font-size:13px;line-height:1.5">{{ $item->message }}</p></div><form method="POST" action="{{ route('admin.notifications.destroy', $item->id) }}" onsubmit="return confirm('Hapus notifikasi ini?')">@csrf @method('DELETE')<button class="button danger">Hapus</button></form></div></article>@empty<p class="empty">Belum ada notifikasi.</p>@endforelse</div>
            @include('partials.pagination-simple', ['paginator' => $notifications, 'anchor' => 'pengumuman-admin', 'label' => 'notifikasi'])
        </section>
    </main>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(() => {
    const search = document.getElementById('adminNavSearch');
    const nav = document.getElementById('adminNavLinks');
    const empty = document.getElementById('adminNavEmpty');
    const heading = document.getElementById('activeSectionHeading');
    const toggleAllBtn = document.getElementById('toggleAllPanels');
    const mainScroll = document.getElementById('adminMainScroll');
    const tabLinks = [...(nav?.querySelectorAll('a[data-tab]') ?? [])];
    const panels = [...document.querySelectorAll('.admin-main .panel[id]')];
    let showAllMode = false;

    const activateTab = (id, scrollTop = true) => {
        const targetPanel = panels.find(p => p.id === id) || panels[0];
        if (!targetPanel) return;

        showAllMode = false;
        toggleAllBtn.textContent = 'Tampilkan semua bagian';

        panels.forEach(panel => {
            panel.hidden = panel.id !== targetPanel.id;
        });

        tabLinks.forEach(link => {
            link.classList.toggle('active', link.dataset.tab === targetPanel.id);
        });

        if (heading) {
            heading.textContent = targetPanel.dataset.panelTitle || 'Kelola SIGANA';
        }

        if (history.replaceState) {
            history.replaceState(null, '', `#${targetPanel.id}`);
        }

        if (scrollTop && mainScroll) {
            mainScroll.scrollTo({ top: 0, behavior: 'smooth' });
        }

        if (targetPanel.id === 'evakuasi-admin' && window.__siganaEvacMap) {
            setTimeout(() => window.__siganaEvacMap.invalidateSize(), 150);
        }
    };

    toggleAllBtn?.addEventListener('click', () => {
        showAllMode = !showAllMode;
        if (showAllMode) {
            panels.forEach(p => { p.hidden = false; });
            tabLinks.forEach(l => l.classList.remove('active'));
            if (heading) heading.textContent = 'Semua Bagian Pengelolaan';
            toggleAllBtn.textContent = 'Kembali ke mode tab';
            if (window.__siganaEvacMap) {
                setTimeout(() => window.__siganaEvacMap.invalidateSize(), 150);
            }
        } else {
            const currentHash = window.location.hash.replace('#', '');
            activateTab(currentHash || 'bencana-admin', false);
        }
    });

    tabLinks.forEach(link => {
        link.addEventListener('click', event => {
            event.preventDefault();
            activateTab(link.dataset.tab);
        });
    });

    document.querySelectorAll('[data-tab-jump]').forEach(el => {
        el.addEventListener('click', event => {
            event.preventDefault();
            activateTab(el.dataset.tabJump);
        });
    });

    search?.addEventListener('input', () => {
        const term = search.value.trim().toLocaleLowerCase('id');
        let visible = 0;
        tabLinks.forEach(link => {
            const matches = link.textContent.toLocaleLowerCase('id').includes(term);
            link.hidden = !matches;
            if (matches) visible++;
        });
        if (empty) empty.hidden = visible > 0;
    });

    const initialHash = window.location.hash.replace('#', '');
    activateTab(initialHash || 'bencana-admin', false);

    window.addEventListener('hashchange', () => {
        const hash = window.location.hash.replace('#', '');
        if (hash && panels.some(p => p.id === hash)) {
            activateTab(hash);
        }
    });
})();
</script>
<script>
document.querySelectorAll('[data-verification-details]').forEach((details) => {
    details.addEventListener('toggle', () => {
        if (!details.open) return;
        const block = details.querySelector('[data-verification-map]');
        if (!block || block.dataset.mapInitialized === 'true') return;

        const mapElement = block.querySelector('.verification-map');
        const approveForm = block.querySelector('.verification-approve-form');
        const latitudeInput = approveForm.querySelector('[name="latitude"]');
        const longitudeInput = approveForm.querySelector('[name="longitude"]');
        const readout = block.querySelector('[data-coordinate-readout]');
        const existingLatitude = Number(block.dataset.latitude);
        const existingLongitude = Number(block.dataset.longitude);
        const hasExistingPoint = block.dataset.latitude !== '' && block.dataset.longitude !== ''
            && Number.isFinite(existingLatitude) && Number.isFinite(existingLongitude);
        const map = L.map(mapElement).setView(
            hasExistingPoint ? [existingLatitude, existingLongitude] : [-2.5, 118],
            hasExistingPoint ? 10 : 4
        );

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let marker = hasExistingPoint ? L.marker([existingLatitude, existingLongitude]).addTo(map) : null;
        map.on('click', (event) => {
            const { lat, lng } = event.latlng;
            if (marker) marker.setLatLng(event.latlng);
            else marker = L.marker(event.latlng).addTo(map);

            latitudeInput.value = lat.toFixed(7);
            longitudeInput.value = lng.toFixed(7);
            readout.textContent = `Titik dipilih: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        });

        block.dataset.mapInitialized = 'true';
        window.setTimeout(() => map.invalidateSize(), 100);
    });
});
</script>
<script>
(function () {
    const mapElement = document.getElementById('evacuationPointPicker');
    const latitudeInput = document.getElementById('evacuationLatitude');
    const longitudeInput = document.getElementById('evacuationLongitude');
    const status = document.getElementById('evacuationPointPickerStatus');
    if (!mapElement || !latitudeInput || !longitudeInput || !window.L) return;

    const hasCoordinates = latitudeInput.value !== '' && longitudeInput.value !== '';
    const initial = hasCoordinates ? [Number(latitudeInput.value), Number(longitudeInput.value)] : [-2.5, 118];
    const map = L.map(mapElement).setView(initial, hasCoordinates ? 15 : 5);
    window.__siganaEvacMap = map;

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = null;
    function setMarker(latitude, longitude, updateInputs) {
        if (!Number.isFinite(latitude) || !Number.isFinite(longitude)
            || latitude < -90 || latitude > 90 || longitude < -180 || longitude > 180) return;
        if (updateInputs) {
            latitudeInput.value = latitude.toFixed(7);
            longitudeInput.value = longitude.toFixed(7);
        }
        if (!marker) marker = L.marker([latitude, longitude], { draggable: true }).addTo(map);
        else marker.setLatLng([latitude, longitude]);
        marker.off('dragend').on('dragend', event => {
            const point = event.target.getLatLng();
            setMarker(point.lat, point.lng, true);
        });
        status.textContent = `Koordinat posko: ${latitude.toFixed(6)}, ${longitude.toFixed(6)}. Geser penanda untuk menyesuaikan.`;
    }

    if (hasCoordinates) setMarker(initial[0], initial[1], false);
    map.on('click', event => setMarker(event.latlng.lat, event.latlng.lng, true));
    [latitudeInput, longitudeInput].forEach(input => input.addEventListener('change', () => {
        if (latitudeInput.value === '' || longitudeInput.value === '') return;
        const latitude = Number(latitudeInput.value);
        const longitude = Number(longitudeInput.value);
        setMarker(latitude, longitude, false);
        if (latitude >= -90 && latitude <= 90 && longitude >= -180 && longitude <= 180) {
            map.setView([latitude, longitude], Math.max(map.getZoom(), 14));
        }
    }));

    mapElement.closest('details')?.addEventListener('toggle', () => {
        setTimeout(() => map.invalidateSize(), 150);
    });
})();
</script>
</body>
</html>
