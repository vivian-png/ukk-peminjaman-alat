@extends('layouts.admin')

@section('content')
    <div class="max-w-2xl mx-auto bg-white shadow rounded-lg p-6">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold">Reset Password: {{ $user->name }}</h2>
            <p class="text-sm text-gray-600">Masukkan password baru untuk pengguna ini.</p>
        </div>

        @if(session('success'))
            <div class="mb-4 text-green-600">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('users.resetPassword', $user) }}">
            @csrf

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700">Password Baru</label>
                <div class="relative mt-1">
                    <input id="password" name="password" type="password" required minlength="8" class="block w-full rounded-full bg-teal-500 text-white placeholder-white placeholder-opacity-80 pl-4 pr-10 py-2" />
                    <button type="button" id="togglePassword" aria-label="Tampilkan password" class="absolute inset-y-0 end-2 flex items-center px-2 text-white">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
                @error('password') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                <div class="relative mt-1">
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" class="block w-full rounded-full bg-teal-500 text-white placeholder-white placeholder-opacity-80 pl-4 pr-10 py-2" />
                    <button type="button" id="togglePasswordConfirm" aria-label="Tampilkan konfirmasi password" class="absolute inset-y-0 end-2 flex items-center px-2 text-white">
                        <svg id="eyeIconConfirm" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex justify-end">
                <a href="{{ route('users.index') }}" class="me-2 inline-block px-4 py-2 rounded-lg bg-gray-200 text-gray-700">Batal</a>
                <button type="submit" class="inline-block px-6 py-2 rounded-lg bg-gray-900 text-white font-bold">Reset Password</button>
            </div>
        </form>
    </div>
    </div>
    <script>
        (function(){
            const pwd = document.getElementById('password');
            const pwdConfirm = document.getElementById('password_confirmation');
            const toggle = document.getElementById('togglePassword');
            const toggleConfirm = document.getElementById('togglePasswordConfirm');

            function toggleInput(input){
                if (!input) return;
                input.type = input.type === 'password' ? 'text' : 'password';
            }

            if (toggle){
                toggle.addEventListener('click', function(){
                    toggleInput(pwd);
                });
            }

            if (toggleConfirm){
                toggleConfirm.addEventListener('click', function(){
                    toggleInput(pwdConfirm);
                });
            }
        })();
    </script>
@endsection
