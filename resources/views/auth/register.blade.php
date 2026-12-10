<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun - {{ app_setting('app_name', 'SIM-HKIPUB') }} |
        {{ app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ app_setting_logo('favicon') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body
    class="min-h-full font-sans antialiased text-slate-800 bg-slate-50 flex flex-col justify-between py-10 px-4 sm:px-6"
    x-data="{ showPassword: false, showConfirmPassword: false }">

    <!-- Centered Register Container -->
    <div class="w-full max-w-lg mx-auto my-auto">

        <!-- Header Branding -->
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="inline-block group mb-3">
                <img src="{{ app_setting_logo('logo') }}"
                    alt="Logo {{ app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi') }}"
                    class="h-16 w-16 mx-auto object-contain drop-shadow-sm group-hover:scale-105 transition-transform duration-200">
            </a>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                {{ app_setting('app_name', 'SIM-HKIPUB') }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                {{ app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi') }}
            </p>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-2xl border border-slate-200/90 p-7 sm:p-9 shadow-xl shadow-slate-200/50">

            <div class="flex items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 tracking-tight">Registrasi Akun Dosen</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Akun baru otomatis terdaftar dengan peran Dosen.</p>
                </div>
                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-500 hover:text-blue-700 transition shrink-0">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Beranda</span>
                </a>
            </div>

            @if ($errors->any())
                <div
                    class="mb-5 rounded-xl bg-rose-50 border border-rose-200 p-3 text-xs sm:text-sm text-rose-800 space-y-1 shadow-2xs">
                    <div class="font-semibold">Mohon periksa kembali data berikut:</div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" required autofocus value="{{ old('name') }}"
                        placeholder="Nama lengkap tanpa atau dengan gelar"
                        class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 shadow-2xs transition">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">
                        Email <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" name="email" id="email" required value="{{ old('email') }}"
                        placeholder="nama@kampus.ac.id"
                        class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 shadow-2xs transition">
                </div>

                <!-- NIDN & No HP -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nidn" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">
                            NIDN <span class="text-xs font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <input type="text" name="nidn" id="nidn" value="{{ old('nidn') }}"
                            placeholder="Contoh: 0412345678"
                            class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 shadow-2xs transition">
                    </div>

                    <div>
                        <label for="phone" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">
                            No. HP / WA <span class="text-xs font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                            placeholder="08xxxxxxxxxx"
                            class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 shadow-2xs transition">
                    </div>
                </div>

                <!-- Program Studi -->
                <div>
                    <label for="department_id" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">
                        Program Studi <span class="text-rose-500">*</span>
                    </label>
                    <select name="department_id" id="department_id" required
                        class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 shadow-2xs transition">
                        <option value="">-- Pilih Program Studi --</option>
                        @foreach ($faculties as $faculty)
                            @if ($faculty->departments->isNotEmpty())
                                <optgroup label="{{ $faculty->name }}">
                                    @foreach ($faculty->departments as $department)
                                        <option value="{{ $department->id }}"
                                            @selected((string) old('department_id') === (string) $department->id)>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                        @endforeach
                    </select>
                </div>

                <!-- Kata Sandi -->
                <div>
                    <label for="password" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">
                        Kata Sandi <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input :type="showPassword ? 'text' : 'password'" name="password" id="password" required
                            minlength="8" placeholder="Minimal 8 karakter"
                            class="w-full pl-3.5 pr-10 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 shadow-2xs transition">
                        <button type="button" @click="showPassword = !showPassword"
                            title="Tampilkan / Sembunyikan Kata Sandi"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer transition">
                            <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="showPassword" class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Konfirmasi Kata Sandi -->
                <div>
                    <label for="password_confirmation"
                        class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">
                        Konfirmasi Kata Sandi <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input :type="showConfirmPassword ? 'text' : 'password'" name="password_confirmation"
                            id="password_confirmation" required minlength="8" placeholder="Ulangi kata sandi"
                            class="w-full pl-3.5 pr-10 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 shadow-2xs transition">
                        <button type="button" @click="showConfirmPassword = !showConfirmPassword"
                            title="Tampilkan / Sembunyikan Konfirmasi Kata Sandi"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer transition">
                            <svg x-show="!showConfirmPassword" class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="showConfirmPassword" class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-sm shadow-md shadow-blue-600/25 hover:shadow-lg hover:shadow-blue-600/35 transition duration-150 flex items-center justify-center gap-2 cursor-pointer">
                        <span>Daftar Sekarang</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs sm:text-sm text-slate-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-800 transition">
                    Masuk di sini
                </a>
            </div>

        </div>

    </div>

    <!-- Footer Copyright -->
    <footer class="w-full max-w-lg mx-auto text-center text-xs text-slate-500 pt-6">
        &copy; {{ date('Y') }} {{ app_setting('app_name', 'SIM-HKIPUB') }} &bull;
        {{ app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi') }}.
    </footer>

    @livewireScripts
</body>

</html>
