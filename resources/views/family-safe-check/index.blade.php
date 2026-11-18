<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kabar Keluarga | SIGANA</title>
    <link rel="stylesheet" href="{{ asset('css/sigana-theme.css') }}?v=10">
    <script src="{{ asset('js/sigana-theme.js') }}?v=4" defer></script>
    <style>
        * { box-sizing:border-box; }
        :root { --page:var(--sigana-page,#f4f5f2); --text:var(--sigana-text,#19373d); --muted:var(--sigana-muted,#788889); --line:var(--sigana-line,#e1e8e5); --surface:var(--sigana-surface,#fff); --teal:#105361; }
        body { min-height:100vh; margin:0; background:var(--page); color:var(--text); font-family:Arial,Helvetica,sans-serif; }
        .app { min-height:100vh; display:grid; grid-template-columns:260px minmax(0,1fr); }
        .sidebar { min-height:100vh; display:flex; flex-direction:column; padding:24px 16px 16px; background:#105361; color:#fff; }
        .brand { display:flex; align-items:center; gap:10px; padding:0 8px 26px; }
        .brand-icon { width:42px; height:42px; flex:0 0 42px; display:grid; place-items:center; border-radius:12px; background:#fff; }
        .brand-icon img { width:36px; height:36px; object-fit:contain; border-radius:inherit; }
        .brand-name { margin:0; font-size:18px; letter-spacing:.03em; }
        .brand-caption { margin:3px 0 0; color:#c6dfe2; font-size:10px; }
        .nav { display:grid; gap:7px; }
        .nav a { min-height:44px; display:flex; align-items:center; gap:12px; padding:0 12px; border-radius:10px; color:#e2eff0; font-size:13px; text-decoration:none; }
        .nav a:hover,.nav a.active { background:rgba(255,255,255,.17); color:#fff; }
        .nav a span { width:18px; flex:0 0 18px; text-align:center; }
        .sidebar-bottom { margin-top:auto; }
        .emergency-card { padding:14px; border-radius:12px; background:rgba(255,255,255,.13); }
        .emergency-card span { display:block; margin-bottom:5px; color:#d0e3e5; font-size:11px; }
        .emergency-card strong { font-size:20px; }
        .logout-form { margin:0; }
        .logout-button { display:block; width:100%; margin-top:12px; padding:12px 14px; border:1px solid rgba(255,255,255,.3); border-radius:9px; background:transparent; color:#e2eff0; font:inherit; font-size:13px; text-align:center; cursor:pointer; }
        .main { min-width:0; padding:clamp(22px,3vw,42px); }
        .heading { margin-bottom:22px; }
        .heading h1 { margin:0; font-size:clamp(26px,3vw,36px); letter-spacing:-.03em; }
        .heading p { margin:8px 0 0; color:var(--muted); line-height:1.6; }
        .columns { display:grid; grid-template-columns:minmax(0,1.2fr) minmax(280px,.8fr); gap:18px; align-items:start; }
        .card { padding:24px; border:1px solid var(--line); border-radius:18px; background:var(--surface); box-shadow:0 10px 32px rgb(26 57 62 / 5%); }
        .card h2 { margin:0 0 8px; font-size:18px; }
        .muted { color:var(--muted); font-size:13px; line-height:1.65; }
        .field { display:grid; gap:7px; margin-top:17px; font-size:13px; font-weight:700; }
        .field select,.field textarea { width:100%; min-height:44px; padding:11px 12px; border:1px solid var(--line); border-radius:10px; background:var(--surface); color:var(--text); font:inherit; font-weight:400; }
        .field textarea { min-height:96px; resize:vertical; }
        .location-box { margin-top:16px; padding:13px; border:1px solid var(--line); border-radius:12px; background:color-mix(in srgb,var(--surface) 92%,#dcefed); }
        .location-row { display:flex; align-items:center; gap:10px; }
        .location-row input { width:18px; height:18px; accent-color:var(--teal); }
        .location-row label { font-size:13px; font-weight:700; }
        .location-note { margin:6px 0 0 28px; color:var(--muted); font-size:12px; line-height:1.5; }
        .coords { display:none; margin:7px 0 0 28px; color:var(--teal); font-size:12px; }
        .actions { display:flex; flex-wrap:wrap; gap:9px; margin-top:18px; }
        .button { display:inline-flex; min-height:43px; align-items:center; justify-content:center; padding:0 16px; border:1px solid var(--teal); border-radius:10px; background:var(--teal); color:#fff; font:inherit; font-size:13px; font-weight:700; text-decoration:none; cursor:pointer; }
        .button.secondary { background:transparent; color:var(--teal); }
        .button.danger { border-color:#c84b37; background:#fff5f2; color:#b63f2d; }
        .button:disabled { opacity:.6; cursor:wait; }
        .notice { margin:0 0 16px; padding:12px 14px; border:1px solid #b9ded0; border-radius:11px; background:#effaf4; color:#216242; font-size:13px; line-height:1.55; }
        .notice.error { border-color:#efc5bc; background:#fff5f2; color:#a33d2d; }
        .status-pill { display:inline-flex; padding:6px 10px; border-radius:999px; background:#e9f6ef; color:#216242; font-size:12px; font-weight:700; text-transform:capitalize; }
        .status-pill.help { background:#fff0eb; color:#a33d2d; }
        .share-box { margin-top:18px; padding:15px; border:1px solid var(--line); border-radius:13px; background:var(--page); }
        .share-url { display:block; overflow-wrap:anywhere; margin-top:9px; color:var(--teal); font-size:12px; }
        .privacy-list { margin:14px 0 0; padding-left:19px; color:var(--muted); font-size:13px; line-height:1.75; }
        .current { display:grid; gap:12px; margin-top:18px; padding-top:16px; border-top:1px solid var(--line); }
        .current p { margin:0; font-size:13px; line-height:1.6; }
        code { overflow-wrap:anywhere; }
        @media(max-width:950px) { .columns { grid-template-columns:1fr; } }
        @media(max-width:900px) { .app { grid-template-columns:220px minmax(0,1fr); } }
        @media(max-width:680px) { .app { display:block; } .sidebar { min-height:0; padding:12px; } .brand { padding:0 6px 12px; } .nav { display:flex; gap:6px; overflow-x:auto; padding-bottom:4px; } .nav a { min-width:max-content; min-height:38px; padding:0 10px; font-size:12px; } .sidebar-bottom { display:none; } .main { padding:22px 14px 88px; } .card { padding:18px; } }
    </style>
</head>
<body>
<div class="app">
    @include('partials.sidebar')
    <main class="main">
        <header class="heading">
            <h1>Kabar Keluarga</h1>
            <p>Kirim kabar bahwa kamu aman atau membutuhkan bantuan, lalu bagikan tautan status kepada keluarga.</p>
        </header>

        @if(session('status'))<p class="notice">{{ session('status') }}</p>@endif
        @if(session('setup_required') || !$hasTable)
            <p class="notice error">Tabel fitur ini belum tersedia. Setelah perubahan database temanmu selesai, jalankan isi <code>database/migrations/create_family_safe_checks.sql</code> di Supabase SQL Editor.</p>
        @endif

        @if($errors->any())<div class="notice error">{{ $errors->first() }}</div>@endif

        @if(session('share_url'))
            <section class="card" style="margin-bottom:18px" aria-labelledby="shareTitle">
                <h2 id="shareTitle">Tautan status siap dibagikan</h2>
                <p class="muted">Kirim tautan ini kepada keluarga. Siapa pun yang memiliki tautan dapat melihat status yang kamu bagikan.</p>
                <a class="share-url" id="shareUrl" href="{{ session('share_url') }}">{{ session('share_url') }}</a>
                <div class="actions">
                    <button class="button" id="shareButton" type="button" data-url="{{ session('share_url') }}">Bagikan ke keluarga</button>
                    <button class="button secondary" id="copyButton" type="button" data-url="{{ session('share_url') }}">Salin tautan</button>
                </div>
            </section>
        @endif

        <div class="columns">
            <section class="card" aria-labelledby="checkTitle">
                <h2 id="checkTitle">Kirim status terbaru</h2>
                <p class="muted">Status sebelumnya akan diperbarui, bukan disimpan sebagai riwayat. Tautan baru berlaku 24 jam setelah perubahan database diterapkan.</p>
                @if($hasTable)
                <form method="POST" action="{{ route('family-safe-check.store') }}" id="safeCheckForm">
                    @csrf
                    <label class="field">Status saya
                        <select name="status" required>
                            <option value="aman" @selected(old('status', $check->status ?? 'aman') === 'aman')>Saya aman</option>
                            <option value="butuh_bantuan" @selected(old('status', $check->status ?? '') === 'butuh_bantuan')>Saya membutuhkan bantuan</option>
                        </select>
                    </label>
                    <label class="field">Kejadian terkait (opsional)
                        <select name="disaster_id">
                            <option value="">Tidak terkait dengan kejadian tertentu</option>
                            @foreach($disasters as $disaster)
                                <option value="{{ $disaster->id }}" @selected((string)old('disaster_id', $check->disaster_id ?? '') === (string)$disaster->id)>{{ $disaster->category }} · {{ $disaster->title }} — {{ $disaster->location }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="field">Pesan untuk keluarga (opsional)
                        <textarea name="message" maxlength="500" placeholder="Contoh: Saya sudah berada di tempat aman.">{{ old('message', $check->message ?? '') }}</textarea>
                    </label>
                    <div class="location-box">
                        <div class="location-row">
                            <input id="shareLocation" type="checkbox" value="1">
                            <label for="shareLocation">Sertakan lokasi saya</label>
                        </div>
                        <p class="location-note">Lokasi hanya dibagikan lewat tautan status ini. Centang jika kamu memang ingin keluarga melihat koordinatmu.</p>
                        <p class="coords" id="locationStatus" aria-live="polite">Lokasi belum diambil.</p>
                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">
                    </div>
                    <div class="actions">
                        <button class="button" type="submit">Simpan &amp; buat tautan keluarga</button>
                    </div>
                </form>
                @else
                    <p class="muted">Form akan aktif setelah tabel Family Safe Check dibuat di Supabase.</p>
                @endif

                @if($check)
                    <div class="current">
                        <p>Status tersimpan: <span class="status-pill {{ $check->status === 'butuh_bantuan' ? 'help' : '' }}">{{ str_replace('_', ' ', $check->status) }}</span></p>
                        <p>Pembaruan terakhir: {{ \Illuminate\Support\Carbon::parse($check->checked_at)->locale('id')->translatedFormat('j M Y, H.i') }}</p>
                        @if($check->disaster_id)
                            @php($relatedDisaster = $disasters->firstWhere('id', $check->disaster_id))
                            @if($relatedDisaster)<p>Kejadian terkait: {{ $relatedDisaster->category }} · {{ $relatedDisaster->title }} — {{ $relatedDisaster->location }}</p>@endif
                        @endif
                        @if($check->share_token_hash && (!$hasShareExpiry || ($check->share_expires_at && \Illuminate\Support\Carbon::parse($check->share_expires_at)->isFuture())))
                            @if($hasShareExpiry && $check->share_expires_at)<p>Tautan aktif sampai {{ \Illuminate\Support\Carbon::parse($check->share_expires_at)->locale('id')->translatedFormat('j M Y, H.i') }}.</p>@endif
                            <form method="POST" action="{{ route('family-safe-check.revoke') }}" onsubmit="return confirm('Nonaktifkan tautan status keluarga?')">
                                @csrf @method('DELETE')
                                <button class="button danger" type="submit">Nonaktifkan tautan lama</button>
                            </form>
                        @else
                            <p class="muted">Tautan lama sudah tidak aktif atau kedaluwarsa. Simpan status lagi untuk membuat tautan baru.</p>
                        @endif
                    </div>
                @endif
            </section>

            <aside class="card" aria-labelledby="aboutTitle">
                <h2 id="aboutTitle">Cara kerjanya</h2>
                <ol class="privacy-list">
                    <li>Pilih status aman atau membutuhkan bantuan.</li>
                    <li>Tambahkan kejadian atau lokasi hanya jika diperlukan.</li>
                    <li>Bagikan tautan melalui WhatsApp atau salin untuk dikirim sendiri.</li>
                    <li>Perbarui status kapan saja; tautan lama otomatis diganti.</li>
                </ol>
                <p class="muted" style="margin-top:16px">Tautan bersifat pribadi bagi siapa pun yang memilikinya dan akan kedaluwarsa setelah 24 jam jika perubahan database sudah diterapkan. Jangan bagikan ke grup publik. Fitur ini tidak menghubungi petugas darurat; untuk keadaan darurat hubungi 112 atau petugas setempat.</p>
            </aside>
        </div>
    </main>
</div>
<script>
    const shareLocation = document.getElementById('shareLocation');
    const locationStatus = document.getElementById('locationStatus');
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');

    shareLocation?.addEventListener('change', () => {
        latitudeInput.value = '';
        longitudeInput.value = '';
        locationStatus.style.display = 'block';
        if (!shareLocation.checked) {
            locationStatus.textContent = 'Lokasi tidak akan disertakan.';
            return;
        }
        if (!navigator.geolocation) {
            locationStatus.textContent = 'Browser tidak mendukung lokasi. Lokasi tidak disertakan.';
            shareLocation.checked = false;
            return;
        }
        locationStatus.textContent = 'Meminta izin lokasi perangkat…';
        navigator.geolocation.getCurrentPosition(position => {
            latitudeInput.value = position.coords.latitude;
            longitudeInput.value = position.coords.longitude;
            locationStatus.textContent = `Lokasi siap dibagikan (akurasi sekitar ${Math.round(position.coords.accuracy)} meter).`;
        }, () => {
            locationStatus.textContent = 'Lokasi tidak berhasil diambil. Coba lagi atau nonaktifkan pilihan lokasi.';
            shareLocation.checked = false;
        }, { enableHighAccuracy: true, timeout: 12000, maximumAge: 60000 });
    });

    document.getElementById('safeCheckForm')?.addEventListener('submit', event => {
        if (shareLocation.checked && (!latitudeInput.value || !longitudeInput.value)) {
            event.preventDefault();
            locationStatus.textContent = 'Tunggu sampai lokasi berhasil diambil sebelum menyimpan, atau hilangkan centang lokasi.';
            locationStatus.style.display = 'block';
        }
    });

    async function shareFamilyStatus(url) {
        if (navigator.share) {
            try { await navigator.share({ title: 'Status saya di SIGANA', text: 'Ini status terbaru saya. Buka tautan ini untuk melihatnya:', url }); return; }
            catch (error) { if (error.name === 'AbortError') return; }
        }
        try {
            await navigator.clipboard.writeText(url);
            alert('Tautan status berhasil disalin. Tempelkan ke chat keluarga.');
        } catch (error) {
            window.prompt('Salin tautan ini untuk dikirim ke keluarga:', url);
        }
    }
    document.getElementById('shareButton')?.addEventListener('click', event => shareFamilyStatus(event.currentTarget.dataset.url));
    document.getElementById('copyButton')?.addEventListener('click', event => shareFamilyStatus(event.currentTarget.dataset.url));
</script>
</body>
</html>
