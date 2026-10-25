{{-- FOOTER (Executive luxury boutique hotel style) --}}
<footer class="relative z-10 bg-white/90 backdrop-blur-md border-t border-slate-200/80 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-9">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            {{-- Brand & Hotel Property Info --}}
            <div class="flex flex-col sm:flex-row items-center gap-4 text-center sm:text-left">
                <div class="w-11 h-11 rounded-2xl bg-slate-950 p-2 flex items-center justify-center shrink-0 shadow-sm border border-slate-800">
                    <img src="{{ asset('img/Logo Hotel Gran Mahakam.png') }}" alt="Hotel Gran Mahakam" class="max-h-full max-w-full object-contain brightness-0 invert">
                </div>
                <div>
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                        <span class="font-serif font-bold text-slate-900 text-sm tracking-wide">Hotel Gran Mahakam</span>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-[10px] font-semibold text-emerald-700 border border-emerald-200/60 shadow-2xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            System Operational
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Entertainment Request & Fiscal Authorization System • Jl. Mahakam I No.6, Kebayoran Baru, Jakarta
                    </p>
                </div>
            </div>

            {{-- Creator & Copyright Details --}}
            <div class="flex flex-col items-center md:items-end text-center md:text-right gap-1.5 text-xs text-slate-500">
                <p class="font-medium text-slate-700">
                    &copy; {{ date('Y') }} Hotel Gran Mahakam Jakarta. All rights reserved.
                </p>
                <div class="inline-flex items-center gap-1.5 text-[11px] text-slate-500 bg-slate-100/80 px-2.5 py-1 rounded-lg border border-slate-200/60">
                    <span class="text-slate-400">Crafted by</span>
                    <span class="font-semibold text-slate-900">Murpyyandi Muslih</span>
                </div>
            </div>
        </div>

        {{-- Bottom Security & Compliance Strip --}}
        <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-2.5 text-[11px] text-slate-400">
            <p>Confidential & Proprietary • Strictly for authorized Hotel Gran Mahakam management and personnel.</p>
            <div class="flex items-center gap-3 text-slate-400 font-mono text-[10px]">
                <span>256-BIT ENCRYPTION</span>
                <span>•</span>
                <span>AUDIT TRAIL LOGGED</span>
            </div>
        </div>
    </div>
</footer>