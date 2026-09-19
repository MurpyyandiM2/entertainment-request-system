@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 uppercase">Entertainment Request Form</h2>
        <p class="text-sm text-gray-500 mt-1">Please fill in all required fields (marked with <span class="text-red-500">*</span>) completely.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    <form action="{{ route('entertainment.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Company / Client (Optional) --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Company / Client <span class="text-xs text-gray-400 font-normal">(Optional)</span></label>
                <input type="text" name="company" value="{{ old('company') }}" class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500" placeholder="Enter company or client name">
            </div>

            {{-- Guest Name --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Guest Name <span class="text-red-500">*</span></label>
                <input type="text" name="guest_name" value="{{ old('guest_name') }}" required class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500" placeholder="Enter guest name">
            </div>

            {{-- Department --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department <span class="text-red-500">*</span></label>
                <input type="text" name="department" value="{{ old('department', auth()->user()->department ?? '') }}" required class="w-full border border-gray-200 bg-gray-100 p-2.5 rounded text-gray-600" readonly>
            </div>

            {{-- No. of Person --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No. of Person <span class="text-red-500">*</span></label>
                <input type="number" name="no_person" value="{{ old('no_person') }}" min="1" required class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500" placeholder="e.g. 2">
            </div>

            {{-- Entertainer --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Entertainer <span class="text-red-500">*</span></label>
                <input type="text" name="entertainer" value="{{ old('entertainer') }}" required class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500" placeholder="Enter entertainer or host">
            </div>

            {{-- Place --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Place / Location <span class="text-red-500">*</span></label>
                <input type="text" name="place" value="{{ old('place') }}" required class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500" placeholder="e.g. Le Gran Cafe / Lounge">
            </div>

            {{-- Date --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date of Event <span class="text-red-500">*</span></label>
                <input type="date" name="date" value="{{ old('date') }}" required class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500">
            </div>

            {{-- Time --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Time <span class="text-red-500">*</span></label>
                <div class="relative">
                    <input type="text" 
                        id="timePickerCreate"
                        name="time" 
                        value="{{ old('time') }}" 
                        placeholder="Select time (WIB)"
                        required 
                        class="w-full border border-gray-300 bg-white p-2.5 pl-3 pr-10 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500 cursor-pointer">
                    <button type="button" 
                            onclick="document.getElementById('timePickerCreate').focus()"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </button>
                </div>
                <p class="text-xs text-gray-500 mt-1">24-hour format (e.g. 14:30 WIB)</p>
            </div>
        </div>

        {{-- Purpose --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Purpose of Entertainment <span class="text-red-500">*</span></label>
            <textarea name="purpose" rows="3" required class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500" placeholder="Describe event purpose...">{{ old('purpose') }}</textarea>
        </div>

        {{-- Items Order --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Items Order</label>
            <textarea name="items_order" rows="3" class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500" placeholder="e.g.: 2x Buffet, 1x Sound System...">{{ old('items_order') }}</textarea>
        </div>

        {{-- Revenue Info --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-4 border-t border-gray-200">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Expected Revenue (Rp)</label>
                <input type="text" name="expected_revenue" 
                    value="{{ old('expected_revenue') ? number_format((float) old('expected_revenue'), 0, ',', '.') : '0' }}" 
                    placeholder="0"
                    class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500 text-right">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">YTD Revenue (Rp)</label>
                <input type="text" name="ytd_revenue" 
                    value="{{ old('ytd_revenue') ? number_format((float) old('ytd_revenue'), 0, ',', '.') : '0' }}" 
                    placeholder="0"
                    class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500 text-right">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Last Year Revenue (Rp)</label>
                <input type="text" name="last_year_revenue" 
                    value="{{ old('last_year_revenue') ? number_format((float) old('last_year_revenue'), 0, ',', '.') : '0' }}" 
                    placeholder="0"
                    class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500 text-right">
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="pt-4 flex justify-end items-center space-x-3">
            <button type="button" onclick="resetFormManual(this)" 
                class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded shadow hover:bg-gray-300 transition-all">
                Reset
            </button>
            <button type="submit" 
                class="px-8 py-3 bg-gray-800 text-white font-semibold rounded shadow hover:bg-gray-900 transition-all">
                SUBMIT REQUEST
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