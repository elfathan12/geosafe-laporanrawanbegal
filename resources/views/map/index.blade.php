<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Interaktif - GeoSafe</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-w: 340px;
            --blue-deep: #0a1a4e;
            --blue-mid: #1d4ed8;
            --blue-bright: #3b82f6;
            --accent: #06b6d4;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body, html {
            height: 100%;
            overflow: hidden;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #0f172a;
        }

        h1, h2, h3, h4, .heading {
            font-family: 'Space Grotesk', sans-serif;
        }

        /* ===== LAYOUT ===== */
        .app-shell {
            display: flex;
            height: 100vh;
            width: 100vw;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-w);
            min-width: var(--sidebar-w);
            height: 100%;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            z-index: 20;
            box-shadow: 4px 0 30px rgba(0,0,0,0.15);
            position: relative;
        }

        /* Sidebar header gradient strip */
        .sidebar-header {
            background: linear-gradient(135deg, #0a1a4e 0%, #1a3a8f 60%, #1d4ed8 100%);
            padding: 20px 20px 16px;
            flex-shrink: 0;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: rgba(191,219,254,0.85);
            text-decoration: none;
            margin-bottom: 14px;
            transition: color 0.2s;
        }
        .back-link:hover { color: #ffffff; }

        .sidebar-title {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.2;
        }
        .sidebar-subtitle {
            font-size: 11.5px;
            color: rgba(191,219,254,0.7);
            margin-top: 4px;
        }

        /* Search */
        .search-wrap {
            padding: 14px 16px 12px;
            background: #fff;
            border-bottom: 1px solid #f1f5f9;
            flex-shrink: 0;
        }

        .search-box {
            position: relative;
            display: flex;
            align-items: center;
        }
        .search-icon {
            position: absolute;
            left: 11px;
            color: #94a3b8;
            width: 15px;
            height: 15px;
            pointer-events: none;
        }
        .search-input {
            width: 100%;
            padding: 9px 36px 9px 34px;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 13px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #334155;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .search-input:focus {
            border-color: #3b82f6;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
        }
        .search-input::placeholder { color: #94a3b8; }
        .search-clear {
            position: absolute;
            right: 10px;
            color: #94a3b8;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: color 0.2s;
        }
        .search-clear:hover { color: #ef4444; }

        /* Stats strip */
        .stats-strip {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            flex-shrink: 0;
        }
        .stat-pill {
            padding: 10px 8px;
            text-align: center;
            border-right: 1px solid #e2e8f0;
        }
        .stat-pill:last-child { border-right: none; }
        .stat-pill-num {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 18px;
            font-weight: 700;
            line-height: 1;
        }
        .stat-pill-label { font-size: 9.5px; color: #64748b; margin-top: 3px; font-weight: 500; }

        /* List */
        .list-area {
            flex: 1;
            overflow-y: auto;
            padding: 12px;
        }
        .list-area::-webkit-scrollbar { width: 4px; }
        .list-area::-webkit-scrollbar-track { background: transparent; }
        .list-area::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

        /* Jalur card */
        .jalur-card {
            padding: 13px 14px;
            margin-bottom: 8px;
            background: #fff;
            border: 1.5px solid #f1f5f9;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.22s cubic-bezier(0.34,1.56,0.64,1);
            position: relative;
            overflow: hidden;
        }
        .jalur-card::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 4px;
            border-radius: 4px 0 0 4px;
            transition: opacity 0.2s;
        }
        .jalur-card.high::before  { background: #ef4444; }
        .jalur-card.med::before   { background: #f59e0b; }
        .jalur-card.low::before   { background: #22c55e; }

        .jalur-card:hover {
            border-color: #bfdbfe;
            background: #f0f7ff;
            transform: translateX(3px);
            box-shadow: 0 4px 16px rgba(59,130,246,0.1);
        }
        .jalur-card.active {
            border-color: #3b82f6;
            background: #eff6ff;
            box-shadow: 0 4px 20px rgba(59,130,246,0.15);
        }

        .card-name {
            font-weight: 700;
            font-size: 13px;
            color: #1e293b;
            margin-bottom: 7px;
            font-family: 'Space Grotesk', sans-serif;
            padding-left: 6px;
        }
        .card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-left: 6px;
        }

        /* Risk badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 10.5px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 6px;
            letter-spacing: 0.3px;
        }
        .badge-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
        .badge.high { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .badge.med  { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
        .badge.low  { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        .badge.high .badge-dot { background: #ef4444; }
        .badge.med  .badge-dot { background: #f59e0b; }
        .badge.low  .badge-dot { background: #22c55e; }

        /* Arrow icon */
        .card-arrow {
            color: #94a3b8;
            transition: color 0.2s, transform 0.2s;
        }
        .jalur-card:hover .card-arrow { color: #3b82f6; transform: translateX(2px); }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
        }
        .empty-icon {
            width: 56px; height: 56px;
            background: #f1f5f9;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
        }

        /* Result info bar */
        .result-bar {
            padding: 8px 16px;
            background: #eff6ff;
            border-bottom: 1px solid #dbeafe;
            font-size: 11.5px;
            color: #1d4ed8;
            font-weight: 600;
            flex-shrink: 0;
        }

        /* Legend footer */
        .sidebar-legend {
            padding: 12px 16px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            flex-shrink: 0;
        }
        .legend-title {
            font-size: 10px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
        }
        .legend-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 5px;
        }
        .legend-line {
            width: 28px; height: 4px;
            border-radius: 2px;
            flex-shrink: 0;
        }
        .legend-label { font-size: 11.5px; color: #475569; font-weight: 500; }

        /* ===== MAP AREA ===== */
        #map {
            flex: 1;
            height: 100%;
            z-index: 10;
        }

        /* ===== MAP OVERLAY TOP BAR ===== */
        .map-topbar {
            position: absolute;
            top: 16px;
            right: 16px;
            z-index: 100;
            display: flex;
            gap: 8px;
        }
        .map-pill {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(12px);
            border-radius: 10px;
            padding: 8px 14px;
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .map-pill-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #22c55e;
            animation: pulse-pill 2s ease infinite;
        }
        @keyframes pulse-pill {
            0%,100% { transform: scale(1); opacity:1; }
            50% { transform: scale(1.4); opacity:0.7; }
        }

        /* ===== LEAFLET POPUP CUSTOM ===== */
        .leaflet-popup-content-wrapper {
            border-radius: 16px !important;
            box-shadow: 0 12px 40px rgba(0,0,0,0.18) !important;
            border: none !important;
            padding: 0 !important;
            overflow: hidden;
        }
        .leaflet-popup-content { margin: 0 !important; }
        .leaflet-popup-tip-container { margin-top: -1px; }
        .leaflet-popup-tip { background: #fff !important; }

        .popup-inner { padding: 18px 20px; min-width: 220px; }
        .popup-header {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
            line-height: 1.3;
        }
        .popup-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
            font-size: 12.5px;
            color: #475569;
        }
        .popup-row strong { color: #1e293b; }
        .popup-divider {
            height: 1px;
            background: #f1f5f9;
            margin: 10px 0;
        }
        .popup-desc {
            font-size: 12px;
            color: #64748b;
            line-height: 1.6;
        }
        .popup-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }

        /* ===== MOBILE ===== */
        @media (max-width: 767px) {
            .app-shell { flex-direction: column; }
            .sidebar {
                width: 100%;
                min-width: 100%;
                height: 42vh;
            }
            #map { height: 58vh; }
            .stats-strip { display: none; }
        }
    </style>
</head>
<body>
<div class="app-shell">

    <!-- ========== SIDEBAR ========== -->
    <div class="sidebar">

        <!-- Header -->
        <div class="sidebar-header">
            <a href="/" class="back-link">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Beranda
            </a>
            <div class="sidebar-title">Daftar Jalur Rawan</div>
            <div class="sidebar-subtitle">Peta interaktif keamanan jalan — GeoSafe WebGIS</div>
        </div>

        <!-- Search -->
        <div class="search-wrap">
            <form action="{{ url('/peta') }}" method="GET">
                <div class="search-box">
                    <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama jalan atau daerah..." class="search-input" autocomplete="off">
                    @if(request('cari'))
                        <a href="{{ url('/peta') }}" class="search-clear">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Result bar -->
        @if(request('cari'))
        <div class="result-bar">
            <svg style="display:inline;vertical-align:-2px;margin-right:4px;" width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Hasil untuk: "{{ request('cari') }}"
        </div>
        @endif

        <!-- Stats strip -->
        <div class="stats-strip">
            <div class="stat-pill">
                <div class="stat-pill-num" style="color:#ef4444;">
                    {{ isset($jalur_rawan) ? $jalur_rawan->where('tingkat_kerawanan','Tinggi')->count() : '—' }}
                </div>
                <div class="stat-pill-label">Rawan Tinggi</div>
            </div>
            <div class="stat-pill">
                <div class="stat-pill-num" style="color:#f59e0b;">
                    {{ isset($jalur_rawan) ? $jalur_rawan->where('tingkat_kerawanan','Sedang')->count() : '—' }}
                </div>
                <div class="stat-pill-label">Rawan Sedang</div>
            </div>
            <div class="stat-pill">
                <div class="stat-pill-num" style="color:#22c55e;">
                    {{ isset($jalur_rawan) ? $jalur_rawan->where('tingkat_kerawanan','Rendah')->count() : '—' }}
                </div>
                <div class="stat-pill-label">Rawan Rendah</div>
            </div>
        </div>

        <!-- List Area -->
        <div class="list-area" id="list-area">
            @forelse($jalur_rawan as $index => $jalur)
                @php
                    $level = $jalur->tingkat_kerawanan;
                    $cls = $level === 'Tinggi' ? 'high' : ($level === 'Sedang' ? 'med' : 'low');
                    $label = $level === 'Tinggi' ? 'TINGGI' : ($level === 'Sedang' ? 'SEDANG' : 'RENDAH');
                @endphp
                <div onclick="fokusKeLokasi({{ $index }}, this)"
                     class="jalur-card {{ $cls }}"
                     data-index="{{ $index }}">
                    <div class="card-name">{{ $jalur->nama_jalan }}</div>
                    <div class="card-footer">
                        <span class="badge {{ $cls }}">
                            <span class="badge-dot"></span>
                            {{ $label }}
                        </span>
                        <svg class="card-arrow" width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>
            @empty
                <div class="empty-state" id="empty-state">
                    <div class="empty-icon">
                        <svg width="28" height="28" fill="none" stroke="#94a3b8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p style="font-size:13px;font-weight:600;color:#334155;margin-bottom:4px;">Tidak Ada Data Ditemukan</p>
                    <p style="font-size:12px;color:#94a3b8;">Data jalur rawan tidak ditemukan di database.<br>
                        <span id="status-peta-global" style="color:#3b82f6;font-weight:600;display:block;margin-top:6px;">Mencari di peta global...</span>
                    </p>
                </div>
            @endforelse
        </div>

        <!-- Legend footer -->
        <div class="sidebar-legend">
            <div class="legend-title">Legenda Peta</div>
            <div class="legend-row">
                <div class="legend-line" style="background:#ef4444;"></div>
                <span class="legend-label">Rawan Tinggi — Hindari</span>
            </div>
            <div class="legend-row">
                <div class="legend-line" style="background:#f59e0b;"></div>
                <span class="legend-label">Rawan Sedang — Waspada</span>
            </div>
            <div class="legend-row" style="margin-bottom:0">
                <div class="legend-line" style="background:#22c55e;"></div>
                <span class="legend-label">Rawan Rendah — Relatif Aman</span>
            </div>
        </div>
    </div>
    <!-- ========== END SIDEBAR ========== -->

    <!-- ========== MAP AREA ========== -->
    <div style="flex:1;position:relative;">

        <!-- Top-right floating status pill -->
        <div class="map-topbar">
            <div class="map-pill">
                <span class="map-pill-dot"></span>
                Peta Aktif
            </div>
            <div class="map-pill" style="cursor:pointer;" onclick="map.setView([3.5952,98.6722],13)">
                <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Reset View
            </div>
        </div>

        <div id="map" style="width:100%;height:100%;"></div>
    </div>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // ===== 1. INIT MAP =====
    var map = L.map('map', {
        zoomControl: true,
        attributionControl: true
    }).setView([3.5952, 98.6722], 13);

    // Custom tile — CartoDB Positron (cleaner, more beautiful)
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> &copy; <a href="https://carto.com/attributions">CARTO</a>'
    }).addTo(map);

    // Custom zoom control position
    map.zoomControl.setPosition('bottomright');

    // ===== 2. DATA & DRAWING =====
    var dataJalur = {!! json_encode($jalur_rawan) !!};
    var referensiGarisPeta = [];
    var activeCard = null;

    dataJalur.forEach(function(jalur, index) {
        var geojsonFeature = JSON.parse(jalur.geojson);

        var warnaGaris = '#22c55e';
        if (jalur.tingkat_kerawanan === 'Tinggi')  warnaGaris = '#ef4444';
        else if (jalur.tingkat_kerawanan === 'Sedang') warnaGaris = '#f59e0b';

        var badgeStyle = '';
        if (jalur.tingkat_kerawanan === 'Tinggi')  badgeStyle = 'background:#fef2f2;color:#dc2626;border:1px solid #fecaca;';
        else if (jalur.tingkat_kerawanan === 'Sedang') badgeStyle = 'background:#fffbeb;color:#d97706;border:1px solid #fde68a;';
        else badgeStyle = 'background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;';

        // Draw glow shadow line first
        L.geoJSON(geojsonFeature, {
            style: {
                color: warnaGaris,
                weight: 16,
                opacity: 0.12,
                lineCap: 'round',
                lineJoin: 'round'
            }
        }).addTo(map);

        // Draw main line
        var lineLayer = L.geoJSON(geojsonFeature, {
            style: {
                color: warnaGaris,
                weight: 5,
                opacity: 0.92,
                lineCap: 'round',
                lineJoin: 'round'
            }
        }).addTo(map);

        // Hover effect
        lineLayer.on('mouseover', function() {
            this.setStyle({ weight: 8, opacity: 1 });
        });
        lineLayer.on('mouseout', function() {
            this.setStyle({ weight: 5, opacity: 0.92 });
        });

        // Beautiful popup
        var keterangan = jalur.keterangan ? jalur.keterangan : 'Tidak ada keterangan tambahan.';
        var popupContent =
            "<div class='popup-inner'>" +
                "<div class='popup-header'>" + jalur.nama_jalan + "</div>" +
                "<div class='popup-row'>" +
                    "<strong>Tingkat Kerawanan:</strong>" +
                    "<span class='popup-badge' style='" + badgeStyle + "'>" + jalur.tingkat_kerawanan + "</span>" +
                "</div>" +
                "<div class='popup-divider'></div>" +
                "<div class='popup-desc'>" + keterangan + "</div>" +
            "</div>";

        lineLayer.bindPopup(popupContent, {
            maxWidth: 280,
            className: 'geosafe-popup'
        });

        referensiGarisPeta[index] = lineLayer;
    });

    // ===== 3. FOCUS FUNCTION =====
    function fokusKeLokasi(index, cardEl) {
        var targetGaris = referensiGarisPeta[index];
        if (!targetGaris) return;

        // Deactivate previous card
        if (activeCard) activeCard.classList.remove('active');
        if (cardEl) {
            cardEl.classList.add('active');
            activeCard = cardEl;
        }

        map.flyToBounds(targetGaris.getBounds(), {
            padding: [60, 60],
            duration: 1.2,
            easeLinearity: 0.4
        });

        setTimeout(function() { targetGaris.openPopup(); }, 1300);
    }

    // ===== 4. SEARCH & GEOCODING =====
    @if(request('cari'))
        var keyword = "{{ request('cari') }}";
        if (dataJalur.length === 0) {
            fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(keyword))
                .then(r => r.json())
                .then(data => {
                    var el = document.getElementById('status-peta-global');
                    if (data.length > 0) {
                        var lat = data[0].lat, lon = data[0].lon, name = data[0].display_name;
                        if(el) { el.style.color='#16a34a'; el.textContent = 'Lokasi ditemukan di peta global.'; }
                        map.flyTo([lat, lon], 15, { duration: 1.5 });

                        // Custom marker
                        var markerHtml = "<div style='width:32px;height:32px;background:#1d4ed8;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid #fff;box-shadow:0 4px 12px rgba(0,0,0,0.3);'></div>";
                        var icon = L.divIcon({ html: markerHtml, className:'', iconSize:[32,32], iconAnchor:[16,32] });

                        L.marker([lat, lon], { icon })
                            .addTo(map)
                            .bindPopup(
                                "<div class='popup-inner'>" +
                                "<div class='popup-header' style='color:#1d4ed8;'>Lokasi Ditemukan</div>" +
                                "<div class='popup-desc'>" + name + "</div>" +
                                "</div>"
                            )
                            .openPopup();
                    } else {
                        if(el) { el.style.color='#ef4444'; el.textContent = 'Lokasi tidak ditemukan.'; }
                    }
                })
                .catch(() => {
                    var el = document.getElementById('status-peta-global');
                    if(el) el.textContent = 'Gagal mengambil data peta.';
                });
        } else if (dataJalur.length === 1) {
            fokusKeLokasi(0, document.querySelector('.jalur-card'));
        }
    @endif
</script>
</body>
</html>