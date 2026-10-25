@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- ===== FLASH ALERTS ===== --}}
    @if(session('success'))
        <div class="bg-emerald-50/90 border border-emerald-200 text-emerald-900 px-5 py-4 rounded-2xl flex items-center justify-between shadow-sm backdrop-blur-sm animate-in fade-in duration-200">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <span class="text-xs md:text-sm font-semibold">{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.closest('.bg-emerald-50\\/90').remove()" class="text-emerald-700 hover:text-emerald-900 p-1 rounded-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-rose-50/90 border border-rose-200 text-rose-900 px-5 py-4 rounded-2xl shadow-sm backdrop-blur-sm">
            <div class="flex items-center space-x-2 font-bold text-xs md:text-sm mb-2 text-rose-950">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span>Please fix the following validation errors:</span>
            </div>
            <ul class="list-disc pl-7 text-xs space-y-1 text-rose-800">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ===== PROFILE HERO HEADER ===== --}}
    @php
        $user = auth()->user();
        
        // Initials
        $words = explode(' ', trim($user->name));
        $initials = '';
        foreach (array_slice($words, 0, 2) as $w) {
            $initials .= strtoupper(substr($w, 0, 1));
        }
        if (empty($initials)) $initials = 'U';

        // Role Styling
        $roleStyles = [
            'Admin' => [
                'badge' => 'bg-amber-400/20 text-amber-300 border-amber-400/30',
                'avatar' => 'from-slate-800 to-black ring-amber-400/40 text-amber-300',
            ],
            'General Manager' => [
                'badge' => 'bg-purple-500/20 text-purple-300 border-purple-400/30',
                'avatar' => 'from-purple-700 to-indigo-900 ring-purple-400/30 text-purple-200',
            ],
            'Financial Controller' => [
                'badge' => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/30',
                'avatar' => 'from-emerald-700 to-teal-900 ring-emerald-400/30 text-emerald-200',
            ],
            'Head of Department' => [
                'badge' => 'bg-sky-500/20 text-sky-300 border-sky-400/30',
                'avatar' => 'from-sky-700 to-cyan-900 ring-sky-400/30 text-sky-200',
            ],
            'Cost Control' => [
                'badge' => 'bg-indigo-500/20 text-indigo-300 border-indigo-400/30',
                'avatar' => 'from-indigo-700 to-purple-900 ring-indigo-400/30 text-indigo-200',
            ],
            'staff' => [
                'badge' => 'bg-slate-500/20 text-slate-300 border-slate-400/30',
                'avatar' => 'from-slate-700 to-slate-900 ring-slate-400/30 text-slate-200',
            ],
        ];

        $style = $roleStyles[$user->role] ?? $roleStyles['staff'];
    @endphp

    <div class="bg-gradient-to-r from-gray-900 via-slate-900 to-black rounded-3xl p-6 md:p-8 text-white shadow-xl relative overflow-hidden border border-slate-800/80">
        {{-- Ambient background glows --}}
        <div class="absolute -right-12 -bottom-12 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-12 -top-12 w-64 h-64 bg-purple-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row items-center md:items-start justify-between gap-6">
            <div class="flex flex-col md:flex-row items-center md:items-start space-y-4 md:space-y-0 md:space-x-6 text-center md:text-left">
                {{-- Large Avatar --}}
                <div class="w-20 h-20 md:w-24 md:h-24 rounded-2xl bg-gradient-to-br {{ $style['avatar'] }} ring-4 ring-offset-4 ring-offset-slate-900 flex items-center justify-center font-extrabold text-2xl md:text-3xl shadow-2xl shrink-0 tracking-wider">
                    {{ $initials }}
                </div>

                {{-- User Info Details --}}
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-2">
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider border {{ $style['badge'] }}">
                            {{ $user->role }}
                        </span>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/10 text-slate-300 border border-white/10 flex items-center">
                            <svg class="w-3 h-3 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            {{ $user->department ?: 'General Administration' }}
                        </span>
                    </div>

                    <h1 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight">{{ $user->name }}</h1>
                    
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-3 text-xs text-slate-400 font-mono">
                        <div class="flex items-center space-x-1">
                            <span class="text-slate-500">Username:</span>
                            <span class="text-slate-200 font-semibold font-mono">@<span>{{ $user->username }}</span></span>
                        </div>
                        @if($user->email)
                            <div class="flex items-center space-x-1">
                                <span class="text-slate-600">&bull;</span>
                                <span class="text-slate-300">{{ $user->email }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Status Beacon --}}
            <div class="shrink-0 flex md:flex-col items-center md:items-end justify-between gap-2.5">
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 mr-2 animate-pulse"></span>
                    Active Account
                </span>
                <span class="text-[11px] text-slate-400 tracking-wide font-medium">Hotel Gran Mahakam</span>
            </div>
        </div>
    </div>

    {{-- ===== MAIN 2-COLUMN CONTENT ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ===== LEFT COLUMN: ACCOUNT INFORMATION ===== --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-6 hover:shadow-md transition duration-200">
                <div class="flex items-center space-x-3 border-b border-gray-100 pb-4 mb-5">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xs font-bold text-gray-900 uppercase tracking-wider">Account Details</h2>
                        <p class="text-[11px] text-gray-400">Profile identity and permissions</p>
                    </div>
                </div>

                <div class="space-y-4 text-xs md:text-sm">
                    {{-- Full Name --}}
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider block mb-1">Full Name</span>
                        <p class="font-bold text-gray-900 bg-gray-50/80 px-3.5 py-2.5 rounded-xl border border-gray-200/60">{{ $user->name }}</p>
                    </div>

                    {{-- Username --}}
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider block mb-1">Username</span>
                        <p class="font-mono text-gray-800 bg-gray-50/80 px-3.5 py-2.5 rounded-xl border border-gray-200/60 flex items-center justify-between">
                            <span>{{ $user->username }}</span>
                            <span class="text-[10px] text-gray-400 uppercase font-sans font-bold">Login ID</span>
                        </p>
                    </div>

                    {{-- Email --}}
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider block mb-1">Email Address</span>
                        <p class="text-gray-800 bg-gray-50/80 px-3.5 py-2.5 rounded-xl border border-gray-200/60 truncate">
                            {{ $user->email ?: 'No email registered' }}
                        </p>
                    </div>

                    {{-- Department --}}
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider block mb-1">Department</span>
                        <p class="font-semibold text-gray-800 bg-gray-50/80 px-3.5 py-2.5 rounded-xl border border-gray-200/60 flex items-center truncate">
                            <svg class="w-4 h-4 mr-2 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span class="truncate">{{ $user->department ?: '-' }}</span>
                        </p>
                    </div>

                    {{-- Role --}}
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider block mb-1">System Role</span>
                        <p class="font-semibold text-gray-800 bg-gray-50/80 px-3.5 py-2.5 rounded-xl border border-gray-200/60 flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span>{{ $user->role }}</span>
                        </p>
                    </div>
                </div>

                {{-- Security Notice Box --}}
                <div class="mt-6 p-4 rounded-xl bg-blue-50/70 border border-blue-100/80 flex items-start space-x-3 text-xs text-blue-900">
                    <svg class="w-4 h-4 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="leading-relaxed">To modify your department assignment or permission scopes, please coordinate with IT Administration.</span>
                </div>
            </div>
        </div>

        {{-- ===== RIGHT COLUMN: CHANGE PASSWORD FORM ===== --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-6 md:p-8 hover:shadow-md transition duration-200">
                <div class="flex items-center space-x-3 border-b border-gray-100 pb-4 mb-6">
                    <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Change Password</h2>
                        <p class="text-xs text-gray-400">Update your account authentication credentials</p>
                    </div>
                </div>

                <form action="{{ route('profile.password') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Current Password --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                            Current Password <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="old_password" id="old_password" required
                                   class="w-full pl-4 pr-11 py-2.5 md:py-3 bg-gray-50/80 border border-gray-300 rounded-xl text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition"
                                   placeholder="Enter your current password">
                            <button type="button" onclick="togglePassword('old_password', this)"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 active:scale-90 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- New Password & Confirmation --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                New Password <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" name="new_password" id="new_password" required minlength="6"
                                       class="w-full pl-4 pr-11 py-2.5 md:py-3 bg-gray-50/80 border border-gray-300 rounded-xl text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition"
                                       placeholder="Minimum 6 characters">
                                <button type="button" onclick="togglePassword('new_password', this)"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 active:scale-90 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                Confirm New Password <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" name="new_password_confirmation" id="new_password_confirmation" required minlength="6"
                                       class="w-full pl-4 pr-11 py-2.5 md:py-3 bg-gray-50/80 border border-gray-300 rounded-xl text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition"
                                       placeholder="Repeat new password">
                                <button type="button" onclick="togglePassword('new_password_confirmation', this)"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 active:scale-90 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Security Recommendations Card --}}
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 text-xs text-slate-600 space-y-1.5">
                        <p class="font-bold text-slate-800 flex items-center">
                            <svg class="w-4 h-4 mr-1.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            Password Security Guidelines:
                        </p>
                        <ul class="list-disc pl-5 space-y-0.5 text-slate-500">
                            <li>Must be at least 6 characters in length.</li>
                            <li>Include numbers and special symbols for stronger account defense.</li>
                            <li>Never disclose your credentials to unauthorized personnel.</li>
                        </ul>
                    </div>

                    {{-- Action Button --}}
                    <div class="flex items-center justify-end pt-3">
                        <button type="submit" 
                                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-gray-900 via-slate-900 to-black hover:from-slate-800 hover:to-gray-900 text-white rounded-xl text-xs md:text-sm font-bold tracking-wide uppercase shadow-lg shadow-black/10 hover:shadow-xl transition hover:-translate-y-0.5 active:scale-95">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

{{-- Script for Toggle Password Visibility --}}
<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;

    if (input.type === 'password') {
        input.type = 'text';
        btn.innerHTML = `
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
            </svg>
        `;
    } else {
        input.type = 'password';
        btn.innerHTML = `
            <svg class="w-5 h-5 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
        `;
    }
}
</script>
@endsection