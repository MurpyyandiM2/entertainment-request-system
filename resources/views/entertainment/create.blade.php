@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- ===== HEADER & BREADCRUMB ===== --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="inline-flex items-center gap-1.5 text-xs text-slate-500 mb-2 font-medium">
                <a href="{{ route('entertainment.index') }}" class="hover:text-slate-900 transition flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <span class="text-slate-400">/</span>
                <span class="text-slate-900 font-semibold">New Application</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 uppercase tracking-tight">Entertainment Request Form</h1>
            <p class="text-xs text-slate-500 mt-1">Please fill in all required entertainment details (marked with <span class="text-rose-500 font-bold">*</span>) accurately.</p>
        </div>
        <div>
            <a href="{{ route('entertainment.index') }}" 
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-200/80 shadow-xs hover:bg-slate-50 transition-all hover:-translate-y-0.5">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Back to Dashboard</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-5 bg-emerald-50 border border-emerald-200/80 text-emerald-800 px-4 py-3 rounded-xl text-xs font-medium flex items-center gap-2.5 shadow-2xs">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 bg-rose-50 border border-rose-200/80 text-rose-800 px-4 py-3.5 rounded-xl text-xs font-medium shadow-2xs">
            <div class="flex items-center gap-2 font-bold mb-1.5 text-rose-950">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Please correct the following errors:</span>
            </div>
            <ul class="list-disc pl-6 space-y-0.5 text-rose-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('entertainment.store') }}" method="POST" class="bg-white p-6 md:p-8 rounded-3xl shadow-xs border border-slate-200/80 space-y-8">
        @csrf

        {{-- SECTION 1: Event & Guest Details --}}
        <div>
            <div class="flex items-center gap-2.5 pb-3 mb-5 border-b border-slate-100">
                <div class="w-7 h-7 rounded-lg bg-slate-900 text-white flex items-center justify-center font-mono font-bold text-xs shadow-2xs">1</div>
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Event & Guest Information</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Company / Client (Optional) --}}
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Company / Client <span class="text-slate-400 font-normal lowercase">(optional)</span>
                    </label>
                    <input type="text" name="company" value="{{ old('company') }}" 
                           class="w-full bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-medium p-3" 
                           placeholder="Enter company or corporate entity">
                </div>

                {{-- Guest Name --}}
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Guest Name <span class="text-rose-500 font-bold">*</span>
                    </label>
                    <input type="text" name="guest_name" value="{{ old('guest_name') }}" required 
                           class="w-full bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-medium p-3" 
                           placeholder="Enter primary guest name">
                </div>

                {{-- Department (Locked) --}}
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Department <span class="text-rose-500 font-bold">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" name="department" value="{{ old('department', auth()->user()->department ?? '') }}" required 
                               class="w-full bg-slate-100/80 border border-slate-200 rounded-xl text-xs text-slate-600 font-semibold p-3 cursor-not-allowed pr-9" 
                               readonly title="Department automatically determined from user account">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- No. of Person --}}
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        No. of Person <span class="text-rose-500 font-bold">*</span>
                    </label>
                    <input type="number" name="no_person" value="{{ old('no_person') }}" min="1" required 
                           class="w-full bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-medium p-3 font-mono" 
                           placeholder="e.g. 4">
                </div>

                {{-- Entertainer --}}
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Entertainer / Host <span class="text-rose-500 font-bold">*</span>
                    </label>
                    <input type="text" name="entertainer" value="{{ old('entertainer') }}" required 
                           class="w-full bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-medium p-3" 
                           placeholder="Enter host or entertainer name">
                </div>

                {{-- Place --}}
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Place / Location <span class="text-rose-500 font-bold">*</span>
                    </label>
                    <input type="text" name="place" value="{{ old('place') }}" required 
                           class="w-full bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-medium p-3" 
                           placeholder="e.g. Le Gran Cafe / AOKI / Lounge">
                </div>

                {{-- Date --}}
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Date of Event <span class="text-rose-500 font-bold">*</span>
                    </label>
                    <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required 
                           class="w-full bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-medium p-3 font-mono">
                </div>

                {{-- Time Picker --}}
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Time of Event <span class="text-rose-500 font-bold">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" 
                            id="timePickerCreate"
                            name="time" 
                            value="{{ old('time') }}" 
                            placeholder="Select time (e.g. 19:30)"
                            required 
                            class="w-full bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-medium p-3 pr-10 cursor-pointer font-mono">
                        <button type="button" 
                                onclick="document.getElementById('timePickerCreate').focus()"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-700">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 2: Purpose & Order Specifications --}}
        <div>
            <div class="flex items-center gap-2.5 pb-3 mb-5 border-b border-slate-100">
                <div class="w-7 h-7 rounded-lg bg-slate-900 text-white flex items-center justify-center font-mono font-bold text-xs shadow-2xs">2</div>
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Purpose & Items Order</h2>
            </div>

            <div class="space-y-5">
                {{-- Purpose --}}
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Purpose of Entertainment <span class="text-rose-500 font-bold">*</span>
                    </label>
                    <textarea name="purpose" rows="3" required 
                              class="w-full bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-medium p-3 leading-relaxed" 
                              placeholder="Detail the objective of this entertainment session (e.g. Sales closing, corporate partnership)...">{{ old('purpose') }}</textarea>
                </div>

                {{-- Items Order --}}
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Items Order <span class="text-slate-400 font-normal lowercase">(optional)</span>
                    </label>
                    <textarea name="items_order" rows="3" 
                              class="w-full bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-medium p-3 leading-relaxed" 
                              placeholder="e.g. 4x Set Dinner Buffet, 1x Tea/Coffee package...">{{ old('items_order') }}</textarea>
                </div>
            </div>
        </div>

        {{-- SECTION 3: Revenue & Financial Justification --}}
        <div>
            <div class="flex items-center gap-2.5 pb-3 mb-5 border-b border-slate-100">
                <div class="w-7 h-7 rounded-lg bg-slate-900 text-white flex items-center justify-center font-mono font-bold text-xs shadow-2xs">3</div>
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Financial Justification & Revenue</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Expected Revenue (Rp)
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">Rp</span>
                        <input type="text" name="expected_revenue" 
                            value="{{ old('expected_revenue') ? number_format((float) old('expected_revenue'), 0, ',', '.') : '0' }}" 
                            placeholder="0"
                            class="w-full bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-900 font-semibold p-3 pl-10 text-right tabular-nums focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        YTD Revenue (Rp)
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">Rp</span>
                        <input type="text" name="ytd_revenue" 
                            value="{{ old('ytd_revenue') ? number_format((float) old('ytd_revenue'), 0, ',', '.') : '0' }}" 
                            placeholder="0"
                            class="w-full bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-900 font-semibold p-3 pl-10 text-right tabular-nums focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Last Year Revenue (Rp)
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">Rp</span>
                        <input type="text" name="last_year_revenue" 
                            value="{{ old('last_year_revenue') ? number_format((float) old('last_year_revenue'), 0, ',', '.') : '0' }}" 
                            placeholder="0"
                            class="w-full bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-900 font-semibold p-3 pl-10 text-right tabular-nums focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-mono">
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons Footer --}}
        <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-end gap-3">
            <button type="button" onclick="resetFormManual(this)" 
                class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-all shadow-xs hover:-translate-y-0.5">
                Reset Form
            </button>
            <button type="submit" 
                class="w-full sm:w-auto px-7 py-2.5 rounded-xl bg-slate-900 hover:bg-black text-white text-xs font-semibold transition-all shadow-xs hover:shadow active:scale-[0.98] flex items-center justify-center gap-2">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>Submit Request</span>
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function resetFormManual(btn) {
        const form = btn.closest('form');
        if (!form) return;

        const inputs = form.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            if (input.name !== '_token' && !input.hasAttribute('readonly')) {
                input.value = '';
            }
        });

        const timePicker = document.querySelector("#timePickerCreate")._flatpickr;
        if (timePicker) timePicker.clear();
    }

    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#timePickerCreate", {
            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i",
            time_24hr: true,
            defaultHour: 12,
            minuteIncrement: 5,
            allowInput: true
        });

        const revenueFields = ['expected_revenue', 'ytd_revenue', 'last_year_revenue'];

        function formatNumber(num) {
            num = num.toString().replace(/\D/g, '');
            return num.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function getRawNumber(value) {
            return value.toString().replace(/\D/g, '');
        }

        revenueFields.forEach(function(fieldName) {
            const input = document.querySelector(`input[name="${fieldName}"]`);
            if (!input) return;

            input.addEventListener('input', function() {
                const rawValue = getRawNumber(this.value);
                this.setAttribute('data-raw', rawValue);
                this.value = rawValue ? formatNumber(rawValue) : '';
            });

            input.addEventListener('focus', function() {
                const raw = this.getAttribute('data-raw') || getRawNumber(this.value);
                this.value = raw;
            });

            input.addEventListener('blur', function() {
                const raw = this.getAttribute('data-raw') || getRawNumber(this.value);
                this.value = raw ? formatNumber(raw) : '0';
            });
        });

        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function() {
                revenueFields.forEach(function(fieldName) {
                    const input = document.querySelector(`input[name="${fieldName}"]`);
                    if (input) {
                        let rawValue = input.getAttribute('data-raw') || getRawNumber(input.value);
                        input.value = rawValue || '0';
                    }
                });
            });
        }
    });
</script>
@endpush