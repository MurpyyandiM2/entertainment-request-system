@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto mt-10">
        <div class="bg-white/90 backdrop-blur p-8 rounded-xl shadow-md border border-gray-300">
            <div class="text-center mb-6">
                <img src="{{ asset('img/logo Hotel Gran Mahakam.png') }}" onerror="this.style.display='none'" class="h-16 mx-auto mb-3 object-contain">
                <h2 class="font-serif text-2xl font-bold text-gray-700">Login Sistem Entertainment</h2>
                <p class="text-xs text-gray-500 mt-1">Hotel Gran Mahakam — Internal Management</p>
            </div>

            @if($errors->any())
                <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded mb-4 text-sm">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-gray-600 text-sm font-medium mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:outline-none focus:ring-2 focus:ring-gray-500" placeholder="Masukan username anda" required>
                </div>
                <div>
                    <label class="block text-gray-600 text-sm font-medium mb-1">Password</label>
                    <input type="password" name="password" class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:outline-none focus:ring-2 focus:ring-gray-500" placeholder="Masukan password anda" required>
                </div>
                <button type="submit" class="w-full bg-gray-700 text-white font-semibold py-2.5 rounded hover:bg-gray-900">Login</button>
            </form>

            <p class="text-center text-gray-400 text-[11px] mt-4">
                Silahkan login menggunakan akun yang telah diberikan oleh Team IT. Jika mengalami kendala, hubungi departemen IT untuk bantuan lebih lanjut.
            </p>
        </div>
    </div>
@endsection