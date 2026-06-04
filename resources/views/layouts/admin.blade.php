<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — GeoSafe Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .nav-link { transition: all 0.15s ease; }
        .nav-link.active { background: rgba(255,255,255,0.1); border-left: 3px solid #60a5fa; }
        .nav-link:not(.active) { border-left: 3px solid transparent; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-100 flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="hidden md:flex flex-col w-60 min-h-screen bg-slate-900 fixed top-0 left-0 z-30">

        {{-- Brand --}}
        <div class="px-6 py-5 border-b border-slate-700/60">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                </div>
                <div>
                    <p class="text-white font-bold text-sm leading-none">GeoSafe</p>
                    <p class="text-slate-500 text-xs mt-0.5">Admin Panel</p>
                </div>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-grow px-3 py-5 space-y-1">
            <p class="text-slate-600 text-xs font-bold uppercase tracking-widest px-3 mb-3">Menu</p>

            <a href="{{ route('dashboard') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'active text-white' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

          <a href="{{ route('jalur.index') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('jalur.*') ? 'active text-white' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
    </svg>
    Kelola Jalur Rawan
</a>

<a href="{{ route('admin.persetujuan') }}" class="nav-link flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.persetujuan') ? 'active text-white' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
    <div class="flex items-center gap-3">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        Persetujuan Laporan
    </div>
    
    @php
        $pending = \App\Models\JalurRawan::where('status', 'pending')->count();
    @endphp
    @if($pending > 0)
        <span class="bg-red-500 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-full animate-pulse">{{ $pending }}</span>
    @endif
</a>
            </a>

            <div class="pt-4 mt-4 border-t border-slate-700/60">
                <a href="/" target="_blank"
                   class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-500 hover:text-slate-300 hover:bg-white/5">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    Lihat Website Utama
                </a>
            </div>
        </nav>

        {{-- User info bottom --}}
        <div class="px-4 py-4 border-t border-slate-700/60">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-blue-500/20 border border-blue-400/30 flex items-center justify-center flex-shrink-0">
                    <span class="text-blue-400 text-xs font-bold">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                </div>
                <div class="min-w-0">
                    <p class="text-white text-xs font-semibold truncate">{{ Auth::user()->name }}</p>
                    <p class="text-slate-500 text-xs">Administrator</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- Main wrapper --}}
    <div class="flex-1 flex flex-col md:ml-60">

        {{-- Topbar --}}
        <header class="sticky top-0 z-20 bg-white/80 backdrop-blur border-b border-gray-200 px-6 py-3.5 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <h2 class="text-sm font-bold text-gray-900">@yield('title', 'Dashboard')</h2>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-100 px-3.5 py-2 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Logout
                </button>
            </form>
        </header>

        {{-- Content --}}
        <main class="p-6 flex-1">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>