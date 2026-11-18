<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Kejadian | SIGANA</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="{{ asset('css/sigana-theme.css') }}?v=10">
    <script src="{{ asset('js/sigana-theme.js') }}?v=4" defer></script>
    <style>
        * { box-sizing: border-box; }
        :root { --teal:#105361; --page:var(--sigana-page,#f4f5f2); --text:var(--sigana-text,#19373d); --muted:var(--sigana-muted,#788889); --line:var(--sigana-line,#e1e8e5); --surface:var(--sigana-surface,#fff); }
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
        .nav a span { width:18px; text-align:center; }
        .sidebar-bottom { margin-top:auto; }
        .emergency-card { padding:14px; border-radius:12px; background:rgba(255,255,255,.13); }
        .emergency-card span { display:block; margin-bottom:5px; color:#d0e3e5; font-size:11px; }
        .emergency-card strong { font-size:20px; }
        .logout-button { display:block; width:100%; margin-top:12px; padding:12px 14px; box-sizing:border-box; border:1px solid rgba(255,255,255,.3); border-radius:9px; background:transparent; color:#e2eff0; font:inherit; font-size:13px; text-align:center; text-decoration:none; cursor:pointer; }
        .main { min-width:0; padding:clamp(22px,3vw,42px); }
        .page-heading { display:flex; align-items:flex-end; justify-content:space-between; gap:20px; margin-bottom:22px; }
        .page-heading h1 { margin:0; font-size:clamp(25px,3vw,34px); letter-spacing:-.03em; }
        .page-heading p { margin:7px 0 0; color:var(--muted); font-size:14px; }
        .map-card { overflow:hidden; border:1px solid var(--line); border-radius:20px; background:var(--surface); box-shadow:0 10px 32px rgb(26 57 62 / 6%); }
        .map-toolbar { display:flex; align-items:center; justify-content:space-between; gap:18px; padding:20px 22px; border-bottom:1px solid var(--line); }
        .map-toolbar h2 { margin:0; font-size:17px; }
        .map-toolbar p { margin:5px 0 0; color:var(--muted); font-size:12px; }
        .map-tools { display:flex; align-items:center; gap:10px; }
        .filter-list { display:flex; flex-wrap:wrap; gap:7px; }
        .map-filter,.locate-button { min-height:36px; padding:0 14px; border:1px solid var(--line); border-radius:999px; background:var(--surface); color:var(--text); font:inherit; font-size:12px; cursor:pointer; }
        .map-filter[aria-pressed="true"] { border-color:var(--teal); background:var(--teal); color:white; }
        .locate-button { display:flex; align-items:center; gap:7px; color:var(--teal); font-weight:700; }
        .locate-button:disabled { opacity:.65; cursor:wait; }
        .map-wrap { position:relative; padding:16px; }
        #sigana-map { width:100%; height:min(68vh,700px); min-height:460px; overflow:hidden; border-radius:14px; background:#b3d9e3; }
        .map-legend { position:absolute; z-index:500; left:28px; bottom:28px; display:flex; align-items:center; gap:14px; padding:11px 14px; border:1px solid #e0e8e6; border-radius:12px; background:rgba(255,255,255,.96); box-shadow:0 5px 16px rgb(20 45 50 / 15%); color:#44595c; font-size:12px; }
        .legend-item { display:inline-flex; align-items:center; gap:7px; white-space:nowrap; }
        .legend-dot { width:11px; height:11px; flex:0 0 11px; border-radius:50%; background:#09879a; box-shadow:0 0 0 2px #fff,0 0 0 3px #09879a; }
        .legend-dot.quake { background:#d58a24; box-shadow:0 0 0 2px #fff,0 0 0 3px #d58a24; }
        .legend-count { padding-left:12px; border-left:1px solid #dce5e3; color:#105361; font-weight:700; }
        .map-note { min-height:46px; display:flex; align-items:center; padding:10px 22px; border-top:1px solid var(--line); color:var(--muted); font-size:12px; }
        .route-panel { display:flex; align-items:center; justify-content:space-between; gap:16px; padding:13px 22px; border-bottom:1px solid var(--line); background:#f2f8f7; }
        .route-panel strong { display:block; color:#105361; font-size:13px; }
        .route-panel p { margin:4px 0 0; color:#607174; font-size:12px; line-height:1.5; }
        .route-panel .route-caution { margin-top:6px; color:#86632c; }
        .route-panel .route-disaster { margin-top:7px; color:var(--text); font-weight:700; }
        .route-panel .route-advice { margin-top:7px; padding:9px 11px; border-radius:9px; background:#fff7e8; color:#79551a; }
        .route-cancel { flex:0 0 auto; min-height:34px; padding:0 12px; border:1px solid #c9dcd9; border-radius:9px; background:#fff; color:#105361; font:inherit; font-size:12px; font-weight:700; cursor:pointer; }
        .route-panel[hidden] { display:none; }
        .leaflet-container { font-family:Arial,Helvetica,sans-serif; }
        .leaflet-control-zoom { overflow:hidden; border:1px solid #dce5e3!important; border-radius:10px; box-shadow:0 4px 14px rgb(25 55 61 / 14%)!important; }
        .leaflet-control-zoom a { color:#105361!important; }
        .sigana-marker { display:grid; width:34px; height:34px; place-items:center; border:2px solid #fff; border-radius:50%; box-shadow:0 3px 10px rgb(24 48 54 / 35%); color:white; font-size:16px; line-height:1; }
        .sigana-marker.flood { background:#07889d; }
        .sigana-marker.quake { background:#d58a24; }
        .sigana-marker.evacuation { background:#217453; font-size:13px; font-weight:800; }
        .popup-card { width:250px; }
        .popup-card img { width:100%; height:120px; display:block; margin-bottom:10px; border-radius:9px; object-fit:cover; background:#edf4f4; }
        .popup-card .popup-category { display:inline-flex; align-items:center; margin-bottom:7px; padding:4px 8px; border-radius:999px; background:#e8f4f4; color:#105361; font-size:10px; font-weight:700; }
        .popup-card .popup-category.quake { background:#fff3e2; color:#9a5a08; }
        .popup-card strong { display:block; margin-bottom:7px; color:#19373d; font-size:13px; line-height:1.4; }
        .popup-card p { margin:5px 0; color:#607174; font-size:11px; line-height:1.45; }
        .popup-card .popup-distance { color:#105361; font-weight:700; }
        .popup-actions { display:flex; gap:7px; margin-top:10px; }
        .popup-actions a { display:inline-flex; min-height:31px; align-items:center; justify-content:center; padding:0 9px; border:1px solid #dce8e7; border-radius:8px; color:#105361; font-size:11px; font-weight:700; text-decoration:none; }
        .popup-actions a:first-child { border-color:#105361; background:#105361; color:#fff; }
        .popup-actions a.evacuation-link { border-color:#087f8c; background:#087f8c; color:#fff; }
        .popup-actions a:hover { filter:brightness(.95); }
        @media(max-width:900px) { .app { grid-template-columns:220px minmax(0,1fr); } .map-toolbar { align-items:flex-start; flex-direction:column; } .map-tools { width:100%; justify-content:space-between; } }
        @media(max-width:680px) { .app { display:block; } .sidebar { min-height:0; padding:12px; } .brand { padding:0 6px 12px; } .nav { display:flex; gap:6px; overflow-x:auto; padding-bottom:4px; } .nav a { min-width:max-content; min-height:38px; padding:0 10px; font-size:12px; } .sidebar-bottom { display:none; } .main { padding:22px 14px; } .page-heading { align-items:flex-start; } .map-toolbar { padding:16px; } .map-tools { align-items:flex-start; flex-direction:column; } #sigana-map { min-height:420px; height:65vh; } .map-wrap { padding:10px; } .map-legend { left:18px; bottom:20px; gap:10px; padding:9px 11px; font-size:11px; } }
    </style>
</head>
<body>
<div class="app">
    @include('partials.sidebar')
    <main class="main">
        <header class="page-heading">
            <div>
                <h1>Peta kejadian bencana</h1>
                <p>Pantau lokasi kejadian Banjir dan Gempa Bumi yang telah diverifikasi.</p>
            </div>
        </header>

        <section class="map-card" aria-labelledby="mapTitle">
            <div class="map-toolbar">
                <div>
                    <h2 id="mapTitle">Peta Indonesia</h2>
                    <p>Penanda aktif ditampilkan selama 7 hari sejak verifikasi.</p>
                </div>
                <div class="map-tools">
                    <div class="filter-list" role="group" aria-label="Filter jenis bencana">
                        <button class="map-filter" type="button" data-filter="all" aria-pressed="true">Semua</button>
                        <button class="map-filter" type="button" data-filter="banjir" aria-pressed="false">Banjir</button>
                        <button class="map-filter" type="button" data-filter="gempa" aria-pressed="false">Gempa Bumi</button>
                    </div>
                    <button class="locate-button" id="locateMe" type="button">◎ <span>Lokasi saya</span></button>
                </div>
            </div>
            <div class="route-panel" id="routePanel" hidden>
                <div>
                    <strong>Rencana jalur evakuasi</strong>
                    <p class="route-disaster" id="routeDisasterContext"></p>
                    <p id="routeMessage">Tujuan resmi terdekat akan dicari otomatis.</p>
                    <p class="route-advice" id="routeAdvice" role="status" aria-live="polite"></p>
                    <p class="route-caution">Rute ini hanya perkiraan berkendara dari layanan peta publik, bukan arahan resmi. Rute tidak mengetahui banjir, kerusakan, atau penutupan jalan. Jangan ikuti bila kondisi lapangan berbahaya; patuhi arahan BPBD/petugas.</p>
                </div>
                <button class="route-cancel" id="cancelRoute" type="button">Tutup rute</button>
            </div>
            <div class="map-wrap">
                <div id="sigana-map" aria-label="Peta interaktif lokasi kejadian bencana"></div>
                <div class="map-legend" aria-label="Legenda peta">
                    <span class="legend-item"><span class="legend-dot"></span>Banjir</span>
                    <span class="legend-item"><span class="legend-dot quake"></span>Gempa</span>
                    <span class="legend-count" id="mapCount">0 kejadian</span>
                </div>
            </div>
            <div class="map-note" id="mapNote" aria-live="polite">Memuat lokasi kejadian…</div>
        </section>
    </main>
</div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const disasters = @json($disasters);
    const evacuationPoints = @json($evacuationPoints);
    const focusDisasterId = @json($focusDisasterId);
    const shouldPlanEvacuation = new URLSearchParams(window.location.search).get('plan') === 'evacuation';
    const map = L.map('sigana-map', { scrollWheelZoom: true }).setView([-2.5, 118], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    const markers = [];
    let activeFilter = 'all';
    let userPoint = null;
    let routeOrigin = null;
    let routeDisaster = null;
    let routeMode = false;
    let routeLine = null;
    let destinationMarker = null;
    let osrmQueue = Promise.resolve();
    let lastOsrmRequestAt = 0;

    function requestOsrm(url) {
        const request = osrmQueue.then(async () => {
            const wait = Math.max(0, 1100 - (Date.now() - lastOsrmRequestAt));
            if (wait) await new Promise(resolve => setTimeout(resolve, wait));
            lastOsrmRequestAt = Date.now();
            return fetch(url, { headers: { Accept: 'application/json' } });
        });
        osrmQueue = request.catch(() => undefined);
        return request;
    }
    const mapCount = document.getElementById('mapCount');
    const mapNote = document.getElementById('mapNote');
    const routePanel = document.getElementById('routePanel');
    const routeMessage = document.getElementById('routeMessage');
    const routeDisasterContext = document.getElementById('routeDisasterContext');
    const routeAdvice = document.getElementById('routeAdvice');

    function isQuake(item) { return String(item.category || '').toLocaleLowerCase('id').includes('gempa'); }
    function safeText(value) { return String(value ?? ''); }
    function formatDistance(from, to) {
        const radians = degrees => degrees * Math.PI / 180;
        const [lat1, lon1] = from;
        const [lat2, lon2] = to;
        const dLat = radians(lat2 - lat1);
        const dLon = radians(lon2 - lon1);
        const a = Math.sin(dLat / 2) ** 2 + Math.cos(radians(lat1)) * Math.cos(radians(lat2)) * Math.sin(dLon / 2) ** 2;
        const km = 6371 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return km < 1 ? `${Math.max(50, Math.round(km * 1000))} m dari lokasi Anda` : `${km.toFixed(1)} km dari lokasi Anda`;
    }
    function createPopup(item) {
        const wrapper = document.createElement('div');
        wrapper.className = 'popup-card';
        if (item.photo_url) {
            const image = document.createElement('img');
            image.src = item.photo_url;
            image.alt = 'Foto kejadian';
            image.loading = 'lazy';
            image.addEventListener('error', () => image.remove(), { once: true });
            wrapper.append(image);
        }
        const categoryBadge = document.createElement('span');
        categoryBadge.className = `popup-category${isQuake(item) ? ' quake' : ''}`;
        categoryBadge.textContent = `${safeText(item.category)} · ${safeText(item.status)}`;
        wrapper.append(categoryBadge);
        const title = document.createElement('strong');
        title.textContent = safeText(item.title);
        wrapper.append(title);
        const location = document.createElement('p');
        location.textContent = `Lokasi: ${safeText(item.location)}`;
        wrapper.append(location);
        if (item.occurred_at) {
            const occurred = document.createElement('p');
            occurred.textContent = `Waktu kejadian: ${safeText(item.occurred_at)}`;
            wrapper.append(occurred);
        }
        if (item.verified_at) {
            const verified = document.createElement('p');
            verified.textContent = `Diverifikasi: ${safeText(item.verified_at)}`;
            wrapper.append(verified);
        }
        if (userPoint) {
            const distance = document.createElement('p');
            distance.className = 'popup-distance';
            distance.textContent = formatDistance(userPoint, [item.latitude, item.longitude]);
            wrapper.append(distance);
        }
        const actions = document.createElement('div');
        actions.className = 'popup-actions';
        const detailLink = document.createElement('a');
        detailLink.href = item.url;
        detailLink.textContent = 'Detail kejadian';
        actions.append(detailLink);
        const evacuationLink = document.createElement('a');
        evacuationLink.className = 'evacuation-link';
        evacuationLink.href = item.evacuation_url;
        evacuationLink.textContent = 'Jalur evakuasi';
        evacuationLink.setAttribute('aria-label', `Rencanakan jalur evakuasi dari kejadian ${safeText(item.location)}`);
        actions.append(evacuationLink);
        wrapper.append(actions);
        return wrapper;
    }

    disasters.forEach(item => {
        const quake = isQuake(item);
        const icon = L.divIcon({
            className: '',
            html: `<span class="sigana-marker ${quake ? 'quake' : 'flood'}" aria-hidden="true">${quake ? '⌁' : '💧'}</span>`,
            iconSize: [34, 34],
            iconAnchor: [17, 17],
            popupAnchor: [0, -17]
        });
        const marker = L.marker([item.latitude, item.longitude], { icon }).bindPopup(createPopup(item));
        marker.siganaCategory = quake ? 'gempa' : 'banjir';
        marker.siganaItem = item;
        markers.push(marker);
    });

    function eligibleEvacuationPoints(item) {
        const hazard = isQuake(item) ? 'gempa' : 'banjir';
        return evacuationPoints.filter(point => String(point.disaster_id) === String(item.id)
            && (point.hazard_type === hazard || point.hazard_type === 'keduanya'));
    }

    function safetyAdvice(item) {
        if (isQuake(item)) {
            return 'Gempa: setelah guncangan berhenti, ikuti jalur/titik kumpul resmi dan jauhi bangunan yang rusak. Ikuti arahan petugas.';
        }
        return 'Banjir: jangan berjalan atau berkendara menerobos arus/area banjir. Ikuti arahan petugas menuju titik evakuasi.';
    }

    const localDisasterRadiusKm = 100;
    function distanceBetweenDisastersKm(first, second) {
        const radians = degrees => degrees * Math.PI / 180;
        const dLat = radians(second.latitude - first.latitude);
        const dLon = radians(second.longitude - first.longitude);
        const latitude = radians(first.latitude);
        const otherLatitude = radians(second.latitude);
        const h = Math.sin(dLat / 2) ** 2 + Math.cos(latitude) * Math.cos(otherLatitude) * Math.sin(dLon / 2) ** 2;
        return 6371 * 2 * Math.atan2(Math.sqrt(h), Math.sqrt(1 - h));
    }

    async function calculateEvacuationRoute(item, origin = routeOrigin) {
        if (routeLine) map.removeLayer(routeLine);
        if (destinationMarker) map.removeLayer(destinationMarker);
        routeLine = null;
        destinationMarker = null;

        const radians = degrees => degrees * Math.PI / 180;
        const candidates = eligibleEvacuationPoints(item)
            .sort((a, b) => {
                const distance = point => {
                    const dLat = radians(point.latitude - origin[0]);
                    const dLon = radians(point.longitude - origin[1]);
                    const h = Math.sin(dLat / 2) ** 2 + Math.cos(radians(origin[0])) * Math.cos(radians(point.latitude)) * Math.sin(dLon / 2) ** 2;
                    return 6371 * 2 * Math.atan2(Math.sqrt(h), Math.sqrt(1 - h));
                };
                return distance(a) - distance(b);
            })
            .slice(0, 20);
        if (!candidates.length) {
            routeMessage.textContent = `Belum ada tujuan evakuasi resmi yang terdaftar untuk ${item.category}.`;
            mapNote.textContent = `Belum ada titik evakuasi resmi untuk kejadian “${item.title}”. Minta admin menambahkan titik yang dikonfirmasi BPBD.`;
            return;
        }

        routeMessage.textContent = `Mencari tujuan resmi terdekat dari “${item.title}”…`;
        mapNote.textContent = 'Menghitung jarak jalan ke titik evakuasi yang terdaftar…';

        try {
            const coordinates = [origin, ...candidates.map(point => [point.latitude, point.longitude])]
                .map(([latitude, longitude]) => `${longitude},${latitude}`)
                .join(';');
            const destinationIndexes = candidates.map((_, index) => index + 1).join(';');
            const tableUrl = `https://router.project-osrm.org/table/v1/driving/${coordinates}?sources=0&destinations=${destinationIndexes}&annotations=distance,duration`;
            const tableResponse = await requestOsrm(tableUrl);
            if (!tableResponse.ok) throw new Error('table-service');
            const table = await tableResponse.json();
            const distances = table.distances?.[0] || [];
            const durations = table.durations?.[0] || [];
            const ranked = candidates.map((point, index) => ({ point, index, distance: distances[index], duration: durations[index] }))
                .filter(candidate => Number.isFinite(candidate.distance))
                .sort((a, b) => a.distance - b.distance);
            if (table.code !== 'Ok' || !ranked.length) throw new Error('no-routed-candidate');

            const selected = ranked[0];
            const routeCoordinates = `${origin[1]},${origin[0]};${selected.point.longitude},${selected.point.latitude}`;
            const routeUrl = `https://router.project-osrm.org/route/v1/driving/${routeCoordinates}?overview=full&geometries=geojson&steps=false`;
            const routeResponse = await requestOsrm(routeUrl);
            if (!routeResponse.ok) throw new Error('route-service');
            const routePayload = await routeResponse.json();
            const route = routePayload.routes?.[0];
            if (routePayload.code !== 'Ok' || !route?.geometry?.coordinates?.length) throw new Error('route-not-found');

            routeLine = L.geoJSON(route.geometry, {
                style: { color: '#087f8c', weight: 6, opacity: .9, lineCap: 'round', lineJoin: 'round' }
            }).addTo(map);
            const evacuationIcon = L.divIcon({
                className: '',
                html: '<span class="sigana-marker evacuation" aria-hidden="true">E</span>',
                iconSize: [34, 34], iconAnchor: [17, 17], popupAnchor: [0, -17]
            });
            const destinationPopup = document.createElement('div');
            const destinationName = document.createElement('strong');
            destinationName.textContent = selected.point.name;
            const destinationAddress = document.createElement('p');
            destinationAddress.textContent = selected.point.address;
            const destinationVerified = document.createElement('p');
            destinationVerified.textContent = `Dikonfirmasi admin: ${selected.point.verified_at || 'tanggal tidak tersedia'}`;
            const destinationSource = document.createElement('p');
            destinationSource.textContent = `Sumber: ${selected.point.source}`;
            destinationPopup.append(destinationName, destinationAddress, destinationVerified, destinationSource);
            destinationMarker = L.marker([selected.point.latitude, selected.point.longitude], { icon: evacuationIcon })
                .addTo(map)
                .bindPopup(destinationPopup);
            map.fitBounds(routeLine.getBounds().pad(.16), { maxZoom: 15 });

            const kilometers = (route.distance / 1000).toFixed(1);
            const minutes = Math.max(1, Math.round(route.duration / 60));
            const capacityText = selected.point.capacity ? ` · kapasitas tercatat ${Number(selected.point.capacity).toLocaleString('id-ID')} orang` : '';
            routeMessage.textContent = `Tujuan: ${selected.point.name} · ${kilometers} km · estimasi ${minutes} menit berkendara${capacityText}.`;
            mapNote.textContent = `Rute untuk kejadian “${item.title}” (${item.category}) menuju titik resmi yang sesuai. Pastikan kondisi dan arahan ke BPBD/petugas.`;
        } catch (error) {
            routeMessage.textContent = 'Rute otomatis belum dapat dihitung. Periksa koneksi layanan peta atau data koordinat titik evakuasi.';
            mapNote.textContent = 'Tidak ada rute jalan yang tersedia untuk tujuan terdaftar. Ikuti arahan resmi BPBD/petugas.';
        }
    }

    function beginEvacuationPlan(item, origin = [item.latitude, item.longitude]) {
        routeDisaster = item;
        routeOrigin = origin;
        routeMode = true;
        routePanel.hidden = false;
        routeDisasterContext.textContent = `${item.category} · ${item.title} · ${item.location}`;
        routeAdvice.textContent = safetyAdvice(item);
        routeMessage.textContent = `Mencari titik evakuasi resmi terdekat untuk ${item.category}…`;
        activeFilter = 'all';
        applyFilter(activeFilter);
        mapNote.textContent = `Fokus wilayah: ${item.location}. Menampilkan kejadian dalam radius ${localDisasterRadiusKm} km dari titik terpilih.`;
        map.setView(routeOrigin, 13);
        const marker = markers.find(candidate => String(candidate.siganaItem.id) === String(item.id));
        if (marker) marker.openPopup();
        calculateEvacuationRoute(item, routeOrigin);
    }

    function applyFilter(filter) {
        activeFilter = filter;
        let visible = 0;
        markers.forEach(marker => {
            const inSelectedArea = !routeMode || !routeDisaster
                || distanceBetweenDisastersKm(routeDisaster, marker.siganaItem) <= localDisasterRadiusKm;
            const show = inSelectedArea && (filter === 'all' || marker.siganaCategory === filter);
            if (show) { marker.addTo(map); visible++; } else { map.removeLayer(marker); }
        });
        mapCount.textContent = routeMode
            ? `${visible} kejadian sekitar`
            : `${visible} kejadian`;
        mapNote.textContent = visible
            ? (routeMode
                ? `${visible} kejadian di sekitar “${routeDisaster.location}” ditampilkan. Fokus wilayah ${localDisasterRadiusKm} km.`
                : `${visible} kejadian terverifikasi dengan koordinat ditampilkan pada peta.`)
            : 'Belum ada kejadian terverifikasi dengan koordinat untuk filter ini.';
        document.querySelectorAll('.map-filter').forEach(button => {
            button.setAttribute('aria-pressed', String(button.dataset.filter === filter));
        });
        const visibleMarkers = markers.filter(marker => {
            const inSelectedArea = !routeMode || !routeDisaster
                || distanceBetweenDisastersKm(routeDisaster, marker.siganaItem) <= localDisasterRadiusKm;
            return inSelectedArea && (filter === 'all' || marker.siganaCategory === filter);
        });
        if (visibleMarkers.length > 1) {
            map.fitBounds(L.featureGroup(visibleMarkers).getBounds().pad(0.18), { maxZoom: 8 });
        } else if (visibleMarkers.length === 1) {
            map.setView(visibleMarkers[0].getLatLng(), 8);
        }
    }
    document.querySelectorAll('.map-filter').forEach(button => button.addEventListener('click', () => applyFilter(button.dataset.filter)));
    applyFilter(activeFilter);

    let userMarker = null;
    function locateUser(button = null) {
        if (!navigator.geolocation) {
            mapNote.textContent = 'Browser ini tidak mendukung fitur lokasi.';
            return;
        }
        if (button) button.disabled = true;
        mapNote.textContent = 'Meminta izin lokasi perangkat…';
        navigator.geolocation.getCurrentPosition(position => {
            const point = [position.coords.latitude, position.coords.longitude];
            userPoint = point;
            const shouldRecalculateRoute = routeMode && routeDisaster;
            if (routeMode) {
                routeOrigin = point;
                routeMessage.textContent = `Mencari tujuan evakuasi resmi terdekat dari lokasi Anda…`;
                mapNote.textContent = 'Lokasi perangkat menjadi titik awal pencarian rute otomatis.';
            }
            if (userMarker) {
                userMarker.setLatLng(point);
            } else {
                userMarker = L.circleMarker(point, { radius: 8, color: '#fff', weight: 3, fillColor: '#126b7c', fillOpacity: 1 }).addTo(map);
                userMarker.bindPopup('Lokasi Anda');
            }
            markers.forEach(marker => marker.setPopupContent(createPopup(marker.siganaItem)));
            userMarker.openPopup();
            map.flyTo(point, 10);
            if (shouldRecalculateRoute) calculateEvacuationRoute(routeDisaster, point);
            else if (!routeMode) mapNote.textContent = 'Peta dipusatkan pada lokasi perangkat Anda.';
            if (button) button.disabled = false;
        }, () => {
            mapNote.textContent = 'Lokasi tidak tersedia. Izinkan akses lokasi pada browser lalu coba lagi.';
            if (button) button.disabled = false;
        }, { enableHighAccuracy: true, timeout: 10000 });
    }

    document.getElementById('cancelRoute').addEventListener('click', () => {
        if (routeLine) map.removeLayer(routeLine);
        if (destinationMarker) map.removeLayer(destinationMarker);
        routeLine = null;
        destinationMarker = null;
        routeMode = false;
        routeOrigin = null;
        routeDisaster = null;
        routePanel.hidden = true;
        applyFilter(activeFilter);
        mapNote.textContent = 'Rute evakuasi ditutup.';
    });

    document.getElementById('locateMe').addEventListener('click', function () { locateUser(this); });
    const focusedItem = disasters.find(item => String(item.id) === String(focusDisasterId));
    if (focusedItem) {
        const focusedMarker = markers.find(marker => String(marker.siganaItem.id) === String(focusedItem.id));
        if (focusedMarker) focusedMarker.openPopup();
        if (shouldPlanEvacuation) beginEvacuationPlan(focusedItem);
        else map.setView([focusedItem.latitude, focusedItem.longitude], 11);
    } else {
        locateUser();
    }
</script>
</body>
</html>
