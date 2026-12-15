<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $information->title }} - {{ app_setting('app_name', 'Sentra KI') }} {{ app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi') }}</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ app_setting_logo('favicon') }}">
    <!-- Font Poppins & Inter (non-blocking) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link
            href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700&display=swap"
            rel="stylesheet">
    </noscript>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-navy-900 selection:text-white min-h-screen flex flex-col justify-between">

    @include('landing.partials.navbar')

    <!-- Main Detail Section -->
    <main class="flex-1 py-12 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 w-full">
        
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-navy-900 transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('informasi.index') }}" class="hover:text-navy-900 transition">Pusat Informasi</a>
            <span>/</span>
            <span class="text-slate-800 font-medium truncate max-w-xs sm:max-w-md">{{ $information->title }}</span>
        </nav>

        <!-- Article Card Header -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 sm:p-10 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-lg text-sm font-bold {{ $information->category_badge_color }}">
                        {{ $information->category_label }}
                    </span>
                    @if($information->badge_text)
                        <span class="px-2.5 py-1 rounded-lg text-sm font-bold bg-slate-100 text-slate-700">
                            {{ $information->badge_text }}
                        </span>
                    @endif
                </div>
                <div class="text-sm text-slate-400">
                    Dipublikasikan: <span class="font-medium text-slate-600">{{ $information->created_at->translatedFormat('d F Y') }}</span>
                </div>
            </div>

            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-navy-900 tracking-tight leading-tight">
                {{ $information->title }}
            </h1>

            @if($information->description)
                <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border-l-4 border-gold-500 text-sm text-slate-700 leading-relaxed font-medium">
                    {{ $information->description }}
                </div>
            @endif

            <!-- File Attachment Download Box -->
            @if($information->file_path)
                <div class="p-5 rounded-2xl bg-gradient-to-r from-blue-50 to-indigo-50/60 border border-blue-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                            <i data-lucide="file-text" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <div class="text-sm font-bold uppercase tracking-wider text-blue-700">Dokumen Lampiran Resmi</div>
                            <h4 class="font-heading font-bold text-sm sm:text-base text-slate-900 mt-0.5">{{ $information->file_name }}</h4>
                            <p class="text-sm text-slate-500 mt-0.5">Format: {{ $information->file_type ?? 'Dokumen' }} • Ukuran: {{ $information->file_size ?? 'Tersedia' }}</p>
                        </div>
                    </div>
                    <a href="{{ route('informasi.unduh', $information->slug) }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-600/20 transition shrink-0">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Unduh</span>
                    </a>
                </div>
            @endif

            <!-- Article Body Content -->
            @if($information->content)
                <div class="pt-4 border-t border-slate-100 text-sm sm:text-base text-slate-700 leading-relaxed space-y-4">
                    {!! nl2br(e($information->content)) !!}
                </div>
            @endif

            <!-- External Link -->
            @if($information->external_link)
                <div class="pt-4 border-t border-slate-100">
                    <a href="{{ $information->external_link }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition">
                        <span>Kunjungi Tautan Eksternal</span>
                        <i data-lucide="external-link" class="w-4 h-4"></i>
                    </a>
                </div>
            @endif

            <!-- Footer Meta -->
            <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-sm text-slate-400">
                <div>
                    Penyusun: <span class="text-slate-600 font-semibold">{{ $information->creator->name ?? 'Admin Sentra KI LPPM' }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('informasi.index') }}" class="text-blue-600 hover:underline font-semibold flex items-center gap-1">
                        &larr; Kembali ke Pusat Informasi
                    </a>
                </div>
            </div>
        </div>

        <!-- Related Items -->
        @if($related->isNotEmpty())
            <div class="space-y-4 pt-4">
                <h3 class="font-heading font-bold text-lg sm:text-xl text-navy-900">Informasi &amp; Panduan Terkait</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($related as $rel)
                        <a href="{{ route('informasi.show', $rel->slug) }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs hover:border-gold-500/50 hover:shadow-md transition space-y-2 block group">
                            <div class="flex items-center justify-between">
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $rel->category_badge_color }}">
                                    {{ $rel->category_label }}
                                </span>
                                <span class="text-sm text-slate-400">{{ $rel->created_at->translatedFormat('d M Y') }}</span>
                            </div>
                            <h4 class="font-heading font-bold text-sm sm:text-base text-navy-900 group-hover:text-blue-600 transition">
                                {{ $rel->title }}
                            </h4>
                            @if($rel->description)
                                <p class="text-sm text-slate-500 line-clamp-2 leading-relaxed">
                                    {{ $rel->description }}
                                </p>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </main>

    <!-- Footer -->
    <footer class="bg-navy-950 text-slate-400 pt-16 pb-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-slate-800">
            <div class="space-y-4 md:col-span-1">
                <div class="flex items-center gap-3">
                    <img src="{{ app_setting_logo('logo') }}" alt="Logo {{ app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi') }}" class="h-11 w-11 object-contain drop-shadow-sm shrink-0">
                    <div>
                        <span class="block font-heading font-bold text-lg text-white leading-tight">{{ app_setting('app_name', 'Sentra KI') }}</span>
                        <span class="block text-sm text-slate-400">{{ app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi') }}</span>
                    </div>
                </div>
                <p class="text-sm leading-relaxed text-slate-400">
                    {{ app_setting('app_tagline', 'Melindungi karya, mewujudkan inovasi mandiri.') }}
                </p>
            </div>

            <div class="space-y-3">
                <h4 class="font-heading font-semibold text-white text-sm">Pusat Navigasi</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-gold-400 transition-colors">Beranda Utama</a></li>
                    <li><a href="{{ route('informasi.index') }}" class="hover:text-gold-400 transition-colors">Pusat Informasi &amp; Dokumen</a></li>
                    <li><a href="{{ route('home') }}#alur" class="hover:text-gold-400 transition-colors">Alur &amp; SOP Pengajuan</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-gold-400 transition-colors">Login Portal Dosen</a></li>
                </ul>
            </div>

            <div class="space-y-3">
                <h4 class="font-heading font-semibold text-white text-sm">Direktori Karya</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('public.publications.index') }}" class="hover:text-gold-400 transition-colors">Publikasi Ilmiah</a></li>
                    <li><a href="{{ route('public.ipr.index') }}" class="hover:text-gold-400 transition-colors">Kekayaan Intelektual</a></li>
                    <li><a href="{{ route('public.community-services.index') }}" class="hover:text-gold-400 transition-colors">Pengabdian Masyarakat</a></li>
                </ul>
            </div>

            <div class="space-y-3">
                <h4 class="font-heading font-semibold text-white text-sm">Kontak LPPM</h4>
                <div class="text-sm space-y-2 text-slate-400 leading-relaxed">
                    <p class="flex items-center gap-2">
                        <i data-lucide="mail" class="w-4 h-4 text-gold-500 shrink-0"></i>
                        <span>{{ app_setting('institution_email', 'lppm@panca-sakti.ac.id') }}</span>
                    </p>
                    @if (filled(app_setting('institution_phone')))
                        <p class="flex items-center gap-2">
                            <i data-lucide="phone" class="w-4 h-4 text-gold-500 shrink-0"></i>
                            <span>{{ app_setting('institution_phone') }}</span>
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <p>&copy; {{ date('Y') }} {{ app_setting('app_name', 'Sentra KI') }} &bull; {{ app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi') }}.</p>
        </div>
    </footer>

</body>
</html>
