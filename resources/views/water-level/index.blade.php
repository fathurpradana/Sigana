<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pantau Ketinggian Air | SIGANA</title>
    <link rel="stylesheet" href="{{ asset('css/sigana-theme.css') }}?v=11">
    <script src="{{ asset('js/sigana-theme.js') }}?v=6" defer></script>
    <style>
        * { box-sizing:border-box; }
        body { min-height:100vh; margin:0; background:var(--sigana-page,#f3f6f5); color:var(--sigana-text,#17343a); font-family:Arial,Helvetica,sans-serif; }
        .app { min-height:100vh; display:grid; grid-template-columns:260px minmax(0,1fr); }
        .app > .sidebar { position:sticky; top:0; display:flex; flex-direction:column; width:260px; height:100vh; min-height:620px; padding:24px 18px 18px; overflow-y:auto; background:#102c3b; color:#e9f1f3; }
        .sidebar .brand { display:flex; align-items:center; gap:12px; padding:2px 8px 22px; }
        .sidebar .brand-icon { flex:0 0 48px; width:48px; height:48px; overflow:hidden; border-radius:14px; background:#fff; }
        .sidebar .brand-icon img { display:block; width:100%; height:100%; object-fit:cover; }
        .sidebar .brand-name { margin:0; color:#f5fbfc; font-size:18px; font-weight:800; }
        .sidebar .brand-caption { margin:4px 0 0; color:#bfd0d5; font-size:12px; }
        .sidebar .nav { display:grid; grid-template-columns:minmax(0,1fr); gap:6px; width:100%; margin-top:12px; }
        .sidebar .nav a { display:flex; min-width:0; min-height:44px; align-items:center; gap:12px; padding:0 12px; overflow:hidden; border:1px solid transparent; border-radius:11px; color:#bfd0d5; font-size:13px; font-weight:600; text-decoration:none; white-space:nowrap; }
        .sidebar .nav a span { display:inline-grid; width:20px; flex:0 0 20px; place-items:center; color:#d8e9eb; font-size:16px; }
        .sidebar .nav a:hover { background:rgb(255 255 255 / 8%); color:#fff; }
        .sidebar .nav a.active { border-color:#2a5964; background:#1b4652; color:#fff; }
        .sidebar .nav a.active::before { width:3px; height:24px; margin-left:-12px; border-radius:0 4px 4px 0; background:#47c2b0; content:""; }
        .sidebar .nav a.active::before { display:block; flex:0 0 3px; }
        .sidebar-bottom { display:grid; gap:10px; margin-top:auto; padding-top:18px; }
        .emergency-card { display:grid; gap:4px; padding:14px; border:1px solid rgb(255 255 255 / 8%); border-radius:14px; background:#1b4652; font-size:12px; }
        .emergency-card strong { font-size:24px; }
        .logout-form { margin:0; }
        .logout-button { display:flex; width:100%; min-height:44px; align-items:center; justify-content:center; border:1px solid #42616a; border-radius:11px; background:transparent; color:#e5eff1; font:inherit; font-size:13px; text-decoration:none; cursor:pointer; }
        .main { min-width:0; padding:clamp(22px,3vw,42px); }
        .heading { margin-bottom:22px; }
        .eyebrow { margin:0 0 7px; color:#087f8b; font-size:12px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }
        h1 { margin:0; font-size:clamp(28px,3.5vw,40px); letter-spacing:-.04em; }
        .lead { max-width:760px; margin:9px 0 0; color:var(--sigana-muted,#718286); line-height:1.65; }
        .layout { display:grid; grid-template-columns:minmax(0,1.02fr) minmax(340px,.98fr); gap:18px; align-items:stretch; }
        .card { min-width:0; padding:22px; border:1px solid var(--sigana-line,#dce7e4); border-radius:18px; background:var(--sigana-surface,#fff); box-shadow:0 12px 34px rgb(26 57 62 / 5%); }
        .card h2 { margin:0 0 7px; font-size:19px; }
        .muted { color:var(--sigana-muted,#718286); font-size:13px; line-height:1.65; }
        .field { display:grid; gap:7px; margin-top:15px; font-size:13px; font-weight:700; }
        .field input,.field select,.field textarea { width:100%; min-height:43px; padding:10px 12px; border:1px solid var(--sigana-line,#dce7e4); border-radius:10px; background:var(--sigana-surface,#fff); color:var(--sigana-text,#17343a); font:inherit; font-weight:400; }
        .field textarea { min-height:84px; resize:vertical; }
        .measure-note { margin:7px 0 0; color:var(--sigana-muted,#718286); font-size:12px; font-weight:400; line-height:1.55; }
        .location-actions { display:flex; flex-wrap:wrap; align-items:center; gap:9px; margin-top:15px; }
        .button { display:inline-flex; min-height:42px; align-items:center; justify-content:center; padding:0 15px; border:1px solid #105361; border-radius:10px; background:#105361; color:#fff; font:inherit; font-size:13px; font-weight:700; text-decoration:none; cursor:pointer; }
        .button.secondary { border-color:var(--sigana-line,#dce7e4); background:transparent; color:#105361; }
        .location-status { margin:9px 0 0; color:var(--sigana-muted,#718286); font-size:12px; }
        .location-status.error { color:#a33d2d; }
        .notice { margin:0 0 15px; padding:12px 14px; border:1px solid #b9ded0; border-radius:11px; background:#effaf4; color:#216242; font-size:13px; line-height:1.55; }
        .notice.error { border-color:#efc5bc; background:#fff5f2; color:#a33d2d; }
        .notice.setup { border-color:#efd8a2; background:#fff9e9; color:#76530d; }
        .notice ul { margin:0; padding-left:18px; }
        .record-list { display:grid; gap:10px; margin-top:17px; }
        .record { padding:15px; border:1px solid var(--sigana-line,#dce7e4); border-radius:13px; }
        .record-top { display:flex; align-items:flex-start; justify-content:space-between; gap:12px; }
        .record-photo { display:block; width:min(100%,320px); max-height:210px; margin-top:12px; border:1px solid var(--sigana-line,#dce7e4); border-radius:11px; object-fit:cover; }
        .record strong { font-size:15px; }
        .level { color:#087f8b; font-size:24px; font-weight:800; white-space:nowrap; }
        .meta { margin-top:6px; color:var(--sigana-muted,#718286); font-size:12px; line-height:1.6; }
        .record a { display:inline-block; margin-top:9px; color:#087f8b; font-size:12px; font-weight:700; }
        .status-pill { display:inline-flex; padding:5px 9px; border-radius:999px; background:#fff3db; color:#8a5a08; font-size:11px; font-weight:800; }
        .status-pill.approved { background:#e8f6ed; color:#216242; }
        .empty { margin-top:16px; padding:18px; border:1px dashed var(--sigana-line,#dce7e4); border-radius:12px; color:var(--sigana-muted,#718286); font-size:13px; line-height:1.6; text-align:center; }
        .safety { margin-top:18px; padding:15px 17px; border:1px solid #efd8a2; border-radius:13px; background:#fff9e9; color:#76530d; font-size:12px; line-height:1.65; }
        .safety strong { display:block; margin-bottom:4px; }
        .photo-preview { display:none; width:100%; max-height:280px; margin-top:12px; border:1px solid var(--sigana-line,#dce7e4); border-radius:12px; object-fit:contain; background:#f3f6f5; }
        .camera-card,.result-card { height:100%; }
        .camera-stage { position:relative; display:grid; min-height:300px; place-items:center; margin-top:17px; overflow:hidden; border:1px dashed #b7d3d7; border-radius:16px; background:linear-gradient(145deg,#edf6f6,#f7f9f8); }
        .camera-stage video,.camera-stage img { display:none; width:100%; height:100%; max-height:390px; aspect-ratio:4/3; object-fit:cover; }
        .camera-placeholder { max-width:280px; padding:28px; color:var(--sigana-muted,#718286); text-align:center; }
        .camera-placeholder .camera-icon { display:grid; width:58px; height:58px; place-items:center; margin:0 auto 13px; border-radius:18px; background:#dceff0; color:#087f8b; font-size:27px; }
        .camera-placeholder strong { display:block; margin-bottom:6px; color:var(--sigana-text,#17343a); }
        .camera-actions { display:flex; flex-wrap:wrap; gap:9px; margin-top:13px; }
        .camera-actions .button { flex:1 1 145px; }
        .button:disabled { cursor:not-allowed; opacity:.52; }
        .file-input-hidden { position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; clip-path:inset(50%); }
        .status-head { display:flex; align-items:flex-start; justify-content:space-between; gap:14px; }
        .status-badge { display:inline-flex; align-items:center; gap:7px; padding:7px 11px; border-radius:999px; background:#edf1f2; color:#596b70; font-size:12px; font-weight:800; white-space:nowrap; }
        .status-badge::before { width:8px; height:8px; border-radius:50%; background:#98a8ac; content:""; }
        .status-badge.pending { background:#fff4df; color:#8a5a08; }
        .status-badge.pending::before { background:#e5a34b; }
        .status-badge.ready { background:#e8f6ed; color:#216242; }
        .status-badge.ready::before { background:#36a46b; }
        .result-empty { display:grid; min-height:300px; align-content:center; justify-items:center; padding:24px; border:1px dashed var(--sigana-line,#dce7e4); border-radius:15px; background:var(--sigana-surface-soft,#f3f5f2); text-align:center; }
        .result-empty .result-icon { display:grid; width:54px; height:54px; place-items:center; margin-bottom:12px; border-radius:17px; background:#e1f1f2; color:#087f8b; font-size:25px; }
        .result-empty strong { margin-bottom:6px; }
        .result-empty p { max-width:330px; margin:0; }
        .reading { margin-top:20px; padding:18px; border:1px solid #cce4df; border-radius:15px; background:#f3faf8; }
        .reading-value { margin:2px 0 4px; color:#087f8b; font-size:clamp(32px,4vw,46px); font-weight:800; letter-spacing:-.05em; }
        .reading-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-top:16px; }
        .reading-item { padding:12px; border:1px solid var(--sigana-line,#dce7e4); border-radius:11px; background:var(--sigana-surface,#fff); }
        .reading-item span { display:block; margin-bottom:5px; color:var(--sigana-muted,#718286); font-size:11px; }
        .reading-item strong { font-size:13px; }
        .status-note { margin:14px 0 0; padding:11px 12px; border-radius:10px; background:#fff8e9; color:#76530d; font-size:12px; line-height:1.55; }
        .latest-section { margin-top:18px; }
        @media(max-width:1050px) { .layout { grid-template-columns:1fr; } .camera-card,.result-card { height:auto; } }
        @media(max-width:900px) { .app { grid-template-columns:220px minmax(0,1fr); } .app > .sidebar { width:220px; } }
        @media(max-width:680px) { .app { display:block; } .app > .sidebar { position:relative; width:100%; height:auto; min-height:0; padding:14px; } .sidebar .brand { padding-bottom:12px; } .sidebar .nav { display:flex; flex-direction:row; overflow-x:auto; margin-top:4px; padding-bottom:3px; } .sidebar .nav a { width:auto; min-width:max-content; } .sidebar-bottom { display:none; } .main { padding:22px 14px 88px; } .card { padding:17px; } .record-top { flex-direction:column; } .camera-stage { min-height:230px; } }
    </style>
</head>
<body>
<div class="app">
    @include('partials.sidebar')
    <main class="main">
        <header class="heading">
            <p class="eyebrow">Fitur kesiapsiagaan banjir</p>
            <h1>Pantau ketinggian air</h1>
            <p class="lead">Ambil atau pilih foto patokan air untuk langsung melihat perkiraan tinggi. Tidak perlu mengisi lokasi atau memilih kejadian.</p>
        </header>

        @if(session('status'))<div class="notice" role="status">{{ session('status') }}</div>@endif
        @if(session('setup_required') || !$hasTable)
            <div class="notice setup" role="status">Analisis foto tetap bisa dilakukan dan hasilnya langsung tampil. Jalankan <code>database/migrations/create_water_level_reports.sql</code> di Supabase SQL Editor agar laporan juga tersimpan.</div>
        @endif
        @if(session('photo_schema_required') || ($hasTable && !$hasPhotoColumns))
            <div class="notice setup" role="status">Analisis foto tetap bisa dilakukan dan hasilnya langsung tampil. Jalankan <code>database/migrations/add_water_level_report_photos.sql</code> di Supabase SQL Editor agar laporan dan fotonya juga tersimpan.</div>
        @endif
        @if($errors->any())<div class="notice error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @if(isset($analysisError))<div class="notice error" role="alert">{{ $analysisError }}</div>@endif

        @php
            $estimate = session('water_estimate');
            $latestReport = $reports->first();
            $hasReading = $estimate || $latestReport;
        @endphp
        <div class="layout">
            <section class="card camera-card" aria-labelledby="cameraTitle">
                <div class="status-head">
                    <div><h2 id="cameraTitle">Kamera pemantauan</h2><p class="muted">Arahkan kamera ke permukaan air dan patokan berskala.</p></div>
                    <span class="status-badge {{ $hasReading ? 'pending' : '' }}">{{ $hasReading ? 'Pantauan tersedia' : 'Belum ada pantauan' }}</span>
                </div>
                <div class="camera-stage" id="cameraStage">
                    <video id="waterCamera" playsinline autoplay muted aria-label="Pratinjau kamera untuk pantauan air"></video>
                    <img id="waterPhotoPreview" src="{{ $previewData ?? '' }}" alt="Pratinjau foto pantauan air" @if(empty($previewData)) hidden @else style="display:block" @endif>
                    <div class="camera-placeholder" id="cameraPlaceholder" @if(!empty($previewData)) hidden @endif>
                        <span class="camera-icon" aria-hidden="true">◉</span>
                        <strong id="cameraPlaceholderTitle">Kamera siap digunakan</strong>
                        <span id="cameraPlaceholderText">Ambil foto atau pilih gambar patokan air dari perangkat.</span>
                    </div>
                </div>

                @auth
                    <form method="POST" action="{{ route('water-level.store') }}" id="waterLevelForm" enctype="multipart/form-data">
                        @csrf
                        <input class="file-input-hidden" id="waterPhoto" name="photo" type="file" accept="image/jpeg,image/png,image/webp" capture="environment">
                        <input class="file-input-hidden" id="waterGallery" type="file" accept="image/jpeg,image/png,image/webp">
                        <div class="camera-actions">
                            <button class="button secondary" id="startCamera" type="button">Aktifkan kamera</button>
                            <button class="button secondary" id="takePhoto" type="button" disabled>Ambil foto</button>
                            <button class="button secondary" id="addPhoto" type="button">＋ Tambah foto pantauan air</button>
                        </div>
                        <p class="measure-note">Agar tinggi cm dapat diperkirakan, foto harus menampilkan penggaris atau papan ukur dan garis air dengan jelas. Maksimal 5 MB.</p>
                        <button class="button" id="analyzeWaterPhoto" type="submit">Analisis foto</button>
                        <p class="measure-note">Hasil dan waktu analisis akan dicatat otomatis. Lokasi tidak dikirim.</p>
                        <p class="location-status" id="analysisStatus" aria-live="polite"></p>
                    </form>
                @else
                    <div class="camera-actions"><a class="button" href="{{ route('login') }}">Masuk untuk mengirim pantauan</a></div>
                @endauth
            </section>

            <section class="card result-card" aria-labelledby="resultTitle">
                <div class="status-head">
                    <div><h2 id="resultTitle">Informasi pantauan</h2><p class="muted">Ringkasan hasil pengukuran dari foto.</p></div>
                    @if($estimate)
                        <span class="status-badge ready" id="resultStatus">Tersimpan otomatis</span>
                    @elseif($latestReport)
                        <span class="status-badge ready" id="resultStatus">Tersimpan</span>
                    @else
                        <span class="status-badge" id="resultStatus">Belum ada hasil</span>
                    @endif
                </div>
                <div id="pantauResultBody" aria-live="polite">
                @if($estimate)
                    <div class="reading">
                        <p class="eyebrow">Perkiraan tinggi air</p>
                        <div class="reading-value">≈ {{ number_format((float)data_get($estimate, 'water_level_cm'), 1, ',', '.') }} cm</div>
                        <p class="muted">{{ data_get($estimate, 'summary') }}</p>
                        <div class="reading-grid">
                            <div class="reading-item"><span>Lokasi</span><strong>Tidak dicantumkan</strong></div>
                            <div class="reading-item"><span>Keyakinan AI</span><strong>{{ data_get($estimate, 'confidence', 'Belum tersedia') }}</strong></div>
                            <div class="reading-item"><span>Patokan foto</span><strong>{{ data_get($estimate, 'reference', 'Belum tersedia') }}</strong></div>
                            <div class="reading-item"><span>Status laporan</span><strong>{{ session('status') && str_contains(session('status'), 'tercatat di database') ? 'Tercatat di database' : 'Hasil analisis tersedia' }}</strong></div>
                            <div class="reading-item"><span>Status siaga lokal</span><strong>Belum ditetapkan</strong></div>
                        </div>
                    </div>
                    <p class="status-note">Status keselamatan seperti Siaga, Waspada, atau Awas perlu mengikuti ambang resmi BPBD setempat. Angka foto ini masih perkiraan dan bukan peringatan resmi.</p>
                @elseif($latestReport)
                    <div class="reading">
                        <p class="eyebrow">Pantauan terbaru</p>
                        <div class="reading-value">≈ {{ number_format((float)$latestReport->water_level_cm, 1, ',', '.') }} cm</div>
                        <p class="muted">{{ $latestReport->location_name ?: 'Lokasi tidak dicantumkan' }}@if($latestReport->disaster_title) · {{ $latestReport->disaster_title }}@endif</p>
                        <div class="reading-grid">
                            <div class="reading-item"><span>Status laporan</span><strong>Tercatat otomatis dari hasil AI</strong></div>
                            <div class="reading-item"><span>Waktu pantauan</span><strong>{{ \Illuminate\Support\Carbon::parse($latestReport->measured_at)->locale('id')->translatedFormat('j M Y, H.i') }} WIB</strong></div>
                            <div class="reading-item"><span>Status siaga lokal</span><strong>Mengacu BPBD setempat</strong></div>
                            @if($hasPhotoColumns)
                                <div class="reading-item"><span>Keyakinan AI</span><strong>{{ $latestReport->measurement_confidence ?: 'Tidak tersedia' }}</strong></div>
                                <div class="reading-item"><span>Patokan</span><strong>{{ $latestReport->measurement_reference ?: 'Tidak tersedia' }}</strong></div>
                            @endif
                        </div>
                        @if($latestReport->notes)<p class="muted">Catatan: {{ $latestReport->notes }}</p>@endif
                        @if($latestReport->latitude !== null && $latestReport->longitude !== null)<a href="https://www.google.com/maps?q={{ $latestReport->latitude }},{{ $latestReport->longitude }}" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer">Lihat lokasi pantauan ↗</a>@endif
                    </div>
                    <p class="status-note">Status keselamatan seperti Siaga, Waspada, atau Awas mengikuti ambang resmi BPBD setempat; SIGANA menampilkan hasil foto sebagai informasi pendukung.</p>
                @else
                    <div class="result-empty">
                        <span class="result-icon" aria-hidden="true">⌕</span>
                        <strong>Hasil pantauan belum tersedia</strong>
                        <p class="muted">Ambil atau tambahkan foto patokan air di sebelah kiri untuk mengisi informasi pantauan.</p>
                    </div>
                    <div class="reading-grid">
                        <div class="reading-item"><span>Status</span><strong>Belum ada data</strong></div>
                        <div class="reading-item"><span>Status siaga lokal</span><strong>Belum terisi</strong></div>
                        <div class="reading-item"><span>Tinggi air</span><strong>Belum ada hasil</strong></div>
                        <div class="reading-item"><span>Lokasi</span><strong>Belum terisi</strong></div>
                        <div class="reading-item"><span>Waktu pantauan</span><strong>Belum terisi</strong></div>
                    </div>
                    <p class="status-note">Kategori Siaga/Waspada/Awas belum ditentukan karena ambangnya berbeda menurut lokasi dan pos pantau. Ikuti pengumuman resmi BPBD.</p>
                @endif
                </div>
            </section>
        </div>

        @if($hasTable && $reports->isNotEmpty())
            <section class="card latest-section" aria-labelledby="latestTitle">
                <h2 id="latestTitle">Pantauan lainnya</h2>
                <p class="muted">Hasil analisis yang tercatat dalam 24 jam terakhir. Angka merupakan perkiraan AI, bukan verifikasi petugas.</p>
                <div class="record-list">
                    @foreach($reports->skip(1) as $report)
                        <article class="record">
                            <div class="record-top"><div><strong>{{ $report->location_name ?: 'Lokasi tidak dicantumkan' }}</strong><div class="meta">{{ \Illuminate\Support\Carbon::parse($report->measured_at)->locale('id')->translatedFormat('j M Y, H.i') }} WIB · {{ $report->disaster_title ?: 'Pantauan banjir' }}</div></div><span class="level">≈ {{ number_format((float)$report->water_level_cm, 1, ',', '.') }} cm</span></div>
                            @if($hasPhotoColumns && $report->photo_path)<p class="meta">Patokan: {{ $report->measurement_reference }} · Keyakinan: {{ $report->measurement_confidence }}</p>@endif
                        </article>
                    @endforeach
                </div>
                @include('partials.pagination-simple', ['paginator' => $reports, 'anchor' => 'latestTitle', 'label' => 'pantauan air'])
            </section>
        @endif

        <aside class="safety"><strong>Utamakan keselamatan</strong>Jangan masuk atau mendekati arus banjir untuk mengambil foto. Hasil foto adalah perkiraan awal, bukan sensor atau peringatan resmi. Ikuti informasi BPBD dan petugas setempat.</aside>
    </main>
</div>
<script>
const waterPhoto = document.getElementById('waterPhoto');
const waterGallery = document.getElementById('waterGallery');
const waterPhotoPreview = document.getElementById('waterPhotoPreview');
const waterCamera = document.getElementById('waterCamera');
const cameraPlaceholder = document.getElementById('cameraPlaceholder');
const cameraPlaceholderTitle = document.getElementById('cameraPlaceholderTitle');
const cameraPlaceholderText = document.getElementById('cameraPlaceholderText');
const takePhotoButton = document.getElementById('takePhoto');
let waterPreviewUrl = null;
let waterCameraStream = null;
const stopWaterCamera = () => {
    waterCameraStream?.getTracks().forEach(track => track.stop());
    waterCameraStream = null;
    if (waterCamera) waterCamera.srcObject = null;
    if (takePhotoButton) takePhotoButton.disabled = true;
};
const showPhoto = file => {
    if (!file) return;
    if (file.size > 5 * 1024 * 1024) {
        cameraPlaceholder.hidden = false;
        cameraPlaceholderTitle.textContent = 'Foto terlalu besar';
        cameraPlaceholderText.textContent = 'Pilih foto dengan ukuran maksimal 5 MB.';
        waterPhoto.value = '';
        waterPhotoPreview.hidden = true;
        waterPhotoPreview.style.display = 'none';
        return;
    }
    if (waterPreviewUrl) URL.revokeObjectURL(waterPreviewUrl);
    waterPreviewUrl = URL.createObjectURL(file);
    waterPhotoPreview.src = waterPreviewUrl;
    waterPhotoPreview.hidden = false;
    waterPhotoPreview.style.display = 'block';
    waterCamera.style.display = 'none';
    cameraPlaceholder.hidden = true;
};
waterPhoto?.addEventListener('change', () => showPhoto(waterPhoto.files?.[0]));
waterGallery?.addEventListener('change', () => {
    const file = waterGallery.files?.[0];
    if (!file) return;
    stopWaterCamera();
    const transfer = new DataTransfer();
    transfer.items.add(file);
    waterPhoto.files = transfer.files;
    showPhoto(file);
});
document.getElementById('addPhoto')?.addEventListener('click', () => {
    stopWaterCamera();
    waterCamera.style.display = 'none';
    if (waterPhoto.files?.length && !waterPhotoPreview.hidden) {
        waterPhotoPreview.style.display = 'block';
    } else {
        cameraPlaceholder.hidden = false;
        cameraPlaceholderTitle.textContent = 'Pilih foto pantauan';
        cameraPlaceholderText.textContent = 'Pilih foto yang sudah tersimpan di perangkat.';
    }
    waterGallery?.click();
});
document.getElementById('startCamera')?.addEventListener('click', async () => {
    stopWaterCamera();
    waterPhoto.value = '';
    waterPhotoPreview.style.display = 'none';
    waterPhotoPreview.hidden = true;
    cameraPlaceholder.hidden = false;
    try {
        if (!navigator.mediaDevices?.getUserMedia) throw new Error('Kamera langsung tidak didukung browser ini.');
        waterCameraStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: 'environment' } }, audio: false });
        waterCamera.srcObject = waterCameraStream;
        await waterCamera.play();
        waterPhotoPreview.style.display = 'none';
        waterCamera.style.display = 'block';
        cameraPlaceholder.hidden = true;
        takePhotoButton.disabled = false;
    } catch (error) {
        cameraPlaceholder.hidden = false;
        cameraPlaceholderTitle.textContent = 'Kamera belum aktif';
        cameraPlaceholderText.textContent = error.message || 'Izinkan akses kamera, atau gunakan tombol Tambah foto.';
        takePhotoButton.disabled = true;
    }
});
takePhotoButton?.addEventListener('click', () => {
    if (!waterCamera.videoWidth || !waterCamera.videoHeight) return;
    const canvas = document.createElement('canvas');
    canvas.width = waterCamera.videoWidth;
    canvas.height = waterCamera.videoHeight;
    canvas.getContext('2d').drawImage(waterCamera, 0, 0, canvas.width, canvas.height);
    canvas.toBlob(blob => {
        if (!blob) return;
        const photo = new File([blob], `pantauan-air-${Date.now()}.jpg`, { type: 'image/jpeg' });
        const transfer = new DataTransfer();
        transfer.items.add(photo);
        waterPhoto.files = transfer.files;
        showPhoto(photo);
        stopWaterCamera();
    }, 'image/jpeg', .88);
});
const waterLevelForm = document.getElementById('waterLevelForm');
const analyzeWaterButton = document.getElementById('analyzeWaterPhoto');
const analysisStatus = document.getElementById('analysisStatus');
const resultStatus = document.getElementById('resultStatus');
const pantauResultBody = document.getElementById('pantauResultBody');
const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[character]));
const showAnalysisResult = result => {
    const data = result.estimate;
    const level = Number(data.water_level_cm).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
    const statusReport = result.saved ? 'Tercatat di database' : 'Hasil belum tersimpan';
    resultStatus.textContent = result.saved ? 'Tersimpan otomatis' : 'Hasil sementara';
    resultStatus.className = `status-badge ${result.saved ? 'ready' : ''}`;
    pantauResultBody.innerHTML = `
        <div class="reading">
            <p class="eyebrow">Perkiraan tinggi air</p>
            <div class="reading-value">≈ ${escapeHtml(level)} cm</div>
            <p class="muted">${escapeHtml(data.summary)}</p>
            <div class="reading-grid">
                <div class="reading-item"><span>Lokasi</span><strong>Tidak dicantumkan</strong></div>
                <div class="reading-item"><span>Keyakinan AI</span><strong>${escapeHtml(data.confidence)}</strong></div>
                <div class="reading-item"><span>Patokan foto</span><strong>${escapeHtml(data.reference)}</strong></div>
                <div class="reading-item"><span>Status laporan</span><strong>${escapeHtml(statusReport)}</strong></div>
                <div class="reading-item"><span>Status siaga lokal</span><strong>Belum ditetapkan</strong></div>
            </div>
        </div>
        <p class="status-note">${escapeHtml(result.message)} Status Siaga/Waspada/Awas harus mengikuti ambang resmi BPBD setempat. Angka ini perkiraan foto, bukan peringatan resmi.</p>`;
    analysisStatus.textContent = result.message;
    analysisStatus.classList.toggle('error', !result.saved);
    document.getElementById('resultTitle').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
};
waterLevelForm?.addEventListener('submit', async event => {
    if (!waterPhoto.files?.length) {
        event.preventDefault();
        cameraPlaceholder.hidden = false;
        cameraPlaceholderTitle.textContent = 'Foto pantauan belum dipilih';
        cameraPlaceholderText.textContent = 'Aktifkan kamera atau pilih foto dengan tombol Tambah foto.';
        document.getElementById('cameraStage').scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
    }
    event.preventDefault();
    const originalLabel = analyzeWaterButton.textContent;
    analyzeWaterButton.disabled = true;
    analyzeWaterButton.textContent = 'Sedang menganalisis foto…';
    analysisStatus.classList.remove('error');
    analysisStatus.textContent = 'Foto sedang dianalisis. Hasil akan muncul di panel kanan.';
    try {
        const response = await fetch(waterLevelForm.action, {
            method: 'POST',
            body: new FormData(waterLevelForm),
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        const result = await response.json();
        if (!response.ok || !result.ok) {
            const firstValidation = Object.values(result.errors || {}).flat()[0];
            throw new Error(firstValidation || result.message || 'Analisis belum berhasil. Silakan coba lagi.');
        }
        showAnalysisResult(result);
    } catch (error) {
        analysisStatus.textContent = error.message || 'Analisis gagal. Periksa koneksi internet lalu coba lagi.';
        analysisStatus.classList.add('error');
    } finally {
        analyzeWaterButton.disabled = false;
        analyzeWaterButton.textContent = originalLabel;
    }
});
window.addEventListener('pagehide', stopWaterCamera);
</script>
</body>
</html>
