<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-2xl bg-white shadow-xl rounded-2xl overflow-hidden">
            <div class="h-6"></div>

            <div class="px-6 py-8 sm:px-12 sm:py-10">
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <div class="text-center mb-6">
                    <h1 class="text-3xl font-bold text-gray-900">Forgot Password</h1>
                </div>

                <p class="text-sm text-gray-600 mb-6">Jangan khawatir — masukkan email Anda di bawah dan kami akan mengirimkan tautan untuk mereset kata sandi Anda.</p>

                <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                    @csrf

                    <div>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 transform -translate-y-1/2">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                </svg>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Email" class="w-full pl-14 pr-4 py-3 rounded-full bg-teal-500 text-white placeholder-white placeholder-opacity-80 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-0 text-base" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit" class="bg-gray-900 text-white font-bold py-3 px-6 rounded-lg hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition">
                            Email Password Reset Link
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
