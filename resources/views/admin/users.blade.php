@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 uppercase">Manajemen User</h2>
            <p class="text-sm text-gray-500 mt-1">Tambah, ubah, reset password, dan hapus akun pengguna sistem.</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 text-sm font-semibold">← Dashboard</a>
            <button type="button" onclick="document.getElementById('addModal').classList.remove('hidden')"
                    class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-900 text-sm font-semibold">+ Tambah User</button>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-4 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm">
            <ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    {{-- Tabel User --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-semibold text-gray-800">{{ $user->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $user->username }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $user->department }}</td>
                        <td class="px-6 py-4 text-sm">
                            @php
                                $roleColors = [
                                    'Admin' => 'bg-gray-800 text-white',
                                    'General Manager' => 'bg-purple-100 text-purple-800',
                                    'Financial Controller' => 'bg-green-100 text-green-800',
                                    'Head of Department' => 'bg-blue-100 text-blue-800',
                                    'Cost Control' => 'bg-indigo-100 text-indigo-800',
                                ];
                            @endphp
                            <span class="px-2.5 py-1 inline-flex text-xs leading-4 font-semibold rounded-full {{ $roleColors[$user->role] ?? 'bg-gray-100 text-gray-800' }}">{{ $user->role }}</span>
                        </td>
                        <td class="px-6 py-4 text-center text-sm space-x-2 whitespace-nowrap">
                            <button type="button"
                                    onclick="openEditModal(this)"
                                    data-url="{{ route('admin.users.update', $user->id) }}"
                                    data-name="{{ $user->name }}"
                                    data-username="{{ $user->username }}"
                                    data-email="{{ $user->email }}"
                                    data-department="{{ $user->department }}"
                                    data-role="{{ $user->role }}"
                                    class="text-blue-600 hover:underline font-semibold">Edit</button>
                            <form action="{{ route('admin.users.reset', $user->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-amber-600 hover:underline font-semibold">Reset PW</button>
                            </form>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-semibold">Hapus</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ===== MODAL TAMBAH USER ===== --}}
<div id="addModal" class="hidden fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Tambah User Baru</h3>
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input type="text" name="username" required class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-xs text-gray-400">(untuk notifikasi)</span></label>
                <input type="email" name="email" placeholder="contoh: user@granmahakam.com" class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-xs text-gray-400">(kosongkan = 123456)</span></label>
                <input type="text" name="password" class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                <input type="text" name="department" required class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select name="role" required class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500">
                    <option value="staff">staff</option>
                    <option value="Head of Department">Head of Department</option>
                    <option value="Financial Controller">Financial Controller</option>
                    <option value="General Manager">General Manager</option>
                    <option value="Cost Control">Cost Control</option>
                    <option value="Admin">Admin</option>
                </select>
            </div>
            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 text-sm font-semibold">Batal</button>
                <button type="submit" class="px-6 py-2 bg-gray-800 text-white rounded hover:bg-gray-900 text-sm font-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ===== MODAL EDIT USER ===== --}}
<div id="editModal" class="hidden fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Edit User</h3>
        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" id="edit_name" required class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input type="text" name="username" id="edit_username" required class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-xs text-gray-400">(untuk notifikasi)</span></label>
                <input type="email" name="email" id="edit_email" placeholder="contoh: user@granmahakam.com" class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru <span class="text-xs text-gray-400">(kosongkan jika tidak diubah)</span></label>
                <input type="text" name="password" class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                <input type="text" name="department" id="edit_department" required class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select name="role" id="edit_role" required class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-gray-500">
                    <option value="staff">staff</option>
                    <option value="Head of Department">Head of Department</option>
                    <option value="Financial Controller">Financial Controller</option>
                    <option value="General Manager">General Manager</option>
                    <option value="Cost Control">Cost Control</option>
                    <option value="Admin">Admin</option>
                </select>
            </div>
            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 text-sm font-semibold">Batal</button>
                <button type="submit" class="px-6 py-2 bg-gray-800 text-white rounded hover:bg-gray-900 text-sm font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(btn) {
    document.getElementById('editForm').action = btn.dataset.url;
    document.getElementById('edit_name').value = btn.dataset.name;
    document.getElementById('edit_username').value = btn.dataset.username;
    document.getElementById('edit_email').value = btn.dataset.email || '';
    document.getElementById('edit_department').value = btn.dataset.department;
    document.getElementById('edit_role').value = btn.dataset.role;
    document.getElementById('editModal').classList.remove('hidden');
}
</script>
@endsection