<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow,noarchive">
    <title>Status Keluarga | SIGANA</title>
    <style>
        * { box-sizing:border-box; }
        body { min-height:100vh; display:grid; place-items:center; margin:0; padding:20px; background:#f2f6f5; color:#19373d; font-family:Arial,Helvetica,sans-serif; }
        .card { width:min(100%,560px); padding:clamp(22px,5vw,38px); border:1px solid #dce7e4; border-radius:20px; background:#fff; box-shadow:0 18px 60px rgb(26 57 62 / 9%); }
        .brand { display:flex; align-items:center; gap:11px; margin-bottom:25px; color:#105361; font-weight:800; letter-spacing:.06em; }
        .brand-mark { display:grid; width:42px; height:42px; place-items:center; border-radius:12px; background:#fff; }
        .brand-mark img { display:block; width:100%; height:100%; object-fit:contain; border-radius:inherit; }
        .status { display:inline-flex; padding:7px 12px; border-radius:999px; background:#e8f6ed; color:#216242; font-size:12px; font-weight:800; }
        .status.help { background:#fff0eb; color:#a33d2d; }
        h1 { margin:15px 0 8px; font-size:clamp(25px,6vw,34px); letter-spacing:-.03em; }
        .muted { color:#718286; font-size:14px; line-height:1.65; }
        .message { margin:20px 0; padding:15px; border-radius:12px; background:#f3f7f6; font-size:15px; line-height:1.65; white-space:pre-wrap; overflow-wrap:anywhere; }
        .details { display:grid; gap:11px; margin:20px 0 0; padding-top:17px; border-top:1px solid #e4ece9; }
        .details p { margin:0; font-size:13px; line-height:1.55; }
        .button { display:inline-flex; min-height:44px; align-items:center; justify-content:center; margin-top:20px; padding:0 16px; border-radius:10px; background:#105361; color:white; font-size:13px; font-weight:700; text-decoration:none; }
        .foot { margin-top:22px; padding-top:15px; border-top:1px solid #e4ece9; color:#718286; font-size:12px; line-height:1.6; }
    </style>
</head>
<body>
<main class="card">
    <div class="brand"><span class="brand-mark" aria-hidden="true"><img src="{{ asset('images/sigana-logo.jpg') }}" alt="" width="42" height="42"></span><span>SIGANA · KABAR KELUARGA</span></div>
    <span class="status {{ $check->status === 'butuh_bantuan' ? 'help' : '' }}">{{ $check->status === 'aman' ? 'Saya aman' : 'Membutuhkan bantuan' }}</span>
    <h1>{{ $check->name }}</h1>
    <p class="muted">Status terakhir diperbarui {{ \Illuminate\Support\Carbon::parse($check->checked_at)->locale('id')->translatedFormat('j M Y, H.i') }}.</p>
    @if($check->share_expires_at)<p class="muted">Tautan ini berlaku sampai {{ \Illuminate\Support\Carbon::parse($check->share_expires_at)->locale('id')->translatedFormat('j M Y, H.i') }}.</p>@endif

    @if($check->disaster_title)
        <div class="details"><p><strong>Kejadian terkait:</strong> {{ $check->disaster_category }} · {{ $check->disaster_title }}</p><p><strong>Wilayah kejadian:</strong> {{ $check->disaster_location }}</p></div>
    @endif
    @if($check->message)<div class="message">{{ $check->message }}</div>@endif
    @if($check->latitude !== null && $check->longitude !== null)
        <div class="details"><p><strong>Lokasi yang dibagikan:</strong> {{ $check->latitude }}, {{ $check->longitude }}</p></div>
        <a class="button" href="https://www.google.com/maps?q={{ $check->latitude }},{{ $check->longitude }}" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer">Lihat lokasi di peta</a>
    @endif
    @if($check->status === 'butuh_bantuan')
        <div class="details"><p><strong>Jika keadaan darurat, hubungi 112 atau petugas setempat.</strong> Tautan ini hanya membagikan status kepada keluarga dan tidak mengirim panggilan bantuan.</p></div>
        <a class="button" href="tel:112">Hubungi 112</a>
    @endif
    <p class="foot">Status dibagikan oleh pemilik akun SIGANA melalui tautan pribadi. Jika tautan tidak dapat dibuka, pemilik mungkin telah menonaktifkannya atau mengganti status.</p>
</main>
</body>
</html>
