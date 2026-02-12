@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6" style="color: #374151;">Edit User</h1>

<div class="max-w-md rounded shadow p-6" style="background-color: #FFF7E6; border: 2px solid #CDEDEA;">
    <form method="POST" action="{{ route('users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-2" style="color: #374151;">Nama</label>
            <input type="text" name="name" value="{{ $user->name }}" required class="w-full px-3 py-2 border border-gray-300 rounded" style="background-color: #CDEDEA;">
            @error('name')
                <span class="text-sm" style="color: #e74c3c;">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-2" style="color: #374151;">Email</label>
            <input type="email" name="email" value="{{ $user->email }}" required class="w-full px-3 py-2 border border-gray-300 rounded" style="background-color: #CDEDEA;">
            @error('email')
                <span class="text-sm" style="color: #e74c3c;">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-2" style="color: #374151;">Password (Kosongkan jika tidak ingin mengubah)</label>
            <div class="relative">
                <input type="password" id="password" name="password" class="w-full px-3 py-2 pr-10 border border-gray-300 rounded" style="background-color: #CDEDEA;">
                <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-600 hover:text-gray-900 focus:outline-none">
                    <svg id="password-eye" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
            @error('password')
                <span class="text-sm" style="color: #e74c3c;">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-2" style="color: #374151;">Konfirmasi Password</label>
            <div class="relative">
                <input type="password" id="password_confirmation" name="password_confirmation" class="w-full px-3 py-2 pr-10 border border-gray-300 rounded" style="background-color: #CDEDEA;">
                <button type="button" onclick="togglePassword('password_confirmation')" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-600 hover:text-gray-900 focus:outline-none">
                    <svg id="password_confirmation-eye" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold mb-2" style="color: #374151;">Role</label>
            <select name="role" required class="w-full px-3 py-2 border border-gray-300 rounded" style="background-color: #CDEDEA;">
                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="siswa" {{ $user->role === 'siswa' ? 'selected' : '' }}>Siswa</option>
                <option value="petugas" {{ $user->role === 'petugas' ? 'selected' : '' }}>Petugas</option>
            </select>
            @error('role')
                <span class="text-sm" style="color: #e74c3c;">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit" class="flex-1 py-2 rounded font-semibold" style="background-color: #CDEDEA; color: #374151; cursor: pointer;">
                Simpan
            </button>
            <a href="{{ route('users.index') }}" class="flex-1 py-2 rounded font-semibold text-center" style="background-color: #9CA3AF; color: white; text-decoration: none;">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    function togglePassword(fieldId) {
        const input = document.getElementById(fieldId);
        const eyeIcon = document.getElementById(fieldId + '-eye');
        
        if (input.type === 'password') {
            input.type = 'text';
            eyeIcon.innerHTML = '<path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17H5.828l8.38-8.379-2.83-2.828z"></path>';
        } else {
            input.type = 'password';
            eyeIcon.innerHTML = '<path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>';
        }
    }
</script>

@endsection
