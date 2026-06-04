<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GeoSafe - WebGIS Pemetaan Rawan Begal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue-deep: #0f2460;
            --blue-mid: #1d4ed8;
            --blue-bright: #3b82f6;
            --blue-light: #93c5fd;
            --accent-cyan: #06b6d4;
            --accent-teal: #0d9488;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f0f4ff;
            color: #1e293b;
        }

        h1, h2, h3, .heading-font {
            font-family: 'Space Grotesk', sans-serif;
        }

        /* ====== NAVBAR ====== */
        .navbar {
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(59,130,246,0.12);
        }

        /* ====== HERO ====== */
        .hero-grid {
            background-image:
                linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(70px);
            opacity: 0.35;
            animation: blobFloat 8s ease-in-out infinite;
        }

        @keyframes blobFloat {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-30px) scale(1.06); }
        }

        /* ====== STAT CARD ====== */
        .stat-card {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 20px;
            transition: transform 0.3s ease, background 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            background: rgba(255,255,255,0.22);
        }

        /* ====== SECTION DIVIDER ====== */
        .wave-divider svg {
            display: block;
            width: 100%;
        }

        /* ====== FEATURE CARD ====== */
        .feature-card {
            background: #fff;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            transition: all 0.35s cubic-bezier(0.34,1.56,0.64,1);
            position: relative;
            overflow: hidden;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--blue-mid), var(--accent-cyan));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.35s ease;
        }
        .feature-card:hover::before { transform: scaleX(1); }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 24px 60px rgba(29,78,216,0.12);
        }

        /* ====== CTA SECTION ====== */
        .cta-bg {
            background: linear-gradient(135deg, #0f2460, #1d4ed8);
            position: relative;
            overflow: hidden;
        }
        .cta-bg::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 32px 32px;
        }

        /* ====== RISK BADGE ====== */
        .badge-high { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .badge-med  { background: #fff7ed; color: #ea580c; border: 1px solid #fed7aa; }
        .badge-low  { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }

        /* ====== FAQ ACCORDION ====== */
        .faq-item details summary { cursor: pointer; list-style: none; }
        .faq-item details summary::-webkit-details-marker { display: none; }
        .faq-item details[open] summary .faq-icon { transform: rotate(45deg); }
        .faq-icon { transition: transform 0.3s ease; }

        /* ====== SCROLL ANIMATIONS ====== */
        .reveal {
            opacity: 0;
            transform: translateY(32px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }
        .reveal-delay-4 { transition-delay: 0.4s; }

        /* ====== TICKER ====== */
        .ticker-wrap { overflow: hidden; }
        .ticker-inner {
            display: flex;
            gap: 60px;
            animation: ticker 18s linear infinite;
            white-space: nowrap;
        }
        @keyframes ticker {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f0f4ff; }
        ::-webkit-scrollbar-thumb { background: #93c5fd; border-radius: 8px; }
    </style>
</head>
<body class="antialiased flex flex-col min-h-screen">
    @if(session('success'))
    <div id="notif-sukses" class="fixed top-20 left-1/2 transform -translate-x-1/2 z-[100] w-full max-w-md px-4">
        <div class="bg-green-600 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center justify-between">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <p class="text-sm font-bold">{{ session('success') }}</p>
            </div>
            <button onclick="document.getElementById('notif-sukses').remove()" class="text-white/80 hover:text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </div>
    <script>
        setTimeout(() => { document.getElementById('notif-sukses')?.remove(); }, 5000);
    </script>
    @endif

    <!-- ====== NAVBAR ====== -->
    <nav class="navbar fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-cyan-500 flex items-center justify-center shadow-lg">
                        <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-gray-900">Geo<span class="text-blue-600">Safe</span></span>
                </div>

                <div class="hidden md:flex items-center gap-1">
                    <a href="#beranda" class="text-sm font-medium text-gray-500 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-lg transition">Beranda</a>
                    <a href="#fitur" class="text-sm font-medium text-gray-500 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-lg transition">Fitur</a>
                    <a href="#cara-kerja" class="text-sm font-medium text-gray-500 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-lg transition">Cara Kerja</a>
                    <a href="/peta" class="text-sm font-medium text-gray-500 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-lg transition">Peta Interaktif</a>
                    <div class="w-px h-6 bg-gray-200 mx-2"></div>
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-gray-900 hover:bg-gray-800 text-white px-4 py-2 rounded-full text-sm font-semibold transition">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-500 hover:text-blue-600 px-3 py-2 rounded-lg transition">
                            Login Admin
                        </a>
                    @endauth
                   <a href="{{ route('lapor.create') }}" class="text-sm font-semibold text-blue-600 border border-blue-600 px-5 py-2 rounded-full hover:bg-blue-50 transition mr-2">
    Lapor Jalur Rawan
</a>
<a href="/peta" class="bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-700 hover:to-blue-600 text-white px-5 py-2 rounded-full text-sm font-semibold transition shadow-md shadow-blue-200 flex items-center gap-1.5">
    Lihat Peta
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
</a>
                </div>

                <!-- Mobile menu btn -->
                <div class="flex md:hidden items-center">
                    <a href="/peta" class="bg-blue-600 text-white px-4 py-2 rounded-full text-sm font-semibold">Lihat Peta</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ====== HERO ====== -->
    <section id="beranda" class="hero-grid text-white pt-28 pb-0 relative" style="background:linear-gradient(135deg,#0a1a4e 0%,#0f2460 35%,#1a3a8f 65%,#1d4ed8 100%);overflow:hidden;">
        <!-- Blobs -->
        <div class="blob w-96 h-96 bg-blue-400" style="top:-80px;right:-60px;animation-delay:0s"></div>
        <div class="blob w-72 h-72 bg-cyan-400" style="top:200px;left:-80px;animation-delay:3s"></div>
        <div class="blob w-56 h-56 bg-indigo-500" style="bottom:100px;right:20%;animation-delay:5s"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            <!-- Badge -->
            <div class="flex justify-center mb-6">
                <span class="inline-flex items-center gap-2 py-1.5 px-4 rounded-full text-sm font-semibold tracking-wider" style="border:1px solid rgba(147,197,253,0.5);background:rgba(255,255,255,0.12);color:#bfdbfe;">
                    <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse" style="flex-shrink:0;"></span>
                    SISTEM INFORMASI GEOGRAFIS · WEBGIS
                </span>
            </div>

            <!-- Headline -->
            <h1 class="text-center text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight" style="color:#ffffff;text-shadow:0 2px 20px rgba(0,0,0,0.5);">
                Pelaporan Daerah Rawan Begal<br>
                <span style="color:#93c5fd;">Berbasis Web Interaktif</span>
            </h1>

            <p class="text-center text-lg md:text-xl mb-10 max-w-3xl mx-auto font-light leading-relaxed" style="color:#dbeafe;text-shadow:0 1px 8px rgba(0,0,0,0.3);">
                Platform intelijen spasial untuk meningkatkan kewaspadaan masyarakat. Kami memetakan jalur-jalur rawan tindak kriminalitas menggunakan data geografis interaktif (WebGIS) guna mendukung mobilitas dan perjalanan yang lebih aman di berbagai wilayah.
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row justify-center items-center gap-4 mb-14">
                <a href="/peta" class="w-full sm:w-auto bg-white text-blue-700 hover:bg-blue-50 font-bold py-3.5 px-8 rounded-full shadow-2xl transition transform hover:-translate-y-1 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    Jelajahi Peta Wilayah
                </a>
                
                <a href="{{ route('lapor.create') }}" class="w-full sm:w-auto bg-cyan-500 hover:bg-cyan-400 text-white font-bold py-3.5 px-8 rounded-full shadow-lg transition transform hover:-translate-y-1 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Lapor Rawan
                </a>

                <a href="#fitur" class="w-full sm:w-auto font-semibold py-3.5 px-8 rounded-full transition flex items-center justify-center gap-2" style="border:1px solid rgba(255,255,255,0.4);background:rgba(255,255,255,0.1);color:#ffffff;">
                    Pelajari Lebih Lanjut
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </a>
            </div>

            <!-- Stats Row - Clickable ke /peta -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-3xl mx-auto mb-14">
                <a href="/peta" class="stat-card text-center p-5 block" style="text-decoration:none;">
                    <div class="text-3xl font-extrabold mb-1" style="color:#ffffff;">{{ $stats['total'] ?? 0 }}</div>
                    <div class="text-sm font-medium" style="color:#bfdbfe;">Total Jalur Terpetakan</div>
                    <div class="text-xs mt-2 font-semibold" style="color:#93c5fd;">Lihat Peta →</div>
                </a>
                <a href="/peta" class="stat-card text-center p-5 block" style="text-decoration:none;">
                    <div class="text-3xl font-extrabold mb-1" style="color:#ef4444;">{{ $stats['tinggi'] ?? 0 }}</div>
                    <div class="text-sm font-medium" style="color:#bfdbfe;">Jalur Rawan Tinggi</div>
                    <div class="text-xs mt-2 font-semibold" style="color:#93c5fd;">Lihat Peta →</div>
                </a>
                <a href="/peta" class="stat-card text-center p-5 block" style="text-decoration:none;">
                    <div class="text-3xl font-extrabold mb-1" style="color:#ffffff;">WGS 84</div>
                    <div class="text-sm font-medium" style="color:#bfdbfe;">Standar Koordinat Global</div>
                    <div class="text-xs mt-2 font-semibold" style="color:#93c5fd;">Lihat Peta →</div>
                </a>
            </div>

        </div><!-- end max-w-7xl -->

        <!-- Wave -->
        <div class="wave-divider mt-6">
            <svg viewBox="0 0 1440 80" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z" fill="#f0f4ff"/>
            </svg>
        </div>
    </section>

    <!-- ====== TICKER ====== -->
    <div class="bg-blue-600 py-3 overflow-hidden">
        <div class="ticker-wrap">
            <div class="ticker-inner text-white text-sm font-semibold opacity-90">
                <span>📍 Data Jalur Rawan Diperbarui Secara Berkala</span>
                <span>🔴 Waspada Zona Tinggi</span>
                <span>🗺️ Berbasis Teknologi WebGIS &amp; Leaflet.js</span>
                <span>📡 Koordinat WGS 84</span>
                <span>🛡️ Tingkatkan Keamanan Perjalanan Anda</span>
                <span>📍 Data Jalur Rawan Diperbarui Secara Berkala</span>
                <span>🔴 Waspada Zona Tinggi</span>
                <span>🗺️ Berbasis Teknologi WebGIS &amp; Leaflet.js</span>
                <span>📡 Koordinat WGS 84</span>
                <span>🛡️ Tingkatkan Keamanan Perjalanan Anda</span>
            </div>
        </div>
    </div>

    <!-- ====== FEATURES ====== -->
    <section id="fitur" class="py-24 bg-[#f0f4ff]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 reveal">
                <span class="inline-block text-blue-600 font-semibold text-sm tracking-widest uppercase mb-3">Kemampuan Sistem</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">Mengapa Menggunakan <span class="text-blue-600">GeoSafe?</span></h2>
                <p class="text-gray-500 max-w-xl mx-auto">Dirancang untuk membantu masyarakat memahami pola kerawanan secara visual, cepat, dan akurat.</p>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-cyan-400 mx-auto mt-6 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="feature-card p-8 reveal reveal-delay-1">
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center mb-6 shadow-inner">
                        <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Pemetaan Berbasis Garis (Polyline)</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Berbeda dengan pemetaan titik biasa, sistem ini mampu menggambar rute atau garis jalan secara spesifik, memberikan gambaran nyata seberapa panjang zona rawan tersebut.</p>
                    <div class="mt-6 flex items-center gap-2 text-blue-600 text-sm font-semibold">
                        <span>Selengkapnya</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card p-8 reveal reveal-delay-2">
                    <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center mb-6 shadow-inner">
                        <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Klasifikasi Zona Warna</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Jalur dipetakan dengan indikator warna berdasarkan tingkat kerawanan (Tinggi, Sedang, Rendah) untuk memudahkan pengguna mengidentifikasi bahaya secara visual dan instan.</p>
                    <div class="mt-6 flex gap-2">
                        <span class="badge-high text-xs px-2.5 py-1 rounded-full font-semibold">Tinggi</span>
                        <span class="badge-med text-xs px-2.5 py-1 rounded-full font-semibold">Sedang</span>
                        <span class="badge-low text-xs px-2.5 py-1 rounded-full font-semibold">Rendah</span>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card p-8 reveal reveal-delay-3">
                    <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center mb-6 shadow-inner">
                        <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Tindakan Preventif</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Membantu masyarakat luas dan pengguna jalan dalam merencanakan rute perjalanan yang lebih aman dan terhindar dari risiko kriminalitas di jalanan.</p>
                    <div class="mt-6 flex items-center gap-2 text-green-600 text-sm font-semibold">
                        <span>Selengkapnya</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>
            </div>

            <!-- Extra features row -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-8">
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition reveal reveal-delay-1">
                    <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <h4 class="font-bold text-gray-900 mb-1">Akses Mobile</h4>
                    <p class="text-gray-500 text-sm">Responsif di semua ukuran layar perangkat mobile maupun desktop.</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition reveal reveal-delay-2">
                    <div class="w-10 h-10 bg-cyan-50 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <h4 class="font-bold text-gray-900 mb-1">Pencarian Lokasi</h4>
                    <p class="text-gray-500 text-sm">Cari dan temukan detail jalur rawan di area yang Anda inginkan dengan mudah.</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition reveal reveal-delay-3">
                    <div class="w-10 h-10 bg-yellow-50 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
                    </div>
                    <h4 class="font-bold text-gray-900 mb-1">Filter Rawan</h4>
                    <p class="text-gray-500 text-sm">Saring tampilan peta berdasarkan kategori tingkat kerawanan sesuai kebutuhan.</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition reveal reveal-delay-4">
                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h4 class="font-bold text-gray-900 mb-1">Info Detail Jalur</h4>
                    <p class="text-gray-500 text-sm">Klik jalur di peta untuk melihat informasi lengkap mengenai lokasi dan riwayat kejadian.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ====== HOW IT WORKS ====== -->
    <section id="cara-kerja" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 reveal">
                <span class="inline-block text-blue-600 font-semibold text-sm tracking-widest uppercase mb-3">Cara Kerja</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">Mudah &amp; Cepat Digunakan</h2>
                <p class="text-gray-500 max-w-xl mx-auto">Hanya dalam beberapa langkah, Anda dapat memperoleh informasi jalur rawan di sekitar Anda.</p>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-cyan-400 mx-auto mt-6 rounded-full"></div>
            </div>

            <div class="relative">
                <div class="hidden md:block absolute top-16 left-1/2 -translate-x-1/2 w-3/4 h-0.5 bg-gradient-to-r from-blue-100 via-blue-400 to-blue-100 z-0"></div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative z-10">
                    <!-- Step 1 -->
                    <div class="text-center reveal reveal-delay-1">
                        <div class="w-14 h-14 rounded-full bg-blue-600 text-white flex items-center justify-center mx-auto mb-4 text-xl font-bold shadow-lg shadow-blue-200">1</div>
                        <div class="bg-blue-50 rounded-2xl p-5 border border-blue-100">
                            <div class="w-10 h-10 mx-auto mb-3">
                                <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="20" cy="20" r="20" fill="#dbeafe"/>
                                    <path d="M12 20h16M20 12l8 8-8 8" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-gray-900 mb-2">Buka GeoSafe</h4>
                            <p class="text-gray-500 text-sm">Akses platform melalui browser apa pun, tanpa perlu instalasi tambahan.</p>
                        </div>
                    </div>
                    <!-- Step 2 -->
                    <div class="text-center reveal reveal-delay-2">
                        <div class="w-14 h-14 rounded-full bg-blue-600 text-white flex items-center justify-center mx-auto mb-4 text-xl font-bold shadow-lg shadow-blue-200">2</div>
                        <div class="bg-blue-50 rounded-2xl p-5 border border-blue-100">
                            <div class="w-10 h-10 mx-auto mb-3">
                                <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="20" cy="20" r="20" fill="#dbeafe"/>
                                    <circle cx="20" cy="18" r="5" stroke="#2563eb" stroke-width="2"/>
                                    <path d="M20 23v6" stroke="#2563eb" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-gray-900 mb-2">Pilih Wilayah</h4>
                            <p class="text-gray-500 text-sm">Gunakan pencarian atau geser peta ke area yang ingin Anda periksa kerawanannya.</p>
                        </div>
                    </div>
                    <!-- Step 3 -->
                    <div class="text-center reveal reveal-delay-3">
                        <div class="w-14 h-14 rounded-full bg-blue-600 text-white flex items-center justify-center mx-auto mb-4 text-xl font-bold shadow-lg shadow-blue-200">3</div>
                        <div class="bg-blue-50 rounded-2xl p-5 border border-blue-100">
                            <div class="w-10 h-10 mx-auto mb-3">
                                <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="20" cy="20" r="20" fill="#dbeafe"/>
                                    <path d="M12 26l4-4 4 4 8-8" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-gray-900 mb-2">Identifikasi Jalur</h4>
                            <p class="text-gray-500 text-sm">Amati jalur berwarna pada peta dan klik untuk melihat detail tingkat kerawanan.</p>
                        </div>
                    </div>
                    <!-- Step 4 -->
                    <div class="text-center reveal reveal-delay-4">
                        <div class="w-14 h-14 rounded-full bg-blue-600 text-white flex items-center justify-center mx-auto mb-4 text-xl font-bold shadow-lg shadow-blue-200">4</div>
                        <div class="bg-blue-50 rounded-2xl p-5 border border-blue-100">
                            <div class="w-10 h-10 mx-auto mb-3">
                                <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="20" cy="20" r="20" fill="#dbeafe"/>
                                    <path d="M14 20l4 4 8-8" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-gray-900 mb-2">Rencanakan Rute Aman</h4>
                            <p class="text-gray-500 text-sm">Gunakan informasi tersebut untuk memilih jalur alternatif yang lebih aman saat berkendara.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ====== RISK LEVEL INFO ====== -->
    <section class="py-20 bg-[#f0f4ff]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="reveal">
                    <span class="inline-block text-blue-600 font-semibold text-sm tracking-widest uppercase mb-3">Sistem Klasifikasi</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-5">Indikator Warna<br>Tingkat Kerawanan</h2>
                    <p class="text-gray-500 leading-relaxed mb-8">Setiap rute dan jalan dipetakan berdasarkan analisis data kejadian dan evaluasi lapangan menggunakan sistem indikator warna yang mudah dipahami oleh semua kalangan masyarakat.</p>
                    <div class="space-y-4">
                        <div class="flex gap-4 items-start p-5 bg-red-50 rounded-2xl border border-red-100">
                            <div class="w-12 h-12 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
                                <div class="w-4 h-4 rounded-full bg-red-500"></div>
                            </div>
                            <div>
                                <h4 class="font-bold text-red-700 mb-1">Rawan Tinggi 🔴</h4>
                                <p class="text-red-600/80 text-sm">Jalur dengan frekuensi kejadian kriminal tertinggi. Sangat disarankan untuk menghindari rute ini, terutama pada malam hari atau saat sepi.</p>
                            </div>
                        </div>
                        <div class="flex gap-4 items-start p-5 bg-orange-50 rounded-2xl border border-orange-100">
                            <div class="w-12 h-12 rounded-xl bg-orange-100 flex items-center justify-center flex-shrink-0">
                                <div class="w-4 h-4 rounded-full bg-orange-500"></div>
                            </div>
                            <div>
                                <h4 class="font-bold text-orange-700 mb-1">Rawan Sedang 🟠</h4>
                                <p class="text-orange-600/80 text-sm">Jalur dengan beberapa laporan kejadian. Tetap waspada dan hindari bepergian sendirian di area ini.</p>
                            </div>
                        </div>
                        <div class="flex gap-4 items-start p-5 bg-green-50 rounded-2xl border border-green-100">
                            <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center flex-shrink-0">
                                <div class="w-4 h-4 rounded-full bg-green-500"></div>
                            </div>
                            <div>
                                <h4 class="font-bold text-green-700 mb-1">Rawan Rendah 🟢</h4>
                                <p class="text-green-600/80 text-sm">Jalur yang relatif aman berdasarkan data tersedia. Meski demikian, tetap jaga kewaspadaan di mana pun Anda berada.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tech Stack -->
                <div class="reveal reveal-delay-2">
                    <div class="bg-white rounded-3xl border border-gray-100 p-8 shadow-sm">
                        <h3 class="font-bold text-gray-900 text-xl mb-6">Teknologi yang Digunakan</h3>
                        <div class="space-y-4">
                            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center font-bold text-green-700 text-sm">🍃</div>
                                <div>
                                    <div class="font-semibold text-gray-900 text-sm">Leaflet.js</div>
                                    <div class="text-gray-500 text-xs">Library pemetaan interaktif open-source terdepan</div>
                                </div>
                                <div class="ml-auto text-xs text-green-600 font-semibold bg-green-50 px-2 py-1 rounded-full">Core</div>
                            </div>
                            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center font-bold text-red-700 text-sm">🌐</div>
                                <div>
                                    <div class="font-semibold text-gray-900 text-sm">WGS 84</div>
                                    <div class="text-gray-500 text-xs">Standar sistem koordinat geografis global (GPS)</div>
                                </div>
                                <div class="ml-auto text-xs text-blue-600 font-semibold bg-blue-50 px-2 py-1 rounded-full">Standar</div>
                            </div>
                            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center font-bold text-orange-700 text-sm">⚙️</div>
                                <div>
                                    <div class="font-semibold text-gray-900 text-sm">Laravel Framework</div>
                                    <div class="text-gray-500 text-xs">Backend &amp; manajemen data berbasis PHP modern</div>
                                </div>
                                <div class="ml-auto text-xs text-orange-600 font-semibold bg-orange-50 px-2 py-1 rounded-full">Backend</div>
                            </div>
                            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center font-bold text-blue-700 text-sm">🗂️</div>
                                <div>
                                    <div class="font-semibold text-gray-900 text-sm">GeoJSON / Polyline</div>
                                    <div class="text-gray-500 text-xs">Format data spasial untuk representasi garis rawan</div>
                                </div>
                                <div class="ml-auto text-xs text-purple-600 font-semibold bg-purple-50 px-2 py-1 rounded-full">Format</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ====== FAQ ====== -->
    <section class="py-20 bg-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14 reveal">
                <span class="inline-block text-blue-600 font-semibold text-sm tracking-widest uppercase mb-3">FAQ</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">Pertanyaan yang Sering Diajukan</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-cyan-400 mx-auto mt-2 rounded-full"></div>
            </div>
            <div class="space-y-3 reveal">
                <div class="faq-item border border-gray-100 rounded-2xl overflow-hidden">
                    <details class="group">
                        <summary class="flex items-center justify-between p-6 font-semibold text-gray-900 hover:bg-gray-50 transition">
                            <span>Apa itu GeoSafe dan untuk siapa platform ini?</span>
                            <span class="faq-icon w-7 h-7 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0 text-xl font-bold">+</span>
                        </summary>
                        <div class="px-6 pb-6 text-gray-500 text-sm leading-relaxed">
                            GeoSafe adalah platform WebGIS berbasis web yang memetakan jalur-jalur rawan tindak kriminal (khususnya begal). Platform ini ditujukan untuk masyarakat umum, pengguna jalan, dan pihak berwenang yang ingin memahami pola kerawanan suatu wilayah secara visual.
                        </div>
                    </details>
                </div>
                <div class="faq-item border border-gray-100 rounded-2xl overflow-hidden">
                    <details class="group">
                        <summary class="flex items-center justify-between p-6 font-semibold text-gray-900 hover:bg-gray-50 transition">
                            <span>Apakah data pada peta selalu diperbarui?</span>
                            <span class="faq-icon w-7 h-7 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0 text-xl font-bold">+</span>
                        </summary>
                        <div class="px-6 pb-6 text-gray-500 text-sm leading-relaxed">
                            Data diperbarui secara berkala oleh administrator sistem berdasarkan laporan dan evaluasi lapangan terbaru. Setiap jalur memiliki informasi tentang kapan terakhir kali data diperbarui.
                        </div>
                    </details>
                </div>
                <div class="faq-item border border-gray-100 rounded-2xl overflow-hidden">
                    <details class="group">
                        <summary class="flex items-center justify-between p-6 font-semibold text-gray-900 hover:bg-gray-50 transition">
                            <span>Apakah GeoSafe gratis digunakan?</span>
                            <span class="faq-icon w-7 h-7 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0 text-xl font-bold">+</span>
                        </summary>
                        <div class="px-6 pb-6 text-gray-500 text-sm leading-relaxed">
                            Ya! GeoSafe sepenuhnya gratis untuk diakses oleh masyarakat umum. Tidak diperlukan akun atau login untuk melihat peta interaktif.
                        </div>
                    </details>
                </div>
                <div class="faq-item border border-gray-100 rounded-2xl overflow-hidden">
                    <details class="group">
                        <summary class="flex items-center justify-between p-6 font-semibold text-gray-900 hover:bg-gray-50 transition">
                            <span>Bagaimana cara melaporkan jalur rawan baru?</span>
                            <span class="faq-icon w-7 h-7 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0 text-xl font-bold">+</span>
                        </summary>
                        <div class="px-6 pb-6 text-gray-500 text-sm leading-relaxed">
                            Pelaporan dan penambahan data jalur rawan dilakukan oleh administrator yang terverifikasi. Jika Anda memiliki informasi terkait jalur rawan baru, silakan hubungi pengelola sistem melalui kontak yang tersedia.
                        </div>
                    </details>
                </div>
            </div>
        </div>
    </section>

    <!-- ====== CTA ====== -->
   <section class="cta-bg py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <div class="reveal">
            <span class="inline-flex items-center gap-2 py-1.5 px-4 rounded-full border border-blue-400/40 bg-white/10 text-blue-200 text-sm font-semibold mb-6">
                <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                Mulai Sekarang — Gratis
            </span>
            <h2 class="text-3xl sm:text-5xl font-bold text-white mb-5">Perjalanan Lebih Aman<br>Dimulai dari Sini</h2>
            <p class="text-blue-100/80 text-lg mb-10 max-w-2xl mx-auto">Akses peta interaktif kami dan rencanakan rute Anda dengan data kerawanan yang akurat. Tidak perlu akun — langsung gunakan.</p>
            
            <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                <a href="/peta" class="w-full sm:w-auto bg-white text-blue-700 hover:bg-blue-50 font-bold py-4 px-10 rounded-full shadow-2xl transition transform hover:-translate-y-1 text-lg text-center">
                    🗺️  Buka Peta Interaktif
                </a>

                <a href="{{ route('lapor.create') }}" class="w-full sm:w-auto bg-cyan-500 hover:bg-cyan-400 text-white font-bold py-4 px-10 rounded-full shadow-2xl transition transform hover:-translate-y-1 text-lg text-center">
                    ✍️  Lapor Jalur Rawan
                </a>

                <a href="#fitur" class="w-full sm:w-auto border-2 border-white/40 text-white hover:bg-white/10 font-semibold py-4 px-10 rounded-full transition text-lg text-center">
                    Lihat Fitur Lainnya
                </a>
            </div>
        </div>
    </div>
</section>

    <!-- ====== FOOTER ====== -->
    <footer class="bg-gray-950 text-gray-400 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-10">
                <div>
                    <div class="flex items-center gap-2 text-white mb-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-600 to-cyan-500 flex items-center justify-center">
                            <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        </div>
                        <span class="font-bold text-lg">Geo<span class="text-blue-400">Safe</span></span>
                    </div>
                    <p class="text-sm text-gray-500 leading-relaxed">Sistem Informasi Geografis Berbasis Web untuk keamanan dan kewaspadaan masyarakat pengguna jalan.</p>
                </div>
                <div>
                    <h5 class="font-semibold text-white mb-4 text-sm tracking-wide">Navigasi</h5>
                    <ul class="space-y-2">
                        <li><a href="#beranda" class="text-sm text-gray-500 hover:text-blue-400 transition">Beranda</a></li>
                        <li><a href="#fitur" class="text-sm text-gray-500 hover:text-blue-400 transition">Fitur</a></li>
                        <li><a href="#cara-kerja" class="text-sm text-gray-500 hover:text-blue-400 transition">Cara Kerja</a></li>
                        <li><a href="/peta" class="text-sm text-gray-500 hover:text-blue-400 transition">Peta Interaktif</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-semibold text-white mb-4 text-sm tracking-wide">Pengembang</h5>
                    <p class="text-sm text-blue-400 font-semibold mb-1">Muhammad Rafif Alfathan</p>
                    <p class="text-sm text-gray-500">Teknologi Rekayasa Perangkat Lunak</p>
                    <p class="text-sm text-gray-500">Politeknik Negeri Medan (Polmed)</p>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-gray-600 gap-3">
                <p>&copy; {{ date('Y') }} GeoSafe. Hak Cipta Dilindungi.</p>
                <p class="text-gray-700">Dibangun dengan ❤️ untuk keselamatan masyarakat</p>
            </div>
        </div>
    </footer>

    <script>
        // Scroll reveal
        const reveals = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.12 });
        reveals.forEach(el => observer.observe(el));

        // FAQ accordion one-at-a-time
        document.querySelectorAll('.faq-item details').forEach(detail => {
            detail.addEventListener('toggle', () => {
                if (detail.open) {
                    document.querySelectorAll('.faq-item details').forEach(d => {
                        if (d !== detail) d.removeAttribute('open');
                    });
                }
            });
        });
    </script>
</body>
</html>