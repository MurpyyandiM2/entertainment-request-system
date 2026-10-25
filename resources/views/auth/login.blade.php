@extends('layouts.app')

@section('content')
<div class="min-h-[calc(100vh-16rem)] flex items-center justify-center py-8 px-4">
    <div class="w-full max-w-md">
        {{-- Card Container --}}
        <div class="bg-white rounded-3xl shadow-xl border border-slate-200/80 p-8 md:p-10 relative overflow-hidden">
            {{-- Ambient Glow --}}
            <div class="absolute -top-16 -right-16 w-48 h-48 bg-amber-500/10 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-16 -left-16 w-48 h-48 bg-blue-500/10 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10">
                {{-- Header & Crest --}}
                <div class="text-center mb-7">
                    <div class="inline-flex items-center justify-center p-3 rounded-2xl bg-slate-50 border border-slate-100 shadow-2xs mb-4">
                        <img src="{{ asset('img/Logo Hotel Gran Mahakam.png') }}" alt="Hotel Gran Mahakam" class="h-16 w-auto object-contain">
                    </div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-slate-100 text-[11px] font-semibold text-slate-700 border border-slate-200/60 mb-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>Internal Portal</span>
                    </div>
                    <h1 class="text-xl md:text-2xl font-extrabold text-slate-900 tracking-tight uppercase">
                        Entertainment System
                    </h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Hotel Gran Mahakam Jakarta — Secure Authentication
                    </p>
                </div>

                {{-- Error Alert --}}
                @if($errors->any())
                    <div class="mb-5 bg-rose-50 border border-rose-200/80 text-rose-800 px-4 py-3 rounded-xl text-xs font-medium flex items-center gap-2.5 shadow-2xs">
                        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                {{-- Sign In Form --}}
                <form action="{{ route('login') }}" method="POST" class="space-y-4">
                    @csrf
                    {{-- Username Field --}}
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            Username
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <input type="text" name="username" value="{{ old('username') }}" 
                                   class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-medium" 
                                   placeholder="Enter your system username" required autofocus>
                        </div>
                    </div>

                    {{-- Password Field with Eye Toggle --}}
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <input type="password" id="loginPassword" name="password" 
                                   class="w-full pl-10 pr-10 py-2.5 bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-medium" 
                                   placeholder="••••••••" required>
                            <button type="button" onclick="toggleLoginPassword()" 
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-700 transition"
                                    title="Toggle password visibility">
                                <svg id="loginEyeIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="pt-2">
                        <button type="submit" 
                                class="w-full py-3 bg-slate-900 hover:bg-black text-white font-semibold text-xs rounded-xl shadow-xs hover:shadow active:scale-[0.98] transition-all duration-150 flex items-center justify-center gap-2">
                            <span>Sign In to Dashboard</span>
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </form>

                {{-- Footer Info --}}
                <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                    <p class="text-[11px] text-slate-400 leading-relaxed">
                        Authorized hotel personnel only. If you encounter credential issues, please reach out to the Hotel Gran Mahakam IT Department.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleLoginPassword() {
        const input = document.getElementById('loginPassword');
        const icon = document.getElementById('loginEyeIcon');
        if (!input) return;
        if (input.type === 'password') {
            input.type = 'text';
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>';
        } else {
            input.type = 'password';
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
        }
    }
</script>
@endpush
@endsection