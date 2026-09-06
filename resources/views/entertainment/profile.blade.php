@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">

        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>
        @endif

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800 uppercase">Profil Saya</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola akun dan password Anda.</p>
        </div>

        {{-- Info Akun --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-widest border-b border-gray-200 pb-2 mb-4">Informasi Akun</h3>
            <table class="w-full text-sm">
                <tr>
                    <td class="py-2 text-gray-500 w-1/3">Nama Lengkap</td>
                    <td class="font-semibold text-gray-800">{{ auth()->user()->name }}</td>
                </tr>
                <tr>
                    <td class="py-2 text-gray-500">Username</td>
                    <td class="font-semibold text-gray-800">{{ auth()->user()->username }}</td>
                </tr>
                <tr>
                    <td class="py-2 text-gray-500">Role</td>
                    <td class="font-semibold text-gray-800">{{ auth()->user()->role }}</td>
                </tr>
                <tr>
                    <td class="py-2 text-gray-500">Departemen</td>
                    <td class="font-semibold text-gray-800">{{ auth()->user()->department }}</td>
                </tr>
            </table>
        </div>

        {{-- Form Ganti Password --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-widest border-b border-gray-200 pb-2 mb-4">Ganti Password</h3>

            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Password Lama</label>
                    <input type="password" name="old_password" class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:outline-none focus:ring-2 focus:ring-gray-500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Password Baru (min. 6 karakter)</label>
                    <input type="password" name="new_password" class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:outline-none focus:ring-2 focus:ring-gray-500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="new_password_confirmation" class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:outline-none focus:ring-2 focus:ring-gray-500" required>
                </div>
                <div class="flex justify-end pt-2">
                    <button type="submit" class="px-6 py-2.5 bg-gray-800 text-white rounded hover:bg-gray-900 shadow text-sm font-semibold">SIMPAN PASSWORD</button>
                </div>
            </form>
        </div>
    </div>
@endsection