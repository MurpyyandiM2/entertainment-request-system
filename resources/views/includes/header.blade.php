<header class="sticky top-0 z-30 bg-white/85 backdrop-blur-md border-b border-slate-200/80 transition duration-200">
    <div class="w-full px-4 sm:px-6 py-3 flex items-center justify-between">

        @auth
            {{-- MENU NAVIGASI UTAMA (KIRI) --}}
            <nav class="flex items-center space-x-1.5 sm:space-x-2 text-xs font-semibold uppercase">

                {{-- Dashboard: Untuk Admin, mengarah langsung ke Admin Dashboard; untuk staff/lainnya ke entertainment.index --}}
                @if(auth()->user()->role === 'Admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-3 py-2 rounded-xl transition duration-150 active:scale-95 {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.*') ? 'bg-white text-gray-900 shadow-sm font-bold border border-gray-200/60' : 'text-gray-600 hover:text-gray-900 hover:bg-white/60' }}">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('entertainment.index') }}"
                       class="px-3 py-2 rounded-xl transition duration-150 active:scale-95 {{ request()->routeIs('entertainment.index') ? 'bg-white text-gray-900 shadow-sm font-bold border border-gray-200/60' : 'text-gray-600 hover:text-gray-900 hover:bg-white/60' }}">
                        Dashboard
                    </a>
                @endif

                {{-- Form Request --}}
                <a href="{{ route('entertainment.create') }}"
                   class="px-3 py-2 rounded-xl transition duration-150 active:scale-95 {{ request()->routeIs('entertainment.create') ? 'bg-white text-gray-900 shadow-sm font-bold border border-gray-200/60' : 'text-gray-600 hover:text-gray-900 hover:bg-white/60' }}">
                    Form Request
                </a>

                {{-- Report --}}
                <a href="{{ route('entertainment.report') }}"
                   class="px-3 py-2 rounded-xl transition duration-150 active:scale-95 {{ request()->routeIs('entertainment.report') ? 'bg-white text-gray-900 shadow-sm font-bold border border-gray-200/60' : 'text-gray-600 hover:text-gray-900 hover:bg-white/60' }}">
                    Report
                </a>
            </nav>

            {{-- DROPDOWN MENU PROFIL & AKUN (KANAN) --}}
            <div class="relative">
                <button type="button" 
                        onclick="toggleProfileDropdown()" 
                        id="profileDropdownBtn"
                        class="flex items-center space-x-2.5 px-3 py-1.5 bg-white rounded-xl border border-gray-200/80 shadow-sm hover:bg-gray-50 transition active:scale-95 text-xs font-semibold text-gray-700 focus:outline-none">
                    <div class="w-6 h-6 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs font-bold uppercase shadow-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span>Account</span>
                    <svg id="profileChevron" class="w-3.5 h-3.5 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                {{-- MENU DROPDOWN POPUP --}}
                <div id="profileDropdownMenu" 
                     class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 py-1.5 z-50 text-xs dropdown-animate">
                    <div class="px-4 py-3 border-b border-gray-100 bg-slate-50/70 rounded-t-2xl">
                        <p class="font-bold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-gray-500 truncate mt-0.5">{{ auth()->user()->role }} &bull; {{ auth()->user()->department }}</p>
                    </div>

                    <div class="py-1">
                        <a href="{{ route('profile') }}" 
                           class="flex items-center space-x-2.5 px-4 py-2.5 text-gray-700 hover:bg-slate-50 hover:text-gray-900 font-medium transition">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>My Profile</span>
                        </a>
                    </div>

                    <div class="border-t border-gray-100 pt-1">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="w-full flex items-center space-x-2.5 px-4 py-2.5 text-rose-600 hover:bg-rose-50 font-medium transition text-left">
                                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4-4H7m6 4v1"/>
                                </svg>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endauth

    </div>
</header>

<script>
function toggleProfileDropdown() {
    const menu = document.getElementById('profileDropdownMenu');
    const chevron = document.getElementById('profileChevron');
    if (menu) {
        menu.classList.toggle('hidden');
        if (chevron) {
            chevron.classList.toggle('rotate-180');
        }
    }
}

document.addEventListener('click', function(e) {
    const btn = document.getElementById('profileDropdownBtn');
    const menu = document.getElementById('profileDropdownMenu');
    const chevron = document.getElementById('profileChevron');
    if (btn && menu && !btn.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.add('hidden');
        if (chevron) {
            chevron.classList.remove('rotate-180');
        }
    }
});
</script>