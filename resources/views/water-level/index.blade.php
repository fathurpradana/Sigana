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
        .sidebar .nav a.active::before { display:block; flex:0 0 3px; width:3px; height:24px; margin-left:-12px; border-radius:0 4px 4px 0; background:#47c2b0; content:""; }
        .sidebar-bottom { display:grid; gap:10px; margin-top:auto; padding-top:18px; }
        .emergency-card { display:grid; gap:4px; padding:14px; border:1px solid rgb(255 255 255 / 8%); border-radius:14px; background:#1b4652; font-size:12px; }
        .emergency-card strong { font-size:24px; }
        .logout-form { margin:0; }
        .logout-button { display:flex; width:100%; min-height:44px; align-items:center; justify-content:center; border:1px solid #42616a; border-radius:11px; background:transparent; color:#e5eff1; font:inherit; font-size:13px; text-decoration:none; cursor:pointer; }
        .main { min-width:0; padding:clamp(22px,3vw,42px); }
        .heading { margin-bottom:20px; }
        .eyebrow { margin:0 0 7px; color:#087f8b; font-size:12px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }
        h1 { margin:0; font-size:clamp(28px,3.5vw,40px); letter-spacing:-.04em; }
        .lead { max-width:760px; margin:9px 0 0; color:var(--sigana-muted,#718286); line-height:1.65; }
        .layout { display:grid; grid-template-columns:minmax(0,.96fr) minmax(360px,1.04fr); gap:20px; align-items:stretch; }
        .card { min-width:0; padding:22px; border:1px solid var(--sigana-line,#dce7e4); border-radius:18px; background:var(--sigana-surface,#fff); box-shadow:0 12px 34px rgb(26 57 62 / 5%); }
        .card h2 { margin:0 0 6px; font-size:19px; }
        .muted { color:var(--sigana-muted,#718286); font-size:13px; line-height:1.6; }
        .measure-note { margin:10px 0 0; color:var(--sigana-muted,#718286); font-size:12px; line-height:1.55; }
        .button { display:inline-flex; min-height:42px; align-items:center; justify-content:center; gap:6px; padding:0 15px; border:1px solid #105361; border-radius:10px; background:#105361; color:#fff; font:inherit; font-size:13px; font-weight:700; text-decoration:none; cursor:pointer; }
        .button.secondary { border-color:var(--sigana-line,#dce7e4); background:transparent; color:#105361; }
        .button.emergency { border-color:#b42318; background:#b42318; color:#fff; }
        .location-status { margin:10px 0 0; color:var(--sigana-muted,#718286); font-size:12px; }
        .location-status.error { color:#a33d2d; }
        .notice { margin:0 0 15px; padding:12px 14px; border:1px solid #b9ded0; border-radius:11px; background:#effaf4; color:#216242; font-size:13px; line-height:1.55; }
        .notice.error { border-color:#efc5bc; background:#fff5f2; color:#a33d2d; }
        .notice.setup { border-color:#efd8a2; background:#fff9e9; color:#76530d; }
        .notice ul { margin:0; padding-left:18px; }
        .camera-card,.result-card { height:100%; }
        .camera-stage { position:relative; display:grid; min-height:300px; place-items:center; margin-top:16px; overflow:hidden; border:2px dashed #b7d3d7; border-radius:16px; background:linear-gradient(145deg,#edf6f6,#f7f9f8); transition:border-color .15s ease, background .15s ease; }
        .camera-stage.dragover { border-color:#087f8b; background:#e2f3f4; }
        .camera-stage video,.camera-stage img { display:none; width:100%; height:100%; max-height:380px; aspect-ratio:4/3; object-fit:cover; }
        .camera-placeholder { max-width:300px; padding:26px; color:var(--sigana-muted,#718286); text-align:center; }
        .camera-placeholder .camera-icon { display:grid; width:56px; height:56px; place-items:center; margin:0 auto 12px; border-radius:18px; background:#dceff0; color:#087f8b; font-size:26px; }
        .camera-placeholder strong { display:block; margin-bottom:6px; color:var(--sigana-text,#17343a); }
        .camera-actions { display:flex; flex-wrap:wrap; gap:9px; margin-top:13px; }
        .camera-actions .button { flex:1 1 130px; }
        .submit-row { display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin-top:14px; }
        .submit-row .button { flex:1 1 180px; }
        .button:disabled { cursor:not-allowed; opacity:.52; }
        .file-input-hidden { position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; clip-path:inset(50%); }
        .status-head { display:flex; align-items:flex-start; justify-content:space-between; gap:14px; }
        .status-badge { display:inline-flex; align-items:center; gap:7px; padding:7px 11px; border-radius:999px; background:#edf1f2; color:#596b70; font-size:12px; font-weight:800; white-space:nowrap; }
        .status-badge::before { width:8px; height:8px; border-radius:50%; background:#98a8ac; content:""; }
        .status-badge.ready { background:#e8f6ed; color:#216242; }
        .status-badge.ready::before { background:#36a46b; }
        .result-empty { display:grid; min-height:340px; align-content:center; justify-items:center; margin-top:16px; padding:24px; border:1px dashed var(--sigana-line,#dce7e4); border-radius:16px; background:var(--sigana-surface-soft,#f3f5f2); text-align:center; }
        .result-empty .result-icon { display:grid; width:58px; height:58px; place-items:center; margin-bottom:12px; border-radius:18px; background:#e1f1f2; color:#087f8b; font-size:26px; }
        .result-empty strong { margin-bottom:6px; font-size:16px; }
        .result-empty p { max-width:340px; margin:0; }

        /* Disaster Result Hero */
        .disaster-hero { margin-top:16px; padding:20px; border-radius:16px; color:#fff; position:relative; overflow:hidden; }
        .disaster-hero.safe { background:linear-gradient(135deg,#176b43,#268f5c); }
        .disaster-hero.warning { background:linear-gradient(135deg,#a66304,#d98a0b); }
        .disaster-hero.alert { background:linear-gradient(135deg,#c2410c,#ea580c); }
        .disaster-hero.danger { background:linear-gradient(135deg,#991b1b,#dc2626); }
        .hero-top { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
        .hero-level { display:inline-flex; align-items:center; gap:8px; padding:6px 13px; border-radius:999px; background:rgb(255 255 255 / 20%); font-size:13px; font-weight:800; letter-spacing:.04em; text-transform:uppercase; }
        .hero-time { font-size:12px; opacity:.9; font-weight:600; }
        .hero-cm { margin:12px 0 6px; font-size:clamp(36px,4.5vw,50px); font-weight:800; letter-spacing:-.04em; line-height:1; }
        .hero-summary { margin:0; font-size:13px; line-height:1.6; opacity:.95; }

        /* 4-Zone Water Meter */
        .meter-wrap { margin-top:14px; padding:14px 16px; border:1px solid var(--sigana-line,#dce7e4); border-radius:14px; background:var(--sigana-surface-soft,#f7faf9); }
        .meter-title { display:flex; justify-content:space-between; font-size:11px; font-weight:800; color:var(--sigana-muted,#718286); text-transform:uppercase; letter-spacing:.05em; margin-bottom:10px; }
        .meter-track { position:relative; display:grid; grid-template-columns:1fr 1fr 1fr 1fr; height:12px; border-radius:999px; overflow:visible; gap:3px; }
        .meter-seg { height:100%; border-radius:999px; }
        .meter-seg.safe { background:#22a06b; }
        .meter-seg.warning { background:#e2a308; }
        .meter-seg.alert { background:#ea580c; }
        .meter-seg.danger { background:#dc2626; }
        .meter-pin { position:absolute; top:50%; transform:translate(-50%,-50%); width:18px; height:18px; border-radius:50%; background:#102c3b; border:3px solid #fff; box-shadow:0 2px 8px rgb(0 0 0 / 35%); }
        .meter-labels { display:grid; grid-template-columns:1fr 1fr 1fr 1fr; margin-top:8px; font-size:10px; font-weight:700; color:var(--sigana-muted,#718286); text-align:center; }

        /* Disaster Impact Grid */
        .impact-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-top:14px; }
        .impact-box { padding:12px 13px; border:1px solid var(--sigana-line,#dce7e4); border-radius:12px; background:var(--sigana-surface,#fff); }
        .impact-box span { display:block; font-size:11px; font-weight:800; color:#087f8b; text-transform:uppercase; letter-spacing:.04em; margin-bottom:5px; }
        .impact-box strong { display:block; font-size:13px; line-height:1.45; color:var(--sigana-text,#17343a); }

        .risk-box { margin-top:14px; padding:13px 15px; border:1px solid #f4c7bd; border-radius:13px; background:#fff6f4; }
        .risk-box h3 { margin:0 0 8px; font-size:13px; color:#991b1b; }
        .risk-tags { display:flex; flex-wrap:wrap; gap:7px; }
        .risk-tag { padding:5px 10px; border-radius:999px; background:#fde2dd; color:#8c1d18; font-size:12px; font-weight:700; }

        .action-box { margin-top:14px; padding:14px 16px; border:1px solid #cce4df; border-radius:13px; background:#f3faf8; }
        .action-box h3 { margin:0 0 8px; font-size:13px; color:#105361; }
        .action-box ol { margin:0; padding-left:18px; display:grid; gap:6px; font-size:13px; line-height:1.5; color:var(--sigana-text,#17343a); }
        .emergency-actions { display:flex; flex-wrap:wrap; gap:9px; margin-top:14px; }

        .safety { margin-top:18px; padding:14px 16px; border:1px solid #efd8a2; border-radius:13px; background:#fff9e9; color:#76530d; font-size:12px; line-height:1.6; }
        .safety strong { display:block; margin-bottom:3px; }
        @media(max-width:1050px) { .layout { grid-template-columns:1fr; } .camera-card,.result-card { height:auto; } }
        @media(max-width:900px) { .app { grid-template-columns:220px minmax(0,1fr); } .app > .sidebar { width:220px; } }
        @media(max-width:680px) { .app { display:block; } .app > .sidebar { position:relative; width:100%; height:auto; min-height:0; padding:14px; } .sidebar .brand { padding-bottom:12px; } .sidebar .nav { display:flex; flex-direction:row; overflow-x:auto; margin-top:4px; padding-bottom:3px; } .sidebar .nav a { width:auto; min-width:max-content; } .sidebar-bottom { display:none; } .main { padding:22px 14px 88px; } .card { padding:17px; } .camera-stage { min-height:220px; } .impact-grid { grid-template-columns:1fr; } }
    </style>
</head>
<body>
<div class="app">
    @include('partials.sidebar')
    <main class="main">
        <header class="heading">
            <p class="eyebrow">Deteksi cepat kondisi banjir</p>
            <h1>Pantau ketinggian air</h1>
            <p class="lead">Unggah atau ambil foto banjir untuk langsung mengetahui perkiraan tinggi air, status bahaya (Tidak Berbahaya / Waspada / Siaga / Berbahaya), dampak akses, serta langkah penyelamatan.</p>
        </header>

        @if(session('status'))<div class="notice" role="status">{{ session('status') }}</div>@endif
        @if($errors->any())<div class="notice error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @if(isset($analysisError))<div class="notice error" role="alert">{{ $analysisError }}</div>@endif

        @php $estimate = session('water_estimate'); @endphp

        <div class="layout">
            <section class="card camera-card" aria-labelledby="cameraTitle">
                <div class="status-head">
                    <div><h2 id="cameraTitle">Foto kondisi banjir</h2><p class="muted">Ambil foto atau seret gambar genangan ke kotak di bawah.</p></div>
                    <span class="status-badge ready" id="cameraBadge">Siap deteksi</span>
                </div>
                <div class="camera-stage" id="cameraStage">
                    <video id="waterCamera" playsinline autoplay muted aria-label="Pratinjau kamera untuk pantauan air"></video>
                    <img id="waterPhotoPreview" src="{{ $previewData ?? '' }}" alt="Pratinjau foto kondisi banjir" @if(empty($previewData)) hidden @else style="display:block" @endif>
                    <div class="camera-placeholder" id="cameraPlaceholder" @if(!empty($previewData)) hidden @endif>
                        <span class="camera-icon" aria-hidden="true">◉</span>
                        <strong id="cameraPlaceholderTitle">Siap mendeteksi ketinggian banjir</strong>
                        <span id="cameraPlaceholderText">Aktifkan kamera, pilih foto, atau seret foto kondisi banjir ke sini.</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('water-level.store') }}" id="waterLevelForm" enctype="multipart/form-data">
                    @csrf
                    <input class="file-input-hidden" id="waterPhoto" name="photo" type="file" accept="image/jpeg,image/png,image/webp" capture="environment">
                    <input class="file-input-hidden" id="waterGallery" type="file" accept="image/jpeg,image/png,image/webp">
                    <div class="camera-actions">
                        <button class="button secondary" id="startCamera" type="button">Aktifkan kamera</button>
                        <button class="button secondary" id="takePhoto" type="button" disabled>Ambil foto</button>
                        <button class="button secondary" id="addPhoto" type="button">＋ Pilih foto</button>
                    </div>

                    <p class="measure-note">Tidak perlu papan ukur khusus — AI otomatis memperkirakan tinggi banjir dan level bahaya dari objek sekitar di foto. Format JPG/PNG/WebP maks. 5 MB.</p>
                    <div class="submit-row">
                        <button class="button" id="analyzeWaterPhoto" type="submit">Deteksi level banjir</button>
                        <button class="button secondary" id="clearPhoto" type="button" @if(empty($previewData)) hidden @endif>Ganti foto</button>
                    </div>
                    <p class="location-status" id="analysisStatus" aria-live="polite"></p>
                </form>
            </section>

            <section class="card result-card" aria-labelledby="resultTitle">
                <div class="status-head">
                    <div><h2 id="resultTitle">Hasil deteksi bencana</h2><p class="muted">Level bahaya, dampak genangan, dan langkah cepat.</p></div>
                    @if($estimate)
                        <span class="status-badge ready" id="resultStatus">Tersimpan otomatis</span>
                    @else
                        <span class="status-badge" id="resultStatus">Menunggu foto</span>
                    @endif
                </div>
                <div id="pantauResultBody" aria-live="polite">
                @if($estimate)
                    @php $lvl = data_get($estimate, 'level_category', \App\Http\Controllers\WaterLevelReportController::classifyLevel((float) data_get($estimate, 'water_level_cm', 0))); @endphp
                    <div class="disaster-hero {{ $lvl['tone'] }}">
                        <div class="hero-top">
                            <span class="hero-level">{{ $lvl['icon'] }} {{ $lvl['label'] }}</span>
                            <span class="hero-time">{{ data_get($estimate, 'measured_at_label') }}</span>
                        </div>
                        <div class="hero-cm">≈ {{ number_format((float) data_get($estimate, 'water_level_cm'), 1, ',', '.') }} cm</div>
                        <p class="hero-summary">{{ data_get($estimate, 'summary') }}</p>
                    </div>

                    <div class="meter-wrap">
                        <div class="meter-title"><span>Skala bahaya banjir</span><span>Keyakinan AI: {{ data_get($estimate, 'confidence') }}</span></div>
                        <div class="meter-track">
                            <div class="meter-seg safe"></div>
                            <div class="meter-seg warning"></div>
                            <div class="meter-seg alert"></div>
                            <div class="meter-seg danger"></div>
                            <div class="meter-pin" style="left:{{ (int) ($lvl['meter_percent'] ?? 50) }}%"></div>
                        </div>
                        <div class="meter-labels">
                            <span>Tidak Berbahaya</span><span>Waspada</span><span>Siaga</span><span>Berbahaya</span>
                        </div>
                    </div>

                    <div class="impact-grid">
                        <div class="impact-box"><span>Akses kendaraan</span><strong>{{ $lvl['vehicle_access'] }}</strong></div>
                        <div class="impact-box"><span>Kondisi genangan</span><strong>{{ data_get($estimate, 'water_condition') ?: $lvl['impact'] }}</strong></div>
                        <div class="impact-box" style="grid-column:1 / -1"><span>Patokan visual terdeteksi</span><strong>{{ data_get($estimate, 'reference') }}</strong></div>
                    </div>

                    @if(!empty($estimate['risks']))
                        <div class="risk-box">
                            <h3>Risiko bahaya terdeteksi</h3>
                            <div class="risk-tags">
                                @foreach($estimate['risks'] as $risk)
                                    <span class="risk-tag">{{ $risk }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="action-box">
                        <h3>Langkah penyelamatan disarankan</h3>
                        <ol>@foreach($lvl['actions'] as $action)<li>{{ $action }}</li>@endforeach</ol>
                        @if(in_array($lvl['tone'], ['alert', 'danger'], true))
                            <div class="emergency-actions">
                                <a class="button emergency" href="tel:112">☎ Hubungi Darurat 112</a>
                                <a class="button secondary" href="{{ route('peta.index') }}">◎ Lihat Peta Evakuasi</a>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="result-empty">
                        <span class="result-icon" aria-hidden="true">≈</span>
                        <strong>Siap menganalisis kondisi banjir</strong>
                        <p class="muted">Unggah foto banjir di sebelah kiri untuk langsung melihat level bahaya (Tidak Berbahaya, Waspada, Siaga, atau Berbahaya), dampak akses, dan langkah penyelamatan.</p>
                    </div>
                @endif
                </div>
            </section>
        </div>

        <aside class="safety"><strong>Catatan keselamatan</strong>Jangan masuk atau mendekati arus deras untuk mengambil foto. Hasil analisis ini merupakan estimasi visual cepat untuk kewaspadaan dini; tetap ikuti arahan resmi BPBD dan petugas di lapangan.</aside>
    </main>
</div>
<script>
const waterPhoto = document.getElementById('waterPhoto');
const waterGallery = document.getElementById('waterGallery');
const waterPhotoPreview = document.getElementById('waterPhotoPreview');
const waterCamera = document.getElementById('waterCamera');
const cameraStage = document.getElementById('cameraStage');
const cameraPlaceholder = document.getElementById('cameraPlaceholder');
const cameraPlaceholderTitle = document.getElementById('cameraPlaceholderTitle');
const cameraPlaceholderText = document.getElementById('cameraPlaceholderText');
const takePhotoButton = document.getElementById('takePhoto');
const clearPhotoButton = document.getElementById('clearPhoto');
const mapUrl = @json(route('peta.index'));
let waterPreviewUrl = null;
let waterCameraStream = null;

const stopWaterCamera = () => {
    waterCameraStream?.getTracks().forEach(track => track.stop());
    waterCameraStream = null;
    if (waterCamera) waterCamera.srcObject = null;
    if (takePhotoButton) takePhotoButton.disabled = true;
};

const resetPhoto = () => {
    stopWaterCamera();
    if (waterPreviewUrl) {
        URL.revokeObjectURL(waterPreviewUrl);
        waterPreviewUrl = null;
    }
    waterPhoto.value = '';
    waterGallery.value = '';
    waterPhotoPreview.src = '';
    waterPhotoPreview.hidden = true;
    waterPhotoPreview.style.display = 'none';
    waterCamera.style.display = 'none';
    cameraPlaceholder.hidden = false;
    cameraPlaceholderTitle.textContent = 'Siap mendeteksi ketinggian banjir';
    cameraPlaceholderText.textContent = 'Aktifkan kamera, pilih foto, atau seret foto kondisi banjir ke sini.';
    clearPhotoButton.hidden = true;
};

const showPhoto = file => {
    if (!file) return;
    if (file.size > 5 * 1024 * 1024) {
        resetPhoto();
        cameraPlaceholderTitle.textContent = 'Foto terlalu besar';
        cameraPlaceholderText.textContent = 'Pilih foto dengan ukuran maksimal 5 MB.';
        return;
    }
    if (waterPreviewUrl) URL.revokeObjectURL(waterPreviewUrl);
    waterPreviewUrl = URL.createObjectURL(file);
    waterPhotoPreview.src = waterPreviewUrl;
    waterPhotoPreview.hidden = false;
    waterPhotoPreview.style.display = 'block';
    waterCamera.style.display = 'none';
    cameraPlaceholder.hidden = true;
    clearPhotoButton.hidden = false;
};

const assignFile = file => {
    if (!file) return;
    stopWaterCamera();
    const transfer = new DataTransfer();
    transfer.items.add(file);
    waterPhoto.files = transfer.files;
    showPhoto(file);
};

waterPhoto?.addEventListener('change', () => showPhoto(waterPhoto.files?.[0]));
waterGallery?.addEventListener('change', () => assignFile(waterGallery.files?.[0]));
clearPhotoButton?.addEventListener('click', resetPhoto);

document.getElementById('addPhoto')?.addEventListener('click', () => {
    stopWaterCamera();
    waterCamera.style.display = 'none';
    waterGallery?.click();
});

['dragenter', 'dragover'].forEach(evt => {
    cameraStage?.addEventListener(evt, event => {
        event.preventDefault();
        cameraStage.classList.add('dragover');
    });
});
['dragleave', 'drop'].forEach(evt => {
    cameraStage?.addEventListener(evt, event => {
        event.preventDefault();
        cameraStage.classList.remove('dragover');
    });
});
cameraStage?.addEventListener('drop', event => {
    const file = event.dataTransfer?.files?.[0];
    if (file && file.type.startsWith('image/')) {
        assignFile(file);
    }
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
        cameraPlaceholderText.textContent = error.message || 'Izinkan akses kamera, atau gunakan tombol Pilih foto.';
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
        assignFile(photo);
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
    const lvl = data.level_category || { label: 'Waspada', tone: 'warning', icon: '▲', meter_percent: 40, vehicle_access: '', impact: '', actions: [] };
    const level = Number(data.water_level_cm).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
    resultStatus.textContent = result.saved ? 'Tersimpan otomatis' : 'Hasil sementara';
    resultStatus.className = `status-badge ${result.saved ? 'ready' : ''}`;

    const risksHtml = Array.isArray(data.risks) && data.risks.length
        ? `<div class="risk-box"><h3>Risiko bahaya terdeteksi</h3><div class="risk-tags">${data.risks.map(r => `<span class="risk-tag">${escapeHtml(r)}</span>`).join('')}</div></div>`
        : '';

    const actionsHtml = Array.isArray(lvl.actions) && lvl.actions.length
        ? `<ol>${lvl.actions.map(a => `<li>${escapeHtml(a)}</li>`).join('')}</ol>`
        : '';

    const emergencyBtns = (lvl.tone === 'alert' || lvl.tone === 'danger')
        ? `<div class="emergency-actions"><a class="button emergency" href="tel:112">☎ Hubungi Darurat 112</a><a class="button secondary" href="${escapeHtml(mapUrl)}">◎ Lihat Peta Evakuasi</a></div>`
        : '';

    pantauResultBody.innerHTML = `
        <div class="disaster-hero ${escapeHtml(lvl.tone)}">
            <div class="hero-top">
                <span class="hero-level">${escapeHtml(lvl.icon)} ${escapeHtml(lvl.label)}</span>
                <span class="hero-time">${escapeHtml(data.measured_at_label || '')}</span>
            </div>
            <div class="hero-cm">≈ ${escapeHtml(level)} cm</div>
            <p class="hero-summary">${escapeHtml(data.summary)}</p>
        </div>

        <div class="meter-wrap">
            <div class="meter-title"><span>Skala bahaya banjir</span><span>Keyakinan AI: ${escapeHtml(data.confidence)}</span></div>
            <div class="meter-track">
                <div class="meter-seg safe"></div>
                <div class="meter-seg warning"></div>
                <div class="meter-seg alert"></div>
                <div class="meter-seg danger"></div>
                <div class="meter-pin" style="left:${Number(lvl.meter_percent || 50)}%"></div>
            </div>
            <div class="meter-labels">
                <span>Tidak Berbahaya</span><span>Waspada</span><span>Siaga</span><span>Berbahaya</span>
            </div>
        </div>

        <div class="impact-grid">
            <div class="impact-box"><span>Akses kendaraan</span><strong>${escapeHtml(lvl.vehicle_access)}</strong></div>
            <div class="impact-box"><span>Kondisi genangan</span><strong>${escapeHtml(data.water_condition || lvl.impact)}</strong></div>
            <div class="impact-box" style="grid-column:1 / -1"><span>Patokan visual terdeteksi</span><strong>${escapeHtml(data.reference)}</strong></div>
        </div>

        ${risksHtml}

        <div class="action-box">
            <h3>Langkah penyelamatan disarankan</h3>
            ${actionsHtml}
            ${emergencyBtns}
        </div>`;

    analysisStatus.textContent = result.message;
    analysisStatus.classList.toggle('error', !result.saved);
    document.getElementById('resultTitle').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
};

waterLevelForm?.addEventListener('submit', async event => {
    if (!waterPhoto.files?.length) {
        event.preventDefault();
        cameraPlaceholder.hidden = false;
        cameraPlaceholderTitle.textContent = 'Foto banjir belum dipilih';
        cameraPlaceholderText.textContent = 'Aktifkan kamera, pilih foto, atau seret gambar ke kotak di atas.';
        cameraStage.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
    }
    event.preventDefault();
    const originalLabel = analyzeWaterButton.textContent;
    analyzeWaterButton.disabled = true;
    analyzeWaterButton.textContent = 'Sedang mendeteksi level banjir…';
    analysisStatus.classList.remove('error');
    analysisStatus.textContent = 'Foto sedang dianalisis. Hasil level bahaya akan langsung tampil di panel kanan.';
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
        analysisStatus.classList.add('error');
        analysisStatus.textContent = error.message || 'Analisis belum berhasil. Silakan coba lagi.';
    } finally {
        analyzeWaterButton.disabled = false;
        analyzeWaterButton.textContent = originalLabel;
    }
});
</script>
</body>
</html>
