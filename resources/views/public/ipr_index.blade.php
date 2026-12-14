<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @php
        $appName = app_setting('app_name', 'Sentra KI');
        $institutionName = app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi');
        $pageTitle = "Direktori Kekayaan Intelektual - {$appName} {$institutionName}";
        $metaDescription = "Daftar karya Kekayaan Intelektual (Hak Cipta, Paten, Merek, Desain Industri) terverifikasi {$institutionName}.";
        $iprTypeLabels = [
            'hak_cipta' => 'Hak Cipta',
            'copyright' => 'Hak Cipta',
            'paten' => 'Paten Biasa',
            'patent' => 'Paten Biasa',
            'paten_sederhana' => 'Paten Sederhana',
            'simple_patent' => 'Paten Sederhana',
            'merek' => 'Merek Dagang',
            'trademark' => 'Merek Dagang',
            'desain_industri' => 'Desain Industri',
            'industrial_design' => 'Desain Industri',
        ];
        $djkiStatusLabels = [
            'draft' => 'Draf',
            'diajukan' => 'Diajukan',
            'pemeriksaan' => 'Pemeriksaan',
            'granted' => 'Terbit Sertifikat',
            'ditolak' => 'Ditolak',
        ];
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ route('public.ipr.index') }}">
    <link rel="icon" type="image/png" href="{{ app_setting_logo('favicon') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link
            href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap"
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
        h4 {
            font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    @include('landing.partials.navbar')

    <!-- Page Hero Banner -->
    <section class="bg-gradient-to-b from-navy-950 via-navy-900 to-navy-950 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="px-3 py-1 rounded-full bg-white/10 text-gold-400 text-xs font-semibold">
                        Direktori Publik
                    </span>
                    <h1 class="font-heading font-bold text-2xl sm:text-4xl mt-3 tracking-tight">
                        Kekayaan Intelektual (KI)
                    </h1>
                </div>

                <!-- Switcher Tabs -->
                <div class="inline-flex flex-wrap p-1 rounded-xl bg-white/10 border border-white/10 self-start gap-1">
                    <a href="{{ route('public.publications.index') }}"
                        class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-200 hover:text-white transition">
                        Publikasi ({{ $totalPublications }})
                    </a>
                    <a href="{{ route('public.ipr.index') }}"
                        class="px-3.5 py-2 rounded-lg text-sm font-semibold bg-gold-500 text-navy-950 transition">
                        Karya KI ({{ $totalIprs }})
                    </a>
                    <a href="{{ route('public.community-services.index') }}"
                        class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-200 hover:text-white transition">
                        Pengabdian ({{ $totalCommunityServices ?? 0 }})
                    </a>
                </div>
            </div>

            <!-- Search & Filter Form -->
            <form method="GET" action="{{ route('public.ipr.index') }}"
                class="bg-white rounded-2xl p-4 shadow-xl text-slate-800 grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-4">
                    <label for="q" class="sr-only">Cari karya KI</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}"
                        placeholder="Cari judul, pencipta, atau nomor pencatatan..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-navy-800 focus:border-navy-800">
                </div>

                <div class="md:col-span-2">
                    <label for="type" class="sr-only">Jenis KI</label>
                    <select id="type" name="type"
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-navy-800">
                        <option value="all">Semua Jenis</option>
                        <option value="hak_cipta" @selected(request('type') === 'hak_cipta')>Hak Cipta</option>
                        <option value="paten" @selected(request('type') === 'paten')>Paten Biasa</option>
                        <option value="paten_sederhana" @selected(request('type') === 'paten_sederhana')>Paten Sederhana</option>
                        <option value="merek" @selected(request('type') === 'merek')>Merek Dagang</option>
                        <option value="desain_industri" @selected(request('type') === 'desain_industri')>Desain Industri</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="djki_status" class="sr-only">Status DJKI</label>
                    <select id="djki_status" name="djki_status"
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-navy-800">
                        <option value="all">Semua Status</option>
                        <option value="granted" @selected(request('djki_status') === 'granted')>Terbit Sertifikat</option>
                        <option value="pemeriksaan" @selected(request('djki_status') === 'pemeriksaan')>Pemeriksaan</option>
                        <option value="diajukan" @selected(request('djki_status') === 'diajukan')>Diajukan</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="year" class="sr-only">Tahun</label>
                    <select id="year" name="year"
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-navy-800">
                        <option value="all">Semua Tahun</option>
                        @foreach ($years as $yr)
                            <option value="{{ $yr }}" @selected((string) request('year') === (string) $yr)>{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 flex items-center gap-2">
                    <button type="submit"
                        class="flex-1 px-4 py-2.5 rounded-xl bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold transition cursor-pointer">
                        Cari
                    </button>
                    @if (request()->hasAny(['q', 'type', 'djki_status', 'year', 'faculty_id']))
                        <a href="{{ route('public.ipr.index') }}"
                            class="px-3 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <!-- Main Listing -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm text-slate-600">
            <div>
                Menampilkan <strong class="text-slate-900">{{ $iprs->firstItem() ?? 0 }}–{{ $iprs->lastItem() ?? 0 }}</strong>
                dari <strong class="text-slate-900">{{ $iprs->total() }}</strong> karya KI terverifikasi.
            </div>
            @if ($faculties->isNotEmpty())
                <form method="GET" action="{{ route('public.ipr.index') }}" class="flex items-center gap-2">
                    <input type="hidden" name="q" value="{{ request('q') }}">
                    <input type="hidden" name="type" value="{{ request('type', 'all') }}">
                    <input type="hidden" name="djki_status" value="{{ request('djki_status', 'all') }}">
                    <input type="hidden" name="year" value="{{ request('year', 'all') }}">
                    <label for="faculty_id" class="text-xs font-semibold text-slate-500">Fakultas:</label>
                    <select id="faculty_id" name="faculty_id" onchange="this.form.submit()"
                        class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-navy-800">
                        <option value="all">Semua Fakultas</option>
                        @foreach ($faculties as $faculty)
                            <option value="{{ $faculty->id }}" @selected((string) request('faculty_id') === (string) $faculty->id)>
                                {{ $faculty->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif
        </div>

        <div class="space-y-4">
            @forelse ($iprs as $ipr)
                @php
                    $inventorNames = $ipr->inventors->pluck('inventor_name')->filter()->implode(', ');
                    if ($inventorNames === '' && $ipr->user) {
                        $inventorNames = $ipr->user->name;
                    }
                    $typeLabel = $iprTypeLabels[$ipr->ipr_type] ?? ucfirst(str_replace('_', ' ', (string) $ipr->ipr_type));
                    $statusLabel = $djkiStatusLabels[$ipr->djki_status] ?? ucfirst((string) $ipr->djki_status);
                    $displayYear = $ipr->grant_date?->year ?? $ipr->application_date?->year;
                @endphp
                <article
                    class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-2xs hover:border-navy-800/40 transition space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            {{ $typeLabel }}
                        </span>
                        @if ($ipr->sub_type)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                {{ $ipr->sub_type }}
                            </span>
                        @endif
                        <span
                            class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $ipr->djki_status === 'granted' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                            {{ $statusLabel }}
                        </span>
                        @if ($displayYear)
                            <span class="text-xs font-medium text-slate-500">{{ $displayYear }}</span>
                        @endif
                    </div>

                    <h2 class="font-heading font-bold text-base sm:text-lg text-navy-900 leading-snug">
                        {{ $ipr->title }}
                    </h2>

                    <div class="text-sm text-slate-600 space-y-1">
                        @if ($inventorNames !== '')
                            <p><span class="font-semibold text-slate-700">Pencipta / Inventor:</span> {{ $inventorNames }}</p>
                        @endif
                        @if ($ipr->rights_holder)
                            <p><span class="font-semibold text-slate-700">Pemegang Hak:</span> {{ $ipr->rights_holder }}</p>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500">
                        <div class="flex flex-wrap items-center gap-4 font-mono">
                            @if ($ipr->registration_number)
                                <span>No. Pencatatan: <strong class="text-slate-800">{{ $ipr->registration_number }}</strong></span>
                            @endif
                            @if ($ipr->application_number)
                                <span>No. Permohonan: <strong class="text-slate-800">{{ $ipr->application_number }}</strong></span>
                            @endif
                        </div>
                        @if ($ipr->grant_date)
                            <span>Terbit: {{ $ipr->grant_date->format('d M Y') }}</span>
                        @elseif ($ipr->application_date)
                            <span>Diajukan: {{ $ipr->application_date->format('d M Y') }}</span>
                        @endif
                    </div>
                </article>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center space-y-2">
                    <h2 class="font-heading font-bold text-lg text-navy-900">Belum ada karya KI ditemukan</h2>
                    <p class="text-sm text-slate-500">Coba ubah kata kunci pencarian atau filter lainnya.</p>
                </div>
            @endforelse
        </div>

        @if ($iprs->hasPages())
            <div class="pt-2">
                {{ $iprs->links() }}
            </div>
        @endif
    </main>

    <!-- Footer -->
    <footer class="bg-navy-950 text-slate-400 py-8 border-t border-slate-800 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm">
            <p>&copy; {{ date('Y') }} {{ $appName }} &bull; {{ $institutionName }}.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="hover:text-gold-400 transition">Beranda</a>
                <a href="{{ route('public.publications.index') }}" class="hover:text-gold-400 transition">Publikasi</a>
                <a href="{{ route('informasi.index') }}" class="hover:text-gold-400 transition">Pusat Informasi</a>
            </div>
        </div>
    </footer>

</body>

</html>
