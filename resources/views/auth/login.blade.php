<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — GeoSafe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* ── Animated map grid background ── */
        .bg-grid {
            background-color: #0f172a;
            background-image:
                linear-gradient(rgba(96,165,250,0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(96,165,250,0.07) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* ── Floating orbs ── */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            animation: drift 12s ease-in-out infinite alternate;
        }
        .orb-1 { width: 480px; height: 480px; background: radial-gradient(circle, rgba(37,99,235,0.35), transparent 70%); top: -120px; left: -120px; animation-delay: 0s; }
        .orb-2 { width: 360px; height: 360px; background: radial-gradient(circle, rgba(96,165,250,0.25), transparent 70%); bottom: -80px; right: -80px; animation-delay: -4s; }
        .orb-3 { width: 260px; height: 260px; background: radial-gradient(circle, rgba(147,197,253,0.15), transparent 70%); top: 40%; left: 60%; animation-delay: -8s; }

        @keyframes drift {
            0%   { transform: translate(0, 0) scale(1); }
            100% { transform: translate(30px, 20px) scale(1.08); }
        }

        /* ── Animated world-map SVG lines (decorative) ── */
        .map-lines { stroke-dasharray: 600; stroke-dashoffset: 600; animation: draw 3s ease forwards; }
        @keyframes draw { to { stroke-dashoffset: 0; } }

        /* ── Card entrance ── */
        .card-enter { animation: cardIn 0.7s cubic-bezier(0.16,1,0.3,1) both; }
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(28px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0)   scale(1); }
        }

        /* ── Input focus glow ── */
        .input-field {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(148,163,184,0.2);
            color: #f1f5f9;
            transition: all 0.2s ease;
        }
        .input-field::placeholder { color: #475569; }
        .input-field:focus {
            outline: none;
            background: rgba(255,255,255,0.10);
            border-color: #60a5fa;
            box-shadow: 0 0 0 4px rgba(96,165,250,0.15);
        }

        /* ── Shimmer button ── */
        .btn-login {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 50%, #3b82f6 100%);
            box-shadow: 0 8px 32px -4px rgba(37,99,235,0.5), inset 0 1px 0 rgba(255,255,255,0.15);
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-login::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.12), transparent);
            transition: left 0.5s ease;
        }
        .btn-login:hover::before { left: 100%; }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 40px -6px rgba(37,99,235,0.6), inset 0 1px 0 rgba(255,255,255,0.2);
        }
        .btn-login:active { transform: translateY(0); }

        /* ── Pulse dot ── */
        @keyframes pulse-ring {
            0%   { transform: scale(1);   opacity: 1; }
            100% { transform: scale(1.8); opacity: 0; }
        }
        .pulse-ring::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: #3b82f6;
            animation: pulse-ring 2s ease-out infinite;
        }

        /* ── Stagger label entrance ── */
        .stagger-1 { animation: fadeUp 0.5s 0.25s both; }
        .stagger-2 { animation: fadeUp 0.5s 0.38s both; }
        .stagger-3 { animation: fadeUp 0.5s 0.51s both; }
        .stagger-4 { animation: fadeUp 0.5s 0.64s both; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Left panel decorative coordinate text ── */
        .coord-text {
            font-size: 10px;
            letter-spacing: 0.1em;
            color: rgba(148,163,184,0.3);
            font-variant-numeric: tabular-nums;
        }

        /* ── Divider line ── */
        .glass-divider { border-color: rgba(148,163,184,0.12); }
    </style>
</head>

<body class="bg-grid min-h-screen flex items-center justify-center relative overflow-hidden p-4">

    {{-- Ambient orbs --}}
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    {{-- Decorative floating coordinates (top-left) --}}
    <div class="absolute top-6 left-6 hidden lg:flex flex-col gap-1 coord-text select-none">
        <span>3°35'42"N</span>
        <span>98°40'20"E</span>
        <span class="mt-2 text-blue-400/30">▸ MEDAN, ID</span>
    </div>

    {{-- Decorative SVG world map lines (top-right) --}}
    <svg class="absolute top-0 right-0 w-80 h-80 opacity-10 pointer-events-none hidden lg:block" viewBox="0 0 300 300" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path class="map-lines" d="M260 20 Q240 60 200 80 Q160 100 140 140 Q120 180 80 200 Q50 215 20 240" stroke="#93c5fd" stroke-width="1.5"/>
        <path class="map-lines" style="animation-delay:0.4s" d="M280 80 Q250 100 230 130 Q200 170 170 190 Q140 210 110 250" stroke="#60a5fa" stroke-width="1" stroke-dasharray="600" stroke-dashoffset="600"/>
        <path class="map-lines" style="animation-delay:0.8s" d="M300 140 Q270 150 250 180 Q220 220 200 280" stroke="#3b82f6" stroke-width="0.8" stroke-dasharray="600" stroke-dashoffset="600"/>
        <circle cx="140" cy="140" r="4" fill="#60a5fa" opacity="0.6"/>
        <circle cx="200" cy="80"  r="3" fill="#93c5fd" opacity="0.5"/>
        <circle cx="80"  cy="200" r="3" fill="#93c5fd" opacity="0.5"/>
    </svg>

    {{-- Main card --}}
    <div class="card-enter relative z-10 w-full max-w-md">

        {{-- Glass card --}}
        <div class="relative bg-slate-900/80 backdrop-blur-xl border border-white/10 rounded-3xl shadow-[0_32px_80px_-12px_rgba(0,0,0,0.6)] overflow-hidden">

            {{-- Top accent bar --}}
            <div class="h-1 w-full bg-gradient-to-r from-blue-700 via-blue-400 to-sky-300"></div>

            <div class="px-8 py-10">

                {{-- Brand header --}}
                <div class="text-center mb-9 stagger-1">
                    <div class="relative inline-flex items-center justify-center mb-5">
                        {{-- Outer pulse ring --}}
                        <div class="pulse-ring relative w-16 h-16 rounded-full bg-blue-600/20 border border-blue-400/30 flex items-center justify-center">
                            <div class="relative z-10 w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center shadow-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <h1 class="text-3xl font-extrabold text-white tracking-tight">GeoSafe<span class="text-blue-400"> Admin</span></h1>
                    <p class="text-slate-400 text-sm mt-2 font-medium">Sistem Pemetaan Daerah Rawan Kriminalitas</p>
                </div>

                {{-- Error alert --}}
                @if ($errors->any())
                <div class="mb-6 flex items-start gap-3 bg-red-500/10 border border-red-500/25 text-red-300 p-4 rounded-xl text-sm font-medium">
                    <svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $errors->first() }}
                </div>
                @endif

                {{-- Form --}}
                <form method="POST" action="/login" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div class="stagger-2">
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Alamat Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                </svg>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="input-field pl-11 w-full px-4 py-3.5 rounded-xl text-sm font-medium"
                                placeholder="admin@geosafe.id" required>
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="stagger-3">
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <input type="password" name="password" id="password"
                                class="input-field pl-11 pr-12 w-full px-4 py-3.5 rounded-xl text-sm font-medium"
                                placeholder="••••••••" required>
                            {{-- Toggle password --}}
                            <button type="button" onclick="togglePwd()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-500 hover:text-slate-300 transition-colors">
                                <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="stagger-4 pt-1">
                        <button type="submit" class="btn-login w-full text-white font-bold py-3.5 px-4 rounded-xl flex items-center justify-center gap-2 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            Masuk ke Sistem
                        </button>
                    </div>
                </form>

                {{-- Footer --}}
                <div class="mt-8 pt-6 border-t glass-divider text-center">
                    <a href="/" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-blue-400 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Halaman Utama
                    </a>
                </div>

            </div>

            {{-- Bottom decorative grid pattern strip --}}
            <div class="h-px bg-gradient-to-r from-transparent via-blue-500/30 to-transparent"></div>
            <div class="px-8 py-3 flex justify-between items-center">
                <span class="text-xs text-slate-700 font-medium">© 2025 GeoSafe WebGIS</span>
                <div class="flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span>
                    <span class="text-xs text-slate-600 font-medium">Server Online</span>
                </div>
            </div>
        </div>

        {{-- Glow beneath card --}}
        <div class="absolute -bottom-6 left-1/2 -translate-x-1/2 w-3/4 h-12 bg-blue-600/20 blur-2xl rounded-full pointer-events-none"></div>
    </div>

    <script>
        function togglePwd() {
            const input = document.getElementById('password');
            const icon  = document.getElementById('eye-icon');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.innerHTML = isHidden
                ? `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>`
                : `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>`;
        }
    </script>
</body>
</html>