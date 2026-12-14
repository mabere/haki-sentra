@php
    $isHome = request()->routeIs('home');
    $homePrefix = $isHome ? '' : route('home');
    $isDirectory = request()->routeIs('public.publications.*', 'public.ipr.*', 'public.community-services.*');
    $isInformation = request()->routeIs('informasi.*');
    $institutionName = app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi');
@endphp

<!-- Top Bar Informasi Singkat -->
<div class="bg-navy-950 text-slate-300 text-xs sm:text-sm py-2 px-4 border-b border-navy-900">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
        <div class="flex items-center gap-2 text-center sm:text-left">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse shrink-0" aria-hidden="true"></span>
            <span>LPPM {{ $institutionName }}</span>
        </div>
        <div class="flex items-center gap-5 text-slate-300">
            <span class="hidden md:inline"><span aria-hidden="true">🕒</span> Sen–Jum, 08.00–16.00 WIB</span>
            <a href="mailto:{{ app_setting('institution_email', 'lppm@panca-sakti.ac.id') }}"
                class="hover:text-gold-400 transition">
                <span aria-hidden="true">✉️</span> {{ app_setting('institution_email', 'lppm@panca-sakti.ac.id') }}
            </a>
        </div>
    </div>
</div>

<!-- Unified Public Header / Navbar (4 Slim Main Menus) -->
<header
    class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-6 h-20">
            <!-- Logo & Brand -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                <img src="{{ app_setting_logo('logo') }}" alt="Logo {{ $institutionName }}" width="44" height="44"
                    class="h-11 w-11 object-contain drop-shadow-sm group-hover:scale-105 transition-transform shrink-0">
                <div>
                    <span
                        class="block font-heading font-bold text-base sm:text-lg text-navy-900 tracking-tight leading-none">{{ app_setting('app_name', 'Sentra KI') }}</span>
                    <span
                        class="block text-[11px] font-medium text-slate-500 mt-1">{{ app_setting('institution_short_name', $institutionName) }}</span>
                </div>
            </a>

            <!-- Desktop Navigation Menu (4 Slim Items with Generous Spacing) -->
            <nav class="hidden min-[960px]:flex items-center gap-1.5 lg:gap-2 xl:gap-3" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}"
                    class="px-3.5 py-2 rounded-xl text-sm transition-colors whitespace-nowrap {{ $isHome ? 'font-semibold text-navy-900 bg-slate-100/90' : 'font-medium text-slate-600 hover:text-navy-900 hover:bg-slate-50' }}">
                    Beranda
                </a>

                <!-- 2. Layanan (Dropdown) -->
                <div class="relative group" data-dropdown>
                    <button type="button" data-dropdown-trigger aria-expanded="false" aria-haspopup="true"
                        aria-controls="dropdown-layanan"
                        class="px-3.5 py-2 rounded-xl text-sm font-medium text-slate-600 hover:text-navy-900 hover:bg-slate-50 flex items-center gap-1.5 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-navy-800 whitespace-nowrap cursor-pointer">
                        <span>Layanan</span>
                        <i data-lucide="chevron-down" aria-hidden="true"
                            class="w-4 h-4 text-slate-400 group-hover:text-navy-900 transition-transform duration-200 group-hover:rotate-180"></i>
                    </button>

                    <div id="dropdown-layanan" data-dropdown-menu
                        class="absolute left-0 top-full pt-2 w-64 hidden group-hover:block transition-all duration-200 z-50">
                        <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-2 space-y-1">
                            <a href="{{ $homePrefix }}#tentang"
                                class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                <div
                                    class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover/item:bg-blue-600 group-hover/item:text-white transition-colors">
                                    <i data-lucide="info" class="w-4 h-4" aria-hidden="true"></i>
                                </div>
                                <span
                                    class="text-sm font-semibold text-slate-800 group-hover/item:text-blue-600 transition-colors">
                                    Tentang Sentra KI
                                </span>
                            </a>

                            <a href="{{ $homePrefix }}#layanan"
                                class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                <div
                                    class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 group-hover/item:bg-amber-600 group-hover/item:text-white transition-colors">
                                    <i data-lucide="layers" class="w-4 h-4" aria-hidden="true"></i>
                                </div>
                                <span
                                    class="text-sm font-semibold text-slate-800 group-hover/item:text-amber-600 transition-colors">
                                    Katalog Layanan &amp; Tarif
                                </span>
                            </a>

                            <a href="{{ $homePrefix }}#alur"
                                class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                <div
                                    class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 group-hover/item:bg-indigo-600 group-hover/item:text-white transition-colors">
                                    <i data-lucide="git-merge" class="w-4 h-4" aria-hidden="true"></i>
                                </div>
                                <span
                                    class="text-sm font-semibold text-slate-800 group-hover/item:text-indigo-600 transition-colors">
                                    Alur &amp; SOP Layanan
                                </span>
                            </a>

                            <a href="{{ $homePrefix }}#lacak"
                                class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                <div
                                    class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 group-hover/item:bg-emerald-600 group-hover/item:text-white transition-colors">
                                    <i data-lucide="search" class="w-4 h-4" aria-hidden="true"></i>
                                </div>
                                <span
                                    class="text-sm font-semibold text-slate-800 group-hover/item:text-emerald-600 transition-colors">
                                    Lacak Status KI
                                </span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 3. Direktori (Dropdown) -->
                <div class="relative group" data-dropdown>
                    <button type="button" data-dropdown-trigger aria-expanded="false" aria-haspopup="true"
                        aria-controls="dropdown-direktori"
                        class="px-3.5 py-2 rounded-xl text-sm flex items-center gap-1.5 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-navy-800 whitespace-nowrap cursor-pointer {{ $isDirectory ? 'font-semibold text-navy-900 bg-slate-100/90' : 'font-medium text-slate-600 hover:text-navy-900 hover:bg-slate-50' }}">
                        <span>Direktori</span>
                        <i data-lucide="chevron-down" aria-hidden="true"
                            class="w-4 h-4 text-slate-400 group-hover:text-navy-900 transition-transform duration-200 group-hover:rotate-180"></i>
                    </button>

                    <div id="dropdown-direktori" data-dropdown-menu
                        class="absolute left-0 top-full pt-2 w-64 hidden group-hover:block transition-all duration-200 z-50">
                        <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-2 space-y-1">
                            <a href="{{ route('public.publications.index') }}"
                                class="flex items-center gap-3 p-2.5 rounded-xl transition-colors group/item {{ request()->routeIs('public.publications.*') ? 'bg-blue-50 text-blue-700' : 'hover:bg-slate-50' }}">
                                <div
                                    class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover/item:bg-blue-600 group-hover/item:text-white transition-colors">
                                    <i data-lucide="book-open-text" class="w-4 h-4" aria-hidden="true"></i>
                                </div>
                                <span
                                    class="text-sm font-semibold text-slate-800 group-hover/item:text-blue-600 transition-colors">
                                    Publikasi Ilmiah
                                </span>
                            </a>

                            <a href="{{ route('public.ipr.index') }}"
                                class="flex items-center gap-3 p-2.5 rounded-xl transition-colors group/item {{ request()->routeIs('public.ipr.*') ? 'bg-emerald-50 text-emerald-700' : 'hover:bg-slate-50' }}">
                                <div
                                    class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 group-hover/item:bg-emerald-600 group-hover/item:text-white transition-colors">
                                    <i data-lucide="shield-check" class="w-4 h-4" aria-hidden="true"></i>
                                </div>
                                <span
                                    class="text-sm font-semibold text-slate-800 group-hover/item:text-emerald-600 transition-colors">
                                    Kekayaan Intelektual
                                </span>
                            </a>

                            <a href="{{ route('public.community-services.index') }}"
                                class="flex items-center gap-3 p-2.5 rounded-xl transition-colors group/item {{ request()->routeIs('public.community-services.*') ? 'bg-amber-50 text-amber-700' : 'hover:bg-slate-50' }}">
                                <div
                                    class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 group-hover/item:bg-amber-600 group-hover/item:text-white transition-colors">
                                    <i data-lucide="hand-heart" class="w-4 h-4" aria-hidden="true"></i>
                                </div>
                                <span
                                    class="text-sm font-semibold text-slate-800 group-hover/item:text-amber-600 transition-colors">
                                    Pengabdian Masyarakat
                                </span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 4. Informasi (Dropdown) -->
                <div class="relative group" data-dropdown>
                    <button type="button" data-dropdown-trigger aria-expanded="false" aria-haspopup="true"
                        aria-controls="dropdown-informasi"
                        class="px-3.5 py-2 rounded-xl text-sm flex items-center gap-1.5 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-navy-800 whitespace-nowrap cursor-pointer {{ $isInformation ? 'font-semibold text-navy-900 bg-slate-100/90' : 'font-medium text-slate-600 hover:text-navy-900 hover:bg-slate-50' }}">
                        <span>Informasi</span>
                        <i data-lucide="chevron-down" aria-hidden="true"
                            class="w-4 h-4 text-slate-400 group-hover:text-navy-900 transition-transform duration-200 group-hover:rotate-180"></i>
                    </button>

                    <div id="dropdown-informasi" data-dropdown-menu
                        class="absolute left-0 top-full pt-2 w-64 hidden group-hover:block transition-all duration-200 z-50">
                        <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-2 space-y-1">
                            <a href="{{ route('informasi.index') }}"
                                class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                <div
                                    class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover/item:bg-blue-600 group-hover/item:text-white transition-colors">
                                    <i data-lucide="newspaper" class="w-4 h-4" aria-hidden="true"></i>
                                </div>
                                <span
                                    class="text-sm font-semibold text-slate-800 group-hover/item:text-blue-600 transition-colors">
                                    Pusat Informasi
                                </span>
                            </a>

                            <a href="{{ route('informasi.index', ['kategori' => 'template_dokumen']) }}"
                                class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                <div
                                    class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center shrink-0 group-hover/item:bg-purple-600 group-hover/item:text-white transition-colors">
                                    <i data-lucide="file-down" class="w-4 h-4" aria-hidden="true"></i>
                                </div>
                                <span
                                    class="text-sm font-semibold text-slate-800 group-hover/item:text-purple-600 transition-colors">
                                    Template Berkas
                                </span>
                            </a>

                            <a href="{{ route('informasi.index', ['kategori' => 'faq']) }}"
                                class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                <div
                                    class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 group-hover/item:bg-rose-600 group-hover/item:text-white transition-colors">
                                    <i data-lucide="help-circle" class="w-4 h-4" aria-hidden="true"></i>
                                </div>
                                <span
                                    class="text-sm font-semibold text-slate-800 group-hover/item:text-rose-600 transition-colors">
                                    Tanya Jawab (FAQ)
                                </span>
                            </a>

                            <div class="pt-1 border-t border-slate-100">
                                <a href="{{ $homePrefix }}#kontak"
                                    class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group/item">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 group-hover/item:bg-navy-900 group-hover/item:text-white transition-colors">
                                        <i data-lucide="phone" class="w-4 h-4" aria-hidden="true"></i>
                                    </div>
                                    <span
                                        class="text-sm font-semibold text-slate-800 group-hover/item:text-navy-900 transition-colors">
                                        Kontak &amp; Sekretariat
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Desktop Auth & Action Buttons (2 Clean Buttons) -->
            <div class="hidden min-[960px]:flex items-center gap-2.5 shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-300/80 bg-white hover:bg-slate-50 text-slate-800 font-medium text-sm transition shadow-xs">
                        <div
                            class="w-6 h-6 rounded-lg bg-navy-900 text-gold-400 flex items-center justify-center font-bold text-[10px] shrink-0">
                            {{ auth()->user()->initials() }}
                        </div>
                        <span class="max-w-[110px] xl:max-w-[130px] truncate font-semibold text-slate-800">
                            {{ auth()->user()->name }}
                        </span>
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5 text-slate-400 shrink-0" aria-hidden="true"></i>
                    </a>

                    @if (auth()->user()->hasAnyRole(['dosen', 'admin_lppm']))
                        <a href="{{ route('dosen.ipr.create') }}"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-navy-900 text-white font-semibold text-sm shadow-md shadow-navy-900/20 hover:bg-navy-800 transition whitespace-nowrap">
                            <i data-lucide="plus-circle" class="w-4 h-4 text-gold-400" aria-hidden="true"></i>
                            <span>Ajukan KI</span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-300 text-slate-700 hover:text-navy-900 hover:bg-slate-50 font-semibold text-sm transition whitespace-nowrap">
                        <i data-lucide="log-in" class="w-4 h-4 text-slate-500" aria-hidden="true"></i>
                        <span>Masuk</span>
                    </a>

                    <a href="{{ route('register') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm shadow-md shadow-navy-900/20 transition whitespace-nowrap">
                        <i data-lucide="user-plus" class="w-4 h-4 text-gold-400" aria-hidden="true"></i>
                        <span>Daftar</span>
                    </a>
                @endauth
            </div>

            <!-- Mobile & Tablet Menu Controls (< 960px) -->
            <div class="flex min-[960px]:hidden items-center gap-2 shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}" class="p-2 rounded-lg text-navy-900 hover:bg-slate-100"
                        title="Dashboard" aria-label="Buka Dashboard">
                        <i data-lucide="layout-dashboard" class="w-5 h-5" aria-hidden="true"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="p-2 rounded-lg text-slate-700 hover:bg-slate-100"
                        title="Masuk" aria-label="Masuk ke Portal">
                        <i data-lucide="log-in" class="w-5 h-5" aria-hidden="true"></i>
                    </a>
                @endauth
                <button type="button" id="mobile-menu-btn" aria-label="Buka menu navigasi" aria-expanded="false"
                    aria-controls="mobile-menu"
                    class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-navy-800 cursor-pointer">
                    <i data-lucide="menu" class="w-6 h-6" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Dropdown -->
    <div id="mobile-menu"
        class="hidden min-[960px]:hidden bg-white border-b border-slate-200 px-4 pt-3 pb-5 space-y-3 shadow-lg">
        <div class="space-y-1">
            <a href="{{ route('home') }}"
                class="block px-3 py-2 rounded-xl text-sm font-semibold {{ $isHome ? 'bg-slate-100 text-navy-900' : 'text-slate-700 hover:bg-slate-50' }}">
                Beranda
            </a>

            <div class="pt-2">
                <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">Layanan</p>
                <div class="mt-1 space-y-0.5 pl-2">
                    <a href="{{ $homePrefix }}#tentang"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">
                        <i data-lucide="info" class="w-3.5 h-3.5 text-blue-500" aria-hidden="true"></i>
                        <span>Tentang Sentra KI</span>
                    </a>
                    <a href="{{ $homePrefix }}#layanan"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">
                        <i data-lucide="layers" class="w-3.5 h-3.5 text-amber-500" aria-hidden="true"></i>
                        <span>Katalog Layanan &amp; Tarif</span>
                    </a>
                    <a href="{{ $homePrefix }}#alur"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">
                        <i data-lucide="git-merge" class="w-3.5 h-3.5 text-indigo-500" aria-hidden="true"></i>
                        <span>Alur &amp; SOP Layanan</span>
                    </a>
                    <a href="{{ $homePrefix }}#lacak"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">
                        <i data-lucide="search" class="w-3.5 h-3.5 text-emerald-500" aria-hidden="true"></i>
                        <span>Lacak Status KI</span>
                    </a>
                </div>
            </div>

            <div class="pt-2">
                <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">Direktori Karya</p>
                <div class="mt-1 space-y-0.5 pl-2">
                    <a href="{{ route('public.publications.index') }}"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">
                        <i data-lucide="book-open-text" class="w-3.5 h-3.5 text-blue-500" aria-hidden="true"></i>
                        <span>Publikasi Ilmiah</span>
                    </a>
                    <a href="{{ route('public.ipr.index') }}"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-500" aria-hidden="true"></i>
                        <span>Kekayaan Intelektual</span>
                    </a>
                    <a href="{{ route('public.community-services.index') }}"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">
                        <i data-lucide="hand-heart" class="w-3.5 h-3.5 text-amber-500" aria-hidden="true"></i>
                        <span>Pengabdian Masyarakat</span>
                    </a>
                </div>
            </div>

            <div class="pt-2">
                <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">Informasi</p>
                <div class="mt-1 space-y-0.5 pl-2">
                    <a href="{{ route('informasi.index') }}"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">
                        <i data-lucide="newspaper" class="w-3.5 h-3.5 text-blue-500" aria-hidden="true"></i>
                        <span>Pusat Informasi</span>
                    </a>
                    <a href="{{ route('informasi.index', ['kategori' => 'template_dokumen']) }}"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">
                        <i data-lucide="file-down" class="w-3.5 h-3.5 text-purple-500" aria-hidden="true"></i>
                        <span>Template Berkas</span>
                    </a>
                    <a href="{{ route('informasi.index', ['kategori' => 'faq']) }}"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">
                        <i data-lucide="help-circle" class="w-3.5 h-3.5 text-rose-500" aria-hidden="true"></i>
                        <span>Tanya Jawab (FAQ)</span>
                    </a>
                    <a href="{{ $homePrefix }}#kontak"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">
                        <i data-lucide="phone" class="w-3.5 h-3.5 text-slate-500" aria-hidden="true"></i>
                        <span>Kontak &amp; Sekretariat</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Mobile Action Buttons -->
        <div class="pt-3 border-t border-slate-100 space-y-2">
            @auth
                <a href="{{ route('dashboard') }}"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 text-slate-800 font-semibold text-sm">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 text-navy-800" aria-hidden="true"></i>
                    <span>Dashboard ({{ auth()->user()->name }})</span>
                </a>
                @if (auth()->user()->hasAnyRole(['dosen', 'admin_lppm']))
                    <a href="{{ route('dosen.ipr.create') }}"
                        class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-navy-900 text-white font-semibold text-sm shadow-md">
                        <i data-lucide="plus-circle" class="w-4 h-4 text-gold-400" aria-hidden="true"></i>
                        <span>Ajukan KI Sekarang</span>
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 text-slate-800 font-semibold text-sm">
                    <i data-lucide="log-in" class="w-4 h-4 text-slate-500" aria-hidden="true"></i>
                    <span>Masuk Portal</span>
                </a>
                <a href="{{ route('register') }}"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-navy-900 text-white font-semibold text-sm shadow-md">
                    <i data-lucide="user-plus" class="w-4 h-4 text-gold-400" aria-hidden="true"></i>
                    <span>Daftar Akun Dosen</span>
                </a>
            @endauth
        </div>
    </div>
</header>
