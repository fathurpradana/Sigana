<aside class="sidebar" aria-label="Navigasi SIGANA">
    <div class="brand">
        <div class="brand-icon" aria-hidden="true">
            <img src="{{ asset('images/sigana-logo.jpg') }}" alt="" width="36" height="36">
        </div>
        <div>
            <h2 class="brand-name">SIGANA</h2>
            <p class="brand-caption">Monitoring Bencana Alam</p>
        </div>
    </div>

    <nav class="nav" aria-label="Menu utama">
        <span class="nav-section-label">Pemantauan</span>
        <a class="{{ request()->routeIs('dashboard', 'guest.home') ? 'active' : '' }}" href="{{ auth()->check() ? route('dashboard') : route('guest.home') }}"><span aria-hidden="true">⌂</span> Dashboard</a>
        <a class="{{ request()->routeIs('bencana.*') ? 'active' : '' }}" href="{{ route('bencana.index') }}"><span aria-hidden="true">⚠</span> Bencana</a>
        <a class="{{ request()->routeIs('peta.*') ? 'active' : '' }}" href="{{ route('peta.index') }}"><span aria-hidden="true">◎</span> Peta</a>
        <a class="{{ request()->routeIs('water-level.*') ? 'active' : '' }}" href="{{ route('water-level.index') }}"><span aria-hidden="true">≈</span> Pantau Air</a>

        <span class="nav-section-label">Tindakan Darurat</span>
        <a class="{{ request()->routeIs('bantuan.report*') ? 'active' : '' }}" href="{{ route('bantuan.report.form') }}"><span aria-hidden="true">＋</span> Lapor Bencana</a>
        @auth
            <a class="{{ request()->routeIs('family-safe-check.*') ? 'active' : '' }}" href="{{ route('family-safe-check.index') }}"><span aria-hidden="true">♡</span> Kabar Keluarga</a>
        @endauth
        <a class="{{ request()->routeIs('damage-scan.*') ? 'active' : '' }}" href="{{ route('damage-scan.index') }}"><span aria-hidden="true">⌕</span> Scan Kerusakan</a>

        <span class="nav-section-label">Panduan &amp; Akun</span>
        <a class="{{ request()->routeIs('tips.*') ? 'active' : '' }}" href="{{ route('tips.index') }}"><span aria-hidden="true">✦</span> Tips &amp; darurat</a>
        <a class="{{ request()->routeIs('bantuan.index') ? 'active' : '' }}" href="{{ route('bantuan.index') }}"><span aria-hidden="true">◌</span> Bantuan</a>
        <a class="{{ request()->routeIs('profil.*') ? 'active' : '' }}" href="{{ route('profil.index') }}"><span aria-hidden="true">♙</span> Profil</a>
    </nav>

    <div class="sidebar-bottom">
        <div class="emergency-card">
            <span>Keadaan darurat?</span>
            <strong>112</strong>
        </div>
        @if (auth()->check())
            <form class="logout-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-button" type="submit">Keluar dari akun</button>
            </form>
        @else
            <a class="logout-button" href="{{ route('login') }}">Masuk ke akun</a>
        @endif
    </div>
</aside>
