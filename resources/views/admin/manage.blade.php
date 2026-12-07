<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola SIGANA | Admin</title>
    <link rel="stylesheet" href="{{ asset('css/sigana-theme.css') }}?v=11">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        :root { --teal:#105461; --teal2:#174f5a; --page:#f3f5f2; --line:#dfe7e4; --text:#17343a; --muted:#718287; --red:#c84b37; }
        * { box-sizing:border-box; }
        html { scroll-behavior:smooth; scroll-padding-top:18px; }
        body { margin:0; background:var(--page); color:var(--text); font-family:Arial,sans-serif; }
        header { position:sticky; top:0; z-index:5000; isolation:isolate; display:flex; align-items:center; justify-content:space-between; gap:16px; padding:14px clamp(16px,4vw,50px); background:var(--teal); color:white; box-shadow:0 3px 14px #183d4420; }
        .brand strong { font-size:18px; letter-spacing:.04em; }.brand span { display:block; margin-top:4px; color:#d2e4e5; font-size:12px; }
        .header-actions { display:flex; align-items:center; gap:10px; }.header-actions a,.header-actions button { padding:10px 13px; border:1px solid #ffffff70; border-radius:9px; background:transparent; color:white; text-decoration:none; font:inherit; cursor:pointer; }
        .shell { position:relative; z-index:0; display:grid; grid-template-columns:225px minmax(0,1fr); gap:24px; width:min(1500px,100%); margin:0 auto; padding:24px; }
        .admin-nav { align-self:start; position:sticky; top:84px; display:grid; gap:7px; padding:12px; border:1px solid var(--line); border-radius:15px; background:white; }
        .admin-nav a { padding:11px 12px; border-radius:9px; color:var(--text); font-size:13px; text-decoration:none; } .admin-nav a:hover { background:#eaf2f1; color:var(--teal); }
        main { min-width:0; }.page-title { margin:0; font-size:30px; }.lead { margin:8px 0 22px; color:var(--muted); }
        .stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; margin-bottom:22px; }.stat,.panel { border:1px solid var(--line); border-radius:14px; background:white; }.stat { padding:17px; }.stat span { color:var(--muted); font-size:12px; }.stat strong { display:block; margin-top:8px; color:var(--teal); font-size:25px; }
        .panel { margin:0 0 20px; padding:20px; scroll-margin-top:84px; }.panel-head { display:flex; align-items:flex-start; justify-content:space-between; gap:12px; margin-bottom:15px; }.panel h2 { margin:0; font-size:19px; }.panel p.hint { margin:6px 0 0; color:var(--muted); font-size:12px; line-height:1.5; }
        .create-box { margin-bottom:15px; padding:15px; border:1px solid var(--line); border-radius:12px; background:#fbfcfb; }.create-box summary,.record summary { cursor:pointer; color:var(--teal); font-weight:700; font-size:13px; }.create-box form,.record form { margin-top:13px; }
        .form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:11px; }.field { display:grid; gap:6px; font-size:12px; font-weight:600; }.field.full { grid-column:1/-1; }.field input,.field select,.field textarea { width:100%; min-height:39px; padding:9px 11px; border:1px solid var(--line); border-radius:8px; background:#fff; color:var(--text); font:inherit; font-weight:400; }.field textarea { min-height:85px; resize:vertical; }.field small { color:var(--muted); font-weight:400; }
        .button { display:inline-flex; align-items:center; justify-content:center; min-height:38px; padding:9px 14px; border:0; border-radius:8px; background:var(--teal); color:#fff; font:inherit; font-size:12px; font-weight:700; text-decoration:none; cursor:pointer; }.button.secondary { border:1px solid var(--line); background:#fff; color:var(--teal); }.button.danger { background:#fff2ef; color:var(--red); }.form-actions { display:flex; flex-wrap:wrap; gap:8px; margin-top:12px; }
        .flash { margin:0 0 16px; padding:12px 14px; border:1px solid #b9dfca; border-radius:9px; background:#effaf2; color:#246c42; font-size:13px; }.errors { margin:0 0 16px; padding:12px 14px 12px 34px; border:1px solid #f1c5bb; border-radius:9px; background:#fff4f1; color:#a63827; font-size:13px; }
        .record-list { display:grid; gap:9px; }.record { padding:13px; border:1px solid var(--line); border-radius:11px; }.record-top { display:flex; justify-content:space-between; gap:12px; align-items:flex-start; }.record-top strong { font-size:13px; }.record-meta { margin-top:5px; color:var(--muted); font-size:11px; }.record details { margin-top:10px; }.record textarea { min-height:75px; }.record .delete-form { display:inline; margin:0; }.empty { padding:14px; border:1px dashed var(--line); border-radius:10px; color:var(--muted); font-size:13px; text-align:center; }
        .role-form { display:flex; gap:7px; align-items:center; }.role-form select { padding:8px; border:1px solid var(--line); border-radius:7px; background:white; }.table-wrap { overflow-x:auto; }table { width:100%; border-collapse:collapse; font-size:12px; }th,td { padding:10px 8px; border-bottom:1px solid var(--line); text-align:left; vertical-align:middle; }th { color:var(--muted); font-weight:600; white-space:nowrap; }.status-pill { display:inline-block; padding:5px 8px; border-radius:999px; background:#e8f3f2; color:var(--teal); font-size:11px; }
        .record-pagination { display:flex; align-items:center; justify-content:space-between; gap:10px; margin:12px 0 2px; }
        .record-pagination a,.record-pagination span { display:inline-flex; min-height:36px; align-items:center; padding:0 12px; border:1px solid var(--line); border-radius:9px; background:white; color:var(--text); font-size:12px; text-decoration:none; }
        .record-pagination span { border-color:transparent; background:transparent; color:var(--muted); }
        .panel { scroll-margin-top:90px; }
.verification-map-block { position:relative; z-index:0; isolation:isolate; overflow:hidden; margin:14px 0; padding:14px; border:1px solid var(--line); border-radius:12px; background:#f8fbfa; }
.verification-map-block p { margin:0 0 10px; color:var(--muted); font-size:12px; line-height:1.5; }
.verification-map { position:relative; z-index:0; width:100%; height:280px; overflow:hidden; border:1px solid var(--line); border-radius:10px; background:#e4eff0; }
.verification-map-block .map-coordinate-readout { margin:9px 0 0; color:var(--teal); font-weight:700; }
.leaflet-container { z-index:0 !important; }
.leaflet-control-container,.leaflet-top,.leaflet-bottom { z-index:10 !important; }
        @media(max-width:950px) { .shell { grid-template-columns:1fr; padding:16px; } .admin-nav { position:static; display:block; } .admin-nav-links { display:flex; gap:4px; overflow-x:auto; } .admin-nav a { flex:0 0 auto; white-space:nowrap; }.stats { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        @media(max-width:560px) { header { align-items:flex-start; }.header-actions { flex-direction:column; align-items:stretch; }.stats,.form-grid { grid-template-columns:1fr; }.field.full { grid-column:auto; }.panel { padding:14px; }.page-title { font-size:25px; } }
        .header-actions { flex-wrap:wrap; min-width:0; }
        .header-actions form { min-width:0; margin:0; }
        .header-actions a,.header-actions button { display:inline-flex; min-height:40px; align-items:center; justify-content:center; white-space:nowrap; }
        .evacuation-link-form { display:flex; align-items:flex-end; flex-wrap:wrap; gap:9px; margin-top:12px; }
        .evacuation-link-form .field { flex:1 1 320px; margin:0; }
        @media(max-width:760px) {
            header { flex-wrap:wrap; gap:12px; }
            .brand { width:100%; }
            .header-actions { display:grid; width:100%; grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px; }
            .header-actions a,.header-actions form,.header-actions button { width:100%; }
            .header-actions form { grid-column:1/-1; }
        }
        @media(max-width:560px) { .header-actions { flex-direction:initial; align-items:initial; }.evacuation-link-form .button { width:100%; } }
    </style>
    <script src="{{ asset('js/sigana-theme.js') }}?v=4" defer></script>
    <style>
        .admin-shell { width:min(1560px,100%); grid-template-columns:245px minmax(0,1fr); gap:20px; padding:24px clamp(16px,2.5vw,34px); }
        .brand { display:flex; align-items:center; gap:12px; }
        .brand img { display:block; flex:0 0 42px; border:2px solid rgb(255 255 255 / 30%); border-radius:12px; background:#fff; object-fit:cover; }
        .admin-nav { z-index:20; max-height:calc(100vh - 106px); overflow:auto; border-color:#dfe8eb; border-radius:16px; box-shadow:0 10px 30px rgb(24 47 59 / 5%); }
        .admin-nav-title { margin:2px 10px 5px; color:#788889; font-size:10px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }
        .admin-nav-search { width:100%; min-height:39px; margin-bottom:5px; padding:8px 10px; border:1px solid #dfe8eb; border-radius:9px; color:#19373d; font:inherit; font-size:12px; }
        .admin-nav-links { display:grid; gap:4px; }
        .admin-nav-links a { display:flex; align-items:center; min-height:39px; gap:9px; padding:8px 10px; border:1px solid transparent; border-radius:9px; color:#36515b; font-weight:600; }
        .admin-nav-links a::before { width:7px; height:7px; flex:0 0 7px; border-radius:50%; background:#b8c9cc; content:""; }
        .admin-nav-links a:hover,.admin-nav-links a[aria-current="location"] { border-color:#d5e6e6; background:#eef6f5; color:#105461; }
        .admin-nav-links a[aria-current="location"]::before { background:#159a9c; box-shadow:0 0 0 3px #d7eeee; }
        .admin-nav-empty { margin:7px 10px 2px; color:#718287; font-size:12px; }
        .admin-main { padding-bottom:60px; }
        .admin-intro { display:flex; align-items:flex-end; justify-content:space-between; gap:16px; margin-bottom:21px; }
        .admin-intro .lead { max-width:680px; margin-bottom:0; line-height:1.6; }
        .stats { gap:13px; }
        .stat-link { display:block; min-width:0; color:inherit; text-decoration:none; }
        .stat { min-height:110px; border-radius:15px; transition:transform .16s ease,box-shadow .16s ease,border-color .16s ease; }
        .stat-link:hover .stat { transform:translateY(-2px); border-color:#a9cdce; box-shadow:0 12px 24px rgb(16 84 97 / 8%); }
        .stat small { display:block; margin-top:8px; color:#087f8b; font-size:11px; font-weight:700; }
        .panel { padding:clamp(16px,2vw,23px); border-radius:16px; box-shadow:0 8px 28px rgb(24 47 59 / 4%); }
        .panel-head { align-items:center; padding-bottom:13px; border-bottom:1px solid #edf1f0; }
        .panel-head h2 { letter-spacing:-.02em; }
        .create-box { background:#f8fbfa; }
        .create-box summary,.record summary { display:flex; align-items:center; min-height:38px; }
        .record-list { gap:11px; }
        .record { border-radius:13px; }
        .record-meta { font-size:12px; line-height:1.55; }
        .button { min-height:40px; border-radius:9px; transition:transform .15s ease,background .15s ease; }
        .button:hover { transform:translateY(-1px); }
        .button.danger { border:1px solid #f2d5ce; }
        .table-wrap { border:1px solid #e5ecea; border-radius:12px; }
        table { min-width:640px; }
        th { background:#f7faf9; }
        .status-pill { font-weight:700; }
        html[data-theme="dark"] .admin-nav { border-color:var(--sigana-line); background:var(--sigana-surface); }
        html[data-theme="dark"] .admin-nav-title,.admin-nav-empty { color:var(--sigana-muted); }
        html[data-theme="dark"] .admin-nav-search { border-color:var(--sigana-line); background:var(--sigana-surface-soft); color:var(--sigana-text); }
        html[data-theme="dark"] .admin-nav-links a { color:var(--sigana-text); }
        html[data-theme="dark"] .admin-nav-links a:hover,html[data-theme="dark"] .admin-nav-links a[aria-current="location"] { background:var(--sigana-surface-soft); }
        @media(max-width:950px) { .admin-shell { grid-template-columns:1fr; gap:14px; } .admin-nav { max-height:none; } .admin-nav-title { margin-top:0; } .admin-nav-links { flex-direction:row; } }
        @media(max-width:760px) { .admin-intro { align-items:flex-start; flex-direction:column; } }
        @media(max-width:560px) { .admin-shell { padding:12px; } .stats { gap:8px; } .stat { min-height:94px; padding:13px; } .stat strong { font-size:22px; } .panel { scroll-margin-top:20px; } }
    </style>
</head>
<body>
<header>
    <div class="brand"><img src="{{ asset('images/sigana-logo.jpg') }}" alt="" width="42" height="42"><div><strong>SIGANA · PANEL ADMIN</strong><span>Masuk sebagai {{ auth()->user()->name }}</span></div></div>
    <div class="header-actions"><a href="{{ route('admin.dashboard') }}">Ringkasan</a><a href="{{ route('peta.index') }}">Peta kejadian</a><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form></div>
</header>
<div class="shell admin-shell">
    <aside class="admin-nav" aria-label="Navigasi pengelolaan">
        <p class="admin-nav-title">Menu pengelolaan</p>
        <input class="admin-nav-search" id="adminNavSearch" type="search" placeholder="Cari bagian admin..." aria-label="Cari bagian admin">
        <nav class="admin-nav-links" id="adminNavLinks">
            <a href="#bencana-admin">Berita &amp; laporan bencana</a>
            <a href="#kategori-admin">Kategori bencana</a>
            <a href="#evakuasi-admin">Titik evakuasi</a>
            <a href="#pantau-air-admin">Pantau ketinggian air</a>
            <a href="#tips-admin">Tips keselamatan</a>
            <a href="#kontak-admin">Nomor darurat</a>
            <a href="#informasi-admin">Informasi umum</a>
            <a href="#pengguna-admin">Akun &amp; role</a>
            <a href="#pengumuman-admin">Notifikasi</a>
        </nav>
        <p class="admin-nav-empty" id="adminNavEmpty" hidden>Bagian tidak ditemukan.</p>
    </aside>
    <main class="admin-main">
        <div class="admin-intro"><div><h1 class="page-title">Kelola SIGANA</h1>
        <p class="lead">Tinjau laporan masuk, kelola data, dan pantau aktivitas dari satu halaman.</p></div></div>
        @if(session('status'))<p class="flash" role="status">{{ session('status') }}</p>@endif
        @if($errors->any())<ul class="errors">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
        <section class="stats" aria-label="Ringkasan data">
            <a class="stat-link" href="#pengguna-admin"><article class="stat"><span>Pengguna terdaftar</span><strong>{{ $stats['users'] }}</strong><small>Kelola akun →</small></article></a>
            <a class="stat-link" href="#bencana-admin"><article class="stat"><span>Berita bencana</span><strong>{{ $stats['disasters'] }}</strong><small>Buka data bencana →</small></article></a>
            <a class="stat-link" href="#bencana-admin"><article class="stat"><span>Menunggu verifikasi</span><strong>{{ $stats['pending_reports'] }}</strong><small>Tinjau laporan →</small></article></a>
            <a class="stat-link" href="#kategori-admin"><article class="stat"><span>Kategori fokus</span><strong>{{ $stats['categories'] }}</strong><small>Lihat kategori →</small></article></a>
        </section>

        <section class="panel" id="bencana-admin">
            <div class="panel-head"><div><h2>Berita &amp; laporan bencana</h2><p class="hint">Tinjau laporan pengguna, ubah status, atau buat berita resmi.</p></div></div>
            <details class="create-box"><summary>＋ Tambah berita bencana</summary>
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
                    <article class="record"><div class="record-top"><div><strong>{{ $item->title }}</strong><div class="record-meta">{{ $item->category_name ?: 'Tanpa kategori' }} · {{ $item->location }} · {{ $item->status }}</div><div class="record-meta">Verifikasi: <strong>{{ $item->verification_status }}</strong></div></div><span class="status-pill">#{{ $item->id }}</span></div>
                        <details data-verification-details><summary>Verifikasi / edit berita</summary>
                            <div class="verification-map-block" data-verification-map data-latitude="{{ $item->latitude ?? '' }}" data-longitude="{{ $item->longitude ?? '' }}">
                                <p><strong>Lokasi dari pelapor:</strong> {{ $item->location }}<br>Pilih titik kejadian yang tepat pada peta sebelum menyetujui laporan.</p>
                                <div class="verification-map" id="verification-map-{{ $item->id }}" aria-label="Peta untuk memilih titik lokasi bencana"></div>
                                <p class="map-coordinate-readout" data-coordinate-readout>@if($item->latitude !== null && $item->longitude !== null) Titik tersimpan: {{ $item->latitude }}, {{ $item->longitude }} @else Belum ada titik lokasi dipilih. @endif</p>
                                <div class="form-actions">
                                    <form class="verification-approve-form" method="POST" action="{{ route('admin.disasters.verify', $item->id) }}">@csrf @method('PUT')<input type="hidden" name="verification_status" value="Disetujui"><input type="hidden" name="latitude" value="{{ $item->latitude ?? '' }}"><input type="hidden" name="longitude" value="{{ $item->longitude ?? '' }}"><button class="button">Setujui &amp; tampilkan</button></form>
                                    <form method="POST" action="{{ route('admin.disasters.verify', $item->id) }}" onsubmit="return confirm('Tolak atau sembunyikan laporan ini dari pengguna?')">@csrf @method('PUT')<input type="hidden" name="verification_status" value="Ditolak"><button class="button danger">Tolak / sembunyikan</button></form>
                                </div>
                            </div><form method="POST" action="{{ route('admin.disasters.update', $item->id) }}" enctype="multipart/form-data">@csrf @method('PUT')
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
                            </div><div class="form-actions"><button class="button">Simpan perubahan</button></div>
                        </form><form class="delete-form" method="POST" action="{{ route('admin.disasters.destroy', $item->id) }}" onsubmit="return confirm('Hapus berita bencana ini?')">@csrf @method('DELETE')<button class="button danger">Hapus berita</button></form></details>
                    </article>
                @empty<p class="empty">Belum ada berita bencana.</p>@endforelse
            </div>
            @include('partials.pagination-simple', ['paginator' => $disasters, 'anchor' => 'bencana-admin', 'label' => 'laporan bencana'])
        </section>

        <section class="panel" id="kategori-admin"><div class="panel-head"><div><h2>Kategori fokus SIGANA</h2><p class="hint">SIGANA saat ini berfokus pada Banjir dan Gempa. Kategori lain tetap tersimpan di database, tetapi tidak ditampilkan.</p></div></div>
            <div class="record-list">@forelse($categories as $item)<article class="record"><div class="record-top"><div><strong>{{ $item->name }}</strong><div class="record-meta">{{ $item->description }}</div></div></div></article>@empty<p class="empty">Kategori Banjir dan Gempa belum tersedia di database.</p>@endforelse</div>
        </section>

        <section class="panel" id="evakuasi-admin"><div class="panel-head"><div><h2>Titik evakuasi resmi</h2><p class="hint">Hanya masukkan tempat evakuasi yang dikonfirmasi BPBD/pemerintah setempat, beserta koordinat dan sumber konfirmasinya. SIGANA akan memilih rute dari daftar aktif yang sesuai jenis bencana.</p></div></div>
            @unless($hasEvacuationPoints)
                <p class="empty">Tabel titik evakuasi belum dibuat. Jalankan skrip <code>database/migrations/create_evacuation_points.sql</code> di Supabase SQL Editor terlebih dahulu.</p>
            @endunless
            @if($hasEvacuationPoints)
            <details class="create-box"><summary>＋ Tambah titik evakuasi</summary>
                <form method="POST" action="{{ route('admin.evacuation-points.store') }}">@csrf
                    <div class="form-grid">
                        <label class="field">Nama tempat<input name="name" maxlength="180" required placeholder="Contoh: Posko Evakuasi Kecamatan"></label>
                        <label class="field full">Kejadian yang menjadi tujuan evakuasi<select name="disaster_id" required><option value="">Pilih kejadian terverifikasi</option>@foreach($evacuationDisasters as $disaster)<option value="{{ $disaster->id }}" @selected((string)old('disaster_id') === (string)$disaster->id)>{{ $disaster->category }} · {{ $disaster->title }} — {{ $disaster->location }}</option>@endforeach</select></label>
                        <label class="field full">Alamat<input name="address" maxlength="255" required></label>
                        <label class="field">Latitude<input id="evacuationLatitude" type="number" name="latitude" step="any" min="-90" max="90" required></label>
                        <label class="field">Longitude<input id="evacuationLongitude" type="number" name="longitude" step="any" min="-180" max="180" required></label>
                        <div class="field full"><span>Pilih lokasi posko pada peta</span><div id="evacuationPointPicker" role="application" aria-label="Peta untuk memilih lokasi posko evakuasi" style="height:320px;width:100%;border:1px solid #dce7e4;border-radius:12px;overflow:hidden;background:#e8f2f2"></div><small id="evacuationPointPickerStatus" style="color:#718286;font-weight:400">Klik peta untuk mengisi koordinat posko. Koordinat tetap bisa disesuaikan lewat kolom di atas.</small></div>
                        <label class="field">Kapasitas orang (opsional)<input type="number" name="capacity" min="1" max="2000000"></label>
                        <label class="field">Sumber konfirmasi resmi<input name="source" maxlength="255" required placeholder="Nama BPBD / URL pengumuman resmi"></label>
                        <label class="field">Terakhir dikonfirmasi<input type="date" name="verified_at" max="{{ now()->toDateString() }}" value="{{ now()->toDateString() }}" required></label>
                    </div>
                    <div class="form-actions"><button class="button">Simpan titik resmi</button></div>
                </form>
            </details>
            <div class="record-list">
            <?php if ($evacuationPoints->isEmpty()): ?>
                <p class="empty">Belum ada tujuan resmi. Rute otomatis belum tersedia sampai admin menambahkan titik yang sudah dikonfirmasi.</p>
            <?php else: foreach ($evacuationPoints as $item): ?>
                <article class="record"><div class="record-top"><div><strong>{{ $item->name }}</strong><div class="record-meta">{{ $item->address }} · {{ ucfirst($item->hazard_type) }} · {{ $item->latitude }}, {{ $item->longitude }}{{ $item->capacity ? ' · kapasitas ' . number_format($item->capacity, 0, ',', '.') . ' orang' : '' }}</div><div class="record-meta">Sumber: {{ $item->source }} · Dikonfirmasi: {{ $item->verified_at }}</div><div class="record-meta">Kejadian: {{ $item->disaster_title ?: 'Belum dikaitkan ke kejadian' }}</div></div><form method="POST" action="{{ route('admin.evacuation-points.destroy', $item->id) }}" onsubmit="return confirm('Hapus titik ini dari daftar rekomendasi evakuasi?')">@csrf @method('DELETE')<button class="button danger">Hapus</button></form></div><form class="evacuation-link-form" method="POST" action="{{ route('admin.evacuation-points.update', $item->id) }}">@csrf @method('PUT')<label class="field">Kaitkan dengan kejadian<select name="disaster_id" required><option value="">Pilih kejadian terverifikasi</option>@foreach($evacuationDisasters as $disaster)<option value="{{ $disaster->id }}" @selected((string)$item->disaster_id === (string)$disaster->id)>{{ $disaster->category }} · {{ $disaster->title }} — {{ $disaster->location }}</option>@endforeach</select></label><button class="button">Simpan keterkaitan</button></form></article>
            <?php endforeach; endif; ?>
            </div>
            @include('partials.pagination-simple', ['paginator' => $evacuationPoints, 'anchor' => 'evakuasi-admin', 'label' => 'titik evakuasi'])
            @endif
        </section>

        <section class="panel" id="pantau-air-admin">
            <div class="panel-head"><div><h2>Data Pantau Air</h2><p class="hint">Hasil analisis yang berhasil langsung tercatat dan tampil kepada pengguna. Status tersimpan otomatis bukan berarti hasil sudah diverifikasi petugas; perkiraan AI tetap perlu dipahami sebagai informasi awal.</p></div></div>
            @unless($hasWaterLevelReports)
                <p class="empty">Tabel pengukuran air belum tersedia. Jalankan <code>database/migrations/create_water_level_reports.sql</code> di Supabase SQL Editor.</p>
            @else
                <div class="record-list">
                    @forelse($waterLevelReports as $item)
                        <article class="record">
                            <div class="record-top"><div><strong>{{ $item->location_name ?: 'Lokasi tidak dicantumkan' }} · perkiraan {{ number_format((float)$item->water_level_cm, 1, ',', '.') }} cm</strong><div class="record-meta">{{ $item->reporter_name }} · Foto dikirim {{ \Illuminate\Support\Carbon::parse($item->measured_at)->locale('id')->translatedFormat('j M Y, H.i') }} WIB · {{ $item->verification_status === 'Disetujui' && empty($item->reviewed_at) ? 'Tersimpan otomatis' : $item->verification_status }}</div><div class="record-meta">Patokan: {{ $item->measurement_reference ?? 'Tidak tercatat' }} · Keyakinan AI: {{ $item->measurement_confidence ?? 'Tidak tercatat' }}</div><div class="record-meta">{{ $item->disaster_title ?: 'Analisis foto mandiri' }} · {{ $item->notes ?: 'Tanpa catatan tambahan' }}</div>@if($item->latitude !== null && $item->longitude !== null)<div class="record-meta">Koordinat: {{ $item->latitude }}, {{ $item->longitude }}</div>@endif<a href="{{ route('water-level.photo', $item->id) }}" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer">Lihat foto patokan ↗</a>@if($item->latitude !== null && $item->longitude !== null) · <a href="https://www.google.com/maps?q={{ $item->latitude }},{{ $item->longitude }}" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer">Periksa lokasi di peta ↗</a>@endif</div></div>
                            @if($item->verification_status === 'Menunggu')
                                <div class="form-actions">
                                    <form method="POST" action="{{ route('admin.water-level-reports.review', $item->id) }}">@csrf @method('PUT')<input type="hidden" name="verification_status" value="Disetujui"><button class="button">Setujui</button></form>
                                    <form method="POST" action="{{ route('admin.water-level-reports.review', $item->id) }}" onsubmit="return confirm('Tolak pengukuran ini?')">@csrf @method('PUT')<input type="hidden" name="verification_status" value="Ditolak"><button class="button danger">Tolak</button></form>
                                </div>
                            @endif
                        </article>
                    @empty
                        <p class="empty">Belum ada pengukuran yang dikirim pengguna.</p>
                    @endforelse
                </div>
                @include('partials.pagination-simple', ['paginator' => $waterLevelReports, 'anchor' => 'pantau-air-admin', 'label' => 'pengukuran air'])
            @endunless
        </section>

        <section class="panel" id="tips-admin"><div class="panel-head"><div><h2>Tips keselamatan</h2><p class="hint">Konten ini tampil pada halaman Tips &amp; darurat.</p></div></div>
            <details class="create-box"><summary>＋ Tambah tips</summary><form method="POST" action="{{ route('admin.tips.store') }}">@csrf<div class="form-grid"><label class="field">Judul<input name="title" required maxlength="255"></label><label class="field">Kategori<select name="category_id"><option value="">Panduan umum</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></label><label class="field">Tahap<select name="phase"><option>Sebelum</option><option>Saat</option><option>Sesudah</option></select></label><label class="field">Referensi gambar (opsional)<input name="image" maxlength="255" placeholder="URL atau path gambar"></label><label class="field full">Isi tips<textarea name="content" required maxlength="10000"></textarea></label></div><div class="form-actions"><button class="button">Tambah tips</button></div></form></details>
            <div class="record-list">@forelse($tips as $item)<article class="record"><div class="record-top"><div><strong>{{ $item->title }}</strong><div class="record-meta">{{ $item->category_name ?: 'Panduan umum' }} · {{ $item->phase }}</div></div></div><details><summary>Edit tips</summary><form method="POST" action="{{ route('admin.tips.update', $item->id) }}">@csrf @method('PUT')<div class="form-grid"><label class="field">Judul<input name="title" value="{{ $item->title }}" required></label><label class="field">Kategori<select name="category_id"><option value="">Panduan umum</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected($item->category_id == $category->id)>{{ $category->name }}</option>@endforeach</select></label><label class="field">Tahap<select name="phase">@foreach(['Sebelum','Saat','Sesudah'] as $phase)<option @selected($item->phase === $phase)>{{ $phase }}</option>@endforeach</select></label><label class="field">Referensi gambar<input name="image" value="{{ $item->image }}"></label><label class="field full">Isi<textarea name="content" required>{{ $item->content }}</textarea></label></div><div class="form-actions"><button class="button">Simpan perubahan</button></div></form><form class="delete-form" method="POST" action="{{ route('admin.tips.destroy', $item->id) }}" onsubmit="return confirm('Hapus tips ini?')">@csrf @method('DELETE')<button class="button danger">Hapus tips</button></form></details></article>@empty<p class="empty">Belum ada tips.</p>@endforelse</div>
            @include('partials.pagination-simple', ['paginator' => $tips, 'anchor' => 'tips-admin', 'label' => 'tips keselamatan'])
        </section>

        <section class="panel" id="kontak-admin"><div class="panel-head"><div><h2>Nomor darurat</h2><p class="hint">Pastikan nomor yang dimasukkan benar dan aktif sebelum ditampilkan ke publik.</p></div></div>
            <details class="create-box"><summary>＋ Tambah kontak darurat</summary><form method="POST" action="{{ route('admin.contacts.store') }}">@csrf<div class="form-grid"><label class="field">Nama layanan<input name="name" required maxlength="255"></label><label class="field">Instansi<input name="agency" maxlength="150"></label><label class="field">Nomor telepon<input name="phone" required maxlength="30"></label><label class="field">Alamat<input name="address" maxlength="255"></label><label class="field full">Keterangan<textarea name="description" maxlength="3000"></textarea></label></div><div class="form-actions"><button class="button">Tambah kontak</button></div></form></details>
            <div class="record-list">@forelse($contacts as $item)<article class="record"><div class="record-top"><div><strong>{{ $item->agency ?: $item->name }} · {{ $item->phone }}</strong><div class="record-meta">{{ $item->description }}</div></div></div><details><summary>Edit kontak</summary><form method="POST" action="{{ route('admin.contacts.update', $item->id) }}">@csrf @method('PUT')<div class="form-grid"><label class="field">Nama layanan<input name="name" value="{{ $item->name }}" required></label><label class="field">Instansi<input name="agency" value="{{ $item->agency }}"></label><label class="field">Nomor telepon<input name="phone" value="{{ $item->phone }}" required></label><label class="field">Alamat<input name="address" value="{{ $item->address }}"></label><label class="field full">Keterangan<textarea name="description">{{ $item->description }}</textarea></label></div><div class="form-actions"><button class="button">Simpan perubahan</button></div></form><form class="delete-form" method="POST" action="{{ route('admin.contacts.destroy', $item->id) }}" onsubmit="return confirm('Hapus nomor darurat ini?')">@csrf @method('DELETE')<button class="button danger">Hapus kontak</button></form></details></article>@empty<p class="empty">Belum ada kontak darurat.</p>@endforelse</div>
            @include('partials.pagination-simple', ['paginator' => $contacts, 'anchor' => 'kontak-admin', 'label' => 'kontak darurat'])
        </section>

        <section class="panel" id="informasi-admin"><div class="panel-head"><div><h2>Informasi umum</h2><p class="hint">Kelola artikel/informasi umum yang disimpan pada tabel general_information.</p></div></div>
            <details class="create-box"><summary>＋ Tambah informasi</summary><form method="POST" action="{{ route('admin.information.store') }}">@csrf<div class="form-grid"><label class="field">Judul<input name="title" required maxlength="255"></label><label class="field">Waktu publikasi<input type="datetime-local" name="published_at"></label><label class="field full">URL gambar (opsional)<input name="image" maxlength="255"></label><label class="field full">Isi informasi<textarea name="content" required maxlength="20000"></textarea></label></div><div class="form-actions"><button class="button">Tambah informasi</button></div></form></details>
            <div class="record-list">@forelse($information as $item)<article class="record"><div class="record-top"><div><strong>{{ $item->title }}</strong><div class="record-meta">{{ $item->published_at ?: 'Belum dijadwalkan' }}</div></div></div><details><summary>Edit informasi</summary><form method="POST" action="{{ route('admin.information.update', $item->id) }}">@csrf @method('PUT')<div class="form-grid"><label class="field">Judul<input name="title" value="{{ $item->title }}" required></label><label class="field">Waktu publikasi<input type="datetime-local" name="published_at" value="{{ $item->published_at ? \Illuminate\Support\Carbon::parse($item->published_at, 'UTC')->setTimezone('Asia/Jakarta')->format('Y-m-d\TH:i') : '' }}"></label><label class="field full">URL gambar<input name="image" value="{{ $item->image }}"></label><label class="field full">Isi<textarea name="content" required>{{ $item->content }}</textarea></label></div><div class="form-actions"><button class="button">Simpan perubahan</button></div></form><form class="delete-form" method="POST" action="{{ route('admin.information.destroy', $item->id) }}" onsubmit="return confirm('Hapus informasi ini?')">@csrf @method('DELETE')<button class="button danger">Hapus informasi</button></form></details></article>@empty<p class="empty">Belum ada informasi umum.</p>@endforelse</div>
            @include('partials.pagination-simple', ['paginator' => $information, 'anchor' => 'informasi-admin', 'label' => 'informasi umum'])
        </section>

        <section class="panel" id="pengguna-admin"><div class="panel-head"><div><h2>Akun dan role</h2><p class="hint">Promosikan pengguna tepercaya menjadi admin. Role akun yang sedang dipakai tidak dapat diubah dari panel ini.</p></div></div>
            <div class="table-wrap"><table><thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Ganti role / akun</th></tr></thead><tbody>@forelse($users as $item)<tr><td>{{ $item->name }}</td><td>{{ $item->email }}</td><td><span class="status-pill">{{ $item->role }}</span></td><td>@if($item->id !== auth()->id())<form class="role-form" method="POST" action="{{ route('admin.users.role', $item->id) }}">@csrf @method('PUT')<select name="role"><option value="user" @selected($item->role !== 'admin')>Pengguna</option><option value="admin" @selected($item->role === 'admin')>Admin</option></select><button class="button secondary">Simpan</button></form>@if($item->role !== 'admin')<form method="POST" action="{{ route('admin.users.destroy', $item->id) }}" onsubmit="return confirm('Hapus akun pengguna ini?')">@csrf @method('DELETE')<button class="button danger">Hapus akun</button></form>@endif @else<span>Akun aktif</span>@endif</td></tr>@empty<tr><td colspan="4">Belum ada akun.</td></tr>@endforelse</tbody></table></div>
            @include('partials.pagination-simple', ['paginator' => $users, 'anchor' => 'pengguna-admin', 'label' => 'akun pengguna'])
        </section>

        <section class="panel" id="pengumuman-admin"><div class="panel-head"><div><h2>Notifikasi dan pengumuman</h2><p class="hint">Pengumuman dengan user_id NULL akan terlihat untuk seluruh pengguna yang notifikasinya aktif.</p></div></div>
            <details class="create-box"><summary>＋ Kirim pengumuman global</summary><form method="POST" action="{{ route('admin.announcements.store') }}">@csrf<div class="form-grid"><label class="field">Judul<input name="title" required maxlength="255"></label><label class="field">Jenis<input name="type" value="Informasi" required maxlength="50"></label><label class="field full">Pesan<textarea name="message" required maxlength="5000"></textarea></label></div><div class="form-actions"><button class="button">Kirim pengumuman</button></div></form></details>
            <div class="record-list">@forelse($notifications as $item)<article class="record"><div class="record-top"><div><strong>{{ $item->title }}</strong><div class="record-meta">{{ $item->type }} · {{ $item->user_id ? 'Pengguna #' . $item->user_id : 'Semua pengguna' }} · {{ $item->created_at }}</div><p>{{ $item->message }}</p></div><form method="POST" action="{{ route('admin.notifications.destroy', $item->id) }}" onsubmit="return confirm('Hapus notifikasi ini?')">@csrf @method('DELETE')<button class="button danger">Hapus</button></form></div></article>@empty<p class="empty">Belum ada notifikasi.</p>@endforelse</div>
            @include('partials.pagination-simple', ['paginator' => $notifications, 'anchor' => 'pengumuman-admin', 'label' => 'notifikasi'])
        </section>
    </main>
</div>
<script>
(() => {
    const search = document.getElementById('adminNavSearch');
    const nav = document.getElementById('adminNavLinks');
    const empty = document.getElementById('adminNavEmpty');
    const links = [...(nav?.querySelectorAll('a') ?? [])];
    const activate = id => links.forEach(link => {
        if (link.hash === `#${id}`) link.setAttribute('aria-current', 'location');
        else link.removeAttribute('aria-current');
    });
    search?.addEventListener('input', () => {
        const term = search.value.trim().toLocaleLowerCase('id');
        let visible = 0;
        links.forEach(link => {
            const matches = link.textContent.toLocaleLowerCase('id').includes(term);
            link.hidden = !matches;
            if (matches) visible++;
        });
        empty.hidden = visible > 0;
    });
    links.forEach(link => link.addEventListener('click', () => activate(link.hash.slice(1))));
    const sections = [...document.querySelectorAll('.admin-main .panel[id]')];
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            const current = entries.filter(entry => entry.isIntersecting).sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];
            if (current) activate(current.target.id);
        }, { rootMargin: '-90px 0px -68% 0px', threshold: [0, .1, .3, .6] });
        sections.forEach(section => observer.observe(section));
    }
})();
</script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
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
    if (!mapElement || !latitudeInput || !longitudeInput) return;

    function loadLeaflet() {
        if (window.L) return Promise.resolve();
        if (!document.querySelector('link[data-sigana-leaflet]')) {
            const css = document.createElement('link');
            css.rel = 'stylesheet';
            css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            css.dataset.siganaLeaflet = 'true';
            document.head.append(css);
        }
        return new Promise((resolve, reject) => {
            const existing = document.querySelector('script[data-sigana-leaflet]');
            if (existing) {
                existing.addEventListener('load', resolve, { once: true });
                existing.addEventListener('error', reject, { once: true });
                if (window.L) resolve();
                return;
            }
            const script = document.createElement('script');
            script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
            script.dataset.siganaLeaflet = 'true';
            script.onload = resolve;
            script.onerror = reject;
            document.body.append(script);
        });
    }

    loadLeaflet().then(() => {
        const hasCoordinates = latitudeInput.value !== '' && longitudeInput.value !== '';
        const initial = hasCoordinates
            ? [Number(latitudeInput.value), Number(longitudeInput.value)]
            : [-2.5, 118];
        const map = L.map(mapElement).setView(initial, hasCoordinates ? 15 : 5);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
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
        setTimeout(() => map.invalidateSize(), 150);
    }).catch(() => {
        status.textContent = 'Peta tidak berhasil dimuat. Periksa koneksi internet atau isi koordinat secara manual.';
    });
})();
</script>
</body>
</html>
