<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hotel Gran Mahakam &bull; Entertainment Request System</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>
</head>
<body class="h-full font-sans antialiased text-slate-100 bg-slate-950 flex flex-col justify-between selection:bg-amber-500 selection:text-black">
    {{-- Ambient Luxury Lighting --}}
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 -right-32 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-32 left-1/3 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl"></div>
    </div>

    {{-- Top Navbar --}}
    <header class="relative z-10 w-full max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 via-amber-500 to-amber-600 flex items-center justify-center text-slate-950 font-extrabold text-sm shadow-lg shadow-amber-500/20">
                GM
            </div>
            <div>
                <p class="text-sm font-extrabold tracking-wider text-white uppercase">Hotel Gran Mahakam</p>
                <p class="text-[10px] uppercase tracking-widest text-amber-400/90 font-mono">Hospitality &bull; Jakarta</p>
            </div>
        </div>

        <div>
            @auth
                <a href="{{ auth()->user()->role === 'Admin' ? route('admin.dashboard') : route('entertainment.index') }}" 
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-xs font-semibold text-white tracking-wide transition active:scale-95">
                    Dashboard &rarr;
                </a>
            @else
                <a href="{{ route('login') }}" 
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold tracking-wide transition active:scale-95 shadow-lg shadow-amber-500/20">
                    Sign In
                </a>
            @endauth
        </div>
    </header>

    {{-- Main Hero --}}
    <main class="relative z-10 flex-1 flex items-center justify-center px-6 py-12">
        <div class="max-w-3xl text-center space-y-8">
            <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-slate-900/90 border border-slate-800 text-xs font-medium text-slate-300 shadow-inner">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="font-mono text-slate-300">Enterprise v2.0 &bull; Multi-tier Approval</span>
            </div>

            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-tight text-white leading-[1.1]">
                Entertainment Request <br>
                <span class="bg-gradient-to-r from-amber-300 via-amber-400 to-amber-200 bg-clip-text text-transparent">Management System</span>
            </h1>

            <p class="text-sm sm:text-base text-slate-400 max-w-xl mx-auto leading-relaxed">
                Platform resmi otorisasi, peninjauan kepatuhan budget, dan alur persetujuan jamuan tamu VIP Hotel Gran Mahakam secara terintegrasi, transparan, dan real-time.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-2">
                @auth
                    <a href="{{ auth()->user()->role === 'Admin' ? route('admin.dashboard') : route('entertainment.index') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-gradient-to-r from-amber-500 to-amber-400 hover:from-amber-400 hover:to-amber-300 text-slate-950 font-bold text-xs uppercase tracking-wider shadow-xl shadow-amber-500/25 transition hover:-translate-y-0.5 active:scale-95">
                        Buka Dashboard
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-gradient-to-r from-amber-500 to-amber-400 hover:from-amber-400 hover:to-amber-300 text-slate-950 font-bold text-xs uppercase tracking-wider shadow-xl shadow-amber-500/25 transition hover:-translate-y-0.5 active:scale-95">
                        Masuk ke Sistem
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                    </a>
                @endauth
            </div>

            {{-- Feature Micro-cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-8 text-left">
                <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800/80 backdrop-blur-sm">
                    <p class="text-[11px] font-mono text-amber-400/90 uppercase tracking-wider">Tiered Workflow</p>
                    <p class="text-xs font-semibold text-white mt-1">Multi-Level Governance</p>
                    <p class="text-[11px] text-slate-400 mt-1 leading-normal">Otorisasi HOD, Financial Controller, & General Manager.</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800/80 backdrop-blur-sm">
                    <p class="text-[11px] font-mono text-blue-400 uppercase tracking-wider">Full Traceability</p>
                    <p class="text-xs font-semibold text-white mt-1">Audit Trail & Reports</p>
                    <p class="text-[11px] text-slate-400 mt-1 leading-normal">Pencatatan riwayat persetujuan, cetak formal PDF & export XLSX.</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800/80 backdrop-blur-sm">
                    <p class="text-[11px] font-mono text-emerald-400 uppercase tracking-wider">Enterprise Security</p>
                    <p class="text-xs font-semibold text-white mt-1">Zero-Trust Directory</p>
                    <p class="text-[11px] text-slate-400 mt-1 leading-normal">RBAC terisolasi per departemen dan proteksi kredensial terenkripsi.</p>
                </div>
            </div>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="relative z-10 w-full max-w-7xl mx-auto px-6 py-6 text-center text-xs text-slate-500 font-mono">
        &copy; {{ date('Y') }} Hotel Gran Mahakam &bull; All Rights Reserved.
    </footer>
</body>
</html>
