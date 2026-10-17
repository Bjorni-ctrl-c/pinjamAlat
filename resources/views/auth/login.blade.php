<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Masuk - {{ config('app.name', 'PinjamAlat') }}</title>

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
    <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <!-- Alpine.js untuk Toggle Password -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-[#F8FAFC] text-gray-900 font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- HEADER / NAVBAR TOP -->
    <header class="w-full bg-white border-b border-gray-200 px-4 sm:px-8 py-3.5 flex items-center justify-between">
        <!-- Logo Brand -->
        <a href="{{ url('/') }}" class="flex items-center gap-2.5">
            <div class="w-7 h-7 bg-blue-600 rounded-md flex items-center justify-center text-white font-bold text-sm">
                <span class="w-3 h-3 bg-white rounded-sm inline-block"></span>
            </div>
            <span class="text-xl font-bold text-gray-900 tracking-tight">PinjamAlat</span>
        </a>

        <!-- Tombol Kembali -->
        <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-gray-300 rounded-lg text-xs sm:text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 transition shadow-sm">
            Kembali ke Beranda
        </a>
    </header>

    <!-- CENTER CONTENT: CARD LOGIN -->
    <main class="flex-1 flex items-center justify-center p-4 py-10">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-2xl shadow-sm p-8 sm:p-10">

            <!-- Icon Blue Square & Title Header -->
            <div class="text-center mb-8">
                <div class="w-10 h-10 bg-blue-600 rounded-xl mx-auto mb-4 flex items-center justify-center text-white shadow-sm">
                    <span class="w-4 h-4 bg-white rounded-sm inline-block"></span>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight mb-1">
                    Masuk ke PinjamAlat
                </h1>
                <p class="text-xs sm:text-sm text-gray-500">
                    Satu pintu untuk Mahasiswa dan Admin UKM
                </p>
            </div>

            <!-- Status Session (Misal abis reset password / error) -->
            @if (session('status'))
            <div class="mb-4 text-xs font-medium text-green-600 text-center">
                {{ session('status') }}
            </div>
            @endif

            <!-- Form Login -->
            <form method="POST" action="{{ route('login') }}" x-data="{ showPassword: false }">
                @csrf

                <!-- Input Email -->
                <div class="mb-5">
                    <label for="email" class="block text-xs font-semibold text-gray-800 mb-1.5">Email</label>
                    <input id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@kampus.ac.id"
                        required
                        autofocus
                        autocomplete="username"
                        class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition placeholder-gray-400" />

                    @if ($errors->has('email'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('email') }}</p>
                    @endif
                </div>

                <!-- Input Password dengan Toggle Mata -->
                <div class="mb-5">
                    <label for="password" class="block text-xs font-semibold text-gray-800 mb-1.5">Password</label>
                    <div class="relative">
                        <input :type="showPassword ? 'text' : 'password'"
                            id="password"
                            name="password"
                            placeholder="••••••••••"
                            required
                            autocomplete="current-password"
                            class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm pr-10 transition placeholder-gray-400" />

                        <!-- Toggle Icon Mata -->
                        <button type="button"
                            @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                            <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-5.908a10.02 10.02 0 013.682-.963c4.478 0 8.268 2.943 9.542 7a9.97 9.97 0 01-2.183 3.666M15 12a3 3 0 11-6 0 3 3 0 zm6 3L3 3" />
                            </svg>
                        </button>
                    </div>

                    @if ($errors->has('password'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('password') }}</p>
                    @endif
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between mb-6 text-xs sm:text-sm">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 shadow-sm">
                        <span class="ms-2 text-gray-500 text-xs">Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 transition">
                        Lupa password?
                    </a>
                    @endif
                </div>

                <!-- Tombol Submit Login -->
                <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-lg transition shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Login
                </button>
            </form>

            <!-- Footer Card & Link Register -->
            <div class="mt-8 pt-6 border-t border-gray-100 text-center text-xs text-gray-500">
                Belum punya akun?
                @if (Route::has('register'))
                <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:text-blue-700 transition ml-0.5">
                    Daftar Akun Mahasiswa
                </a>
                @endif
            </div>

        </div>
    </main>

    <!-- FOOTER BOTTOM -->
    <footer class="w-full text-center py-4 text-xs text-gray-400">
        © 2026 PinjamAlat. Hak cipta dilindungi.
    </footer>

</body>

</html>