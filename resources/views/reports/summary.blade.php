@extends('layouts.app', ['title' => 'Rekap BKD & Akreditasi', 'header' => 'Rekapitulasi Luaran BKD & Akreditasi'])

@section('content')
    @php
        $selectedDepartment = $deptId !== 'all' ? $departments->firstWhere('id', (int) $deptId) : null;
        $hasActiveFilter = $type !== 'all' || $deptId !== 'all';

        $indexationLabels = [
            'scopus' => 'Scopus',
            'wos' => 'Web of Science',
            'sinta' => 'SINTA',
            'garuda' => 'Garuda',
            'google_scholar' => 'Google Scholar',
            'non_terindeks' => 'Non-Terindeks',
            'lainnya' => 'Lainnya',
        ];

        $iprTypeLabels = [
            'hak_cipta' => 'Hak Cipta',
            'paten' => 'Paten',
            'paten_sederhana' => 'Paten Sederhana',
            'desain_industri' => 'Desain Industri',
            'merek' => 'Merek',
            'copyright' => 'Hak Cipta',
            'patent' => 'Paten',
            'simple_patent' => 'Paten Sederhana',
            'industrial_design' => 'Desain Industri',
            'trademark' => 'Merek',
        ];

        $djkiStatusLabels = [
            'draft' => 'Draf',
            'diajukan' => 'Diajukan',
            'submitted' => 'Diajukan',
            'pemeriksaan' => 'Pemeriksaan',
            'registered' => 'Terdaftar',
            'granted' => 'Granted',
            'ditolak' => 'Ditolak',
            'rejected' => 'Ditolak',
        ];

        $djkiStatusStyles = [
            'granted' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'pemeriksaan' => 'bg-amber-50 text-amber-700 border-amber-200',
            'diajukan' => 'bg-blue-50 text-blue-700 border-blue-200',
            'submitted' => 'bg-blue-50 text-blue-700 border-blue-200',
            'registered' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
            'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
            'draft' => 'bg-slate-100 text-slate-600 border-slate-200',
        ];

        $totalOutputs = $publications->count() + $iprs->count() + $communityServices->count();
    @endphp

    <div class="space-y-6">

        <!-- Print-Only Formal Header -->
        <div class="hidden print:block border-b-2 border-slate-900 pb-3 mb-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-600">
                {{ app_setting('lppm_name', 'Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM)') }} &bull;
                {{ app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi') }}
            </p>
            <h1 class="text-lg font-bold text-slate-900 mt-1">Rekapitulasi Luaran Terverifikasi (BKD &amp; Akreditasi)</h1>
            <p class="text-xs text-slate-600 mt-1">
                Program Studi: <strong>{{ $selectedDepartment ? $selectedDepartment->name : 'Semua Program Studi' }}</strong>
                &bull; Dicetak: {{ now()->format('d M Y, H:i') }} WIB
            </p>
        </div>

        <!-- Header & Action Buttons -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:hidden">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Rekapitulasi Luaran BKD &amp; Akreditasi</h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Rekap data publikasi, kekayaan intelektual, dan pengabdian yang telah terverifikasi LPPM.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('reports.export', ['type' => $type, 'department_id' => $deptId]) }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow-sm shadow-emerald-600/20 transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Unduh Excel (CSV)</span>
                </a>

                <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm shadow-sm transition cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Rekap</span>
                </button>
            </div>
        </div>

        <!-- Ringkasan KPI -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 print:grid-cols-4 print:gap-2">
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Luaran</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1 tabular-nums">{{ number_format($totalOutputs) }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Publikasi Ilmiah</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1 tabular-nums">{{ number_format($publications->count()) }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Kekayaan Intelektual</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1 tabular-nums">{{ number_format($iprs->count()) }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Pengabdian (PkM)</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1 tabular-nums">{{ number_format($communityServices->count()) }}</p>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs print:hidden">
            <form method="GET" action="{{ route('reports.summary') }}"
                class="flex flex-col sm:flex-row sm:items-end gap-3 text-sm">
                <div class="w-full sm:w-64">
                    <label for="summary-type" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                        Jenis Luaran
                    </label>
                    <select id="summary-type" name="type"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="all" {{ $type === 'all' ? 'selected' : '' }}>Semua Luaran (Publikasi, KI &amp; PkM)</option>
                        <option value="publications" {{ $type === 'publications' ? 'selected' : '' }}>Hanya Publikasi Ilmiah</option>
                        <option value="ipr" {{ in_array($type, ['ipr', 'iprs'], true) ? 'selected' : '' }}>Hanya Kekayaan Intelektual</option>
                        <option value="community_services" {{ $type === 'community_services' ? 'selected' : '' }}>Hanya Pengabdian Masyarakat</option>
                    </select>
                </div>

                <div class="w-full sm:w-72">
                    <label for="summary-dept" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                        Program Studi
                    </label>
                    <select id="summary-dept" name="department_id"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="all">Semua Program Studi</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}" {{ (string) $deptId === (string) $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }} ({{ $dept->faculty->code ?? '' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2 pt-1 sm:pt-0">
                    <button type="submit"
                        class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl font-semibold text-sm transition cursor-pointer">
                        Terapkan Filter
                    </button>
                    @if ($hasActiveFilter)
                        <a href="{{ route('reports.summary') }}"
                            class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold text-sm transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- ========================================================= -->
        <!-- SECTION 1: PUBLIKASI ILMIAH                               -->
        <!-- ========================================================= -->
        @if ($type === 'all' || $type === 'publications')
            <section class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900 flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600 shrink-0" aria-hidden="true"></span>
                        <span>Publikasi Ilmiah Dosen Terverifikasi</span>
                    </h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 shrink-0 tabular-nums">
                        {{ $publications->count() }} Data
                    </span>
                </div>

                <!-- Mobile Card List (< md) -->
                <div class="md:hidden print:hidden divide-y divide-slate-100">
                    @forelse ($publications as $index => $pub)
                        @php
                            $authorNames = $pub->authors->pluck('author_name')->filter()->values();
                            if ($authorNames->isEmpty() && $pub->user?->name) {
                                $authorNames = collect([$pub->user->name]);
                            }
                            $cleanDoi = $pub->doi ? preg_replace('#^https?://(dx\.)?doi\.org/#i', '', $pub->doi) : null;
                            $idxLabel = $indexationLabels[$pub->indexation] ?? ucwords(str_replace('_', ' ', (string) ($pub->indexation ?: 'Lainnya')));
                        @endphp
                        <article class="p-4 space-y-2.5">
                            <div class="flex items-start justify-between gap-3">
                                <span class="text-xs font-bold text-slate-400 tabular-nums">#{{ $index + 1 }}</span>
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <span class="px-2 py-0.5 rounded-md text-xs font-bold border {{ $pub->indexation === 'scopus' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-indigo-50 text-indigo-700 border-indigo-200' }}">
                                        {{ $idxLabel }}
                                    </span>
                                    @if ($pub->quartile)
                                        <span class="px-1.5 py-0.5 rounded text-xs font-bold bg-slate-900 text-white">{{ $pub->quartile }}</span>
                                    @elseif ($pub->sinta_grade)
                                        <span class="px-1.5 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">{{ $pub->sinta_grade }}</span>
                                    @endif
                                </div>
                            </div>

                            <h3 class="text-sm font-bold text-slate-900 leading-snug break-words">{{ $pub->title }}</h3>

                            <dl class="space-y-1.5 text-xs text-slate-600">
                                <div>
                                    <dt class="font-semibold text-slate-500 inline">Jurnal:</dt>
                                    <dd class="inline break-words text-slate-800">{{ $pub->journal_name }}</dd>
                                </div>
                                <div>
                                    <dt class="font-semibold text-slate-500 inline">ISSN:</dt>
                                    <dd class="inline font-mono text-slate-700">{{ $pub->issn_isbn ?? '-' }}</dd>
                                    <span class="mx-1.5 text-slate-300">&bull;</span>
                                    <dt class="font-semibold text-slate-500 inline">Terbit:</dt>
                                    <dd class="inline tabular-nums">{{ $pub->publication_date ? $pub->publication_date->format('d/m/Y') : ($pub->publication_year ?? '-') }}</dd>
                                </div>
                                <div>
                                    <dt class="font-semibold text-slate-500 inline">Penulis:</dt>
                                    <dd class="inline break-words text-slate-800">{{ $authorNames->implode(', ') ?: '-' }}</dd>
                                </div>
                                @if ($cleanDoi)
                                    <div class="pt-0.5">
                                        <a href="https://doi.org/{{ $cleanDoi }}" target="_blank" rel="noopener noreferrer"
                                            class="font-mono text-indigo-600 hover:underline break-all">
                                            DOI: {{ $cleanDoi }}
                                        </a>
                                    </div>
                                @endif
                            </dl>
                        </article>
                    @empty
                        <div class="p-8 text-center text-sm text-slate-400">
                            Tidak ada data publikasi terverifikasi.
                        </div>
                    @endforelse
                </div>

                <!-- Desktop & Print Table (md+ / print) -->
                <div class="hidden md:block print:block overflow-x-auto">
                    <table class="w-full lg:table-fixed text-left text-sm text-slate-700">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200/80">
                            <tr>
                                <th scope="col" class="py-3 px-3 w-12 text-center">No</th>
                                <th scope="col" class="py-3 px-4 w-[31%]">Judul Artikel Ilmiah</th>
                                <th scope="col" class="py-3 px-4 w-[21%]">Jurnal &amp; ISSN</th>
                                <th scope="col" class="py-3 px-4 w-[21%]">Penulis</th>
                                <th scope="col" class="py-3 px-3 w-[13%] text-center">Indeksasi</th>
                                <th scope="col" class="py-3 px-3 w-[10%] text-center">Terbit</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($publications as $index => $pub)
                                @php
                                    $authorNames = $pub->authors->pluck('author_name')->filter()->values();
                                    if ($authorNames->isEmpty() && $pub->user?->name) {
                                        $authorNames = collect([$pub->user->name]);
                                    }
                                    $isLongTitle = mb_strlen((string) $pub->title) > 130;
                                    $hasManyAuthors = $authorNames->count() > 3;
                                    $previewAuthors = $authorNames->take(3)->implode(', ');
                                    $fullAuthors = $authorNames->implode(', ');
                                    $cleanDoi = $pub->doi ? preg_replace('#^https?://(dx\.)?doi\.org/#i', '', $pub->doi) : null;
                                    $idxLabel = $indexationLabels[$pub->indexation] ?? ucwords(str_replace('_', ' ', (string) ($pub->indexation ?: 'Lainnya')));
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition break-inside-avoid">
                                    <td class="py-3.5 px-3 text-center align-top text-slate-400 font-semibold tabular-nums">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="py-3.5 px-4 align-top" x-data="{ openTitle: false }">
                                        @if ($isLongTitle)
                                            <p class="font-semibold text-slate-900 leading-snug break-words"
                                                :class="{ 'line-clamp-3 print:line-clamp-none': !openTitle }">
                                                {{ $pub->title }}
                                            </p>
                                            <button type="button" @click="openTitle = !openTitle"
                                                class="mt-1 text-xs font-semibold text-blue-600 hover:text-blue-800 cursor-pointer print:hidden"
                                                x-text="openTitle ? 'Ringkas' : 'Selengkapnya'"></button>
                                        @else
                                            <p class="font-semibold text-slate-900 leading-snug break-words">
                                                {{ $pub->title }}
                                            </p>
                                        @endif
                                        @if ($cleanDoi)
                                            <div class="mt-1.5">
                                                <a href="https://doi.org/{{ $cleanDoi }}" target="_blank" rel="noopener noreferrer"
                                                    class="text-xs font-mono text-indigo-600 hover:underline break-all inline-block">
                                                    DOI: {{ $cleanDoi }}
                                                </a>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 align-top">
                                        <p class="font-medium text-slate-800 leading-snug break-words">{{ $pub->journal_name }}</p>
                                        <p class="text-xs text-slate-500 mt-1 font-mono break-words">ISSN: {{ $pub->issn_isbn ?? '-' }}</p>
                                    </td>
                                    <td class="py-3.5 px-4 align-top" x-data="{ openAuthors: false }">
                                        @if ($hasManyAuthors)
                                            <p class="text-slate-800 leading-snug break-words print:hidden" x-show="!openAuthors">
                                                {{ $previewAuthors }}
                                                <button type="button" @click="openAuthors = true"
                                                    class="inline-flex items-center ml-1 px-1.5 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer">
                                                    +{{ $authorNames->count() - 3 }} lainnya
                                                </button>
                                            </p>
                                            <p class="text-slate-800 leading-snug break-words hidden print:block" :class="openAuthors ? '!block' : 'hidden print:block'">
                                                {{ $fullAuthors }}
                                                <button type="button" @click="openAuthors = false"
                                                    class="block mt-1 text-xs font-semibold text-blue-600 hover:text-blue-800 cursor-pointer print:hidden">
                                                    Ringkas
                                                </button>
                                            </p>
                                        @else
                                            <p class="text-slate-800 leading-snug break-words">{{ $fullAuthors ?: '-' }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-3 text-center align-top">
                                        <div class="inline-flex flex-col items-center gap-1">
                                            <span class="px-2 py-0.5 rounded-md text-xs font-bold border {{ $pub->indexation === 'scopus' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-indigo-50 text-indigo-700 border-indigo-200' }}">
                                                {{ $idxLabel }}
                                            </span>
                                            @if ($pub->quartile)
                                                <span class="px-1.5 py-0.5 rounded text-[11px] font-bold bg-slate-900 text-white">
                                                    {{ $pub->quartile }}
                                                </span>
                                            @elseif ($pub->sinta_grade)
                                                <span class="px-1.5 py-0.5 rounded text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    {{ $pub->sinta_grade }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-3 text-center align-top whitespace-nowrap text-xs font-medium text-slate-600 tabular-nums">
                                        {{ $pub->publication_date ? $pub->publication_date->format('d/m/Y') : ($pub->publication_year ?? '-') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-sm text-slate-400">
                                        Tidak ada data publikasi terverifikasi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        <!-- ========================================================= -->
        <!-- SECTION 2: HAK KEKAYAAN INTELEKTUAL                       -->
        <!-- ========================================================= -->
        @if (in_array($type, ['all', 'ipr', 'iprs'], true))
            <section class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900 flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 shrink-0" aria-hidden="true"></span>
                        <span>Kekayaan Intelektual Terverifikasi</span>
                    </h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0 tabular-nums">
                        {{ $iprs->count() }} Data
                    </span>
                </div>

                <!-- Mobile Card List (< md) -->
                <div class="md:hidden print:hidden divide-y divide-slate-100">
                    @forelse ($iprs as $index => $ipr)
                        @php
                            $inventorNames = $ipr->inventors->pluck('inventor_name')->filter()->values();
                            if ($inventorNames->isEmpty() && $ipr->user?->name) {
                                $inventorNames = collect([$ipr->user->name]);
                            }
                            $iprTypeLabel = $iprTypeLabels[$ipr->ipr_type] ?? ucwords(str_replace('_', ' ', (string) $ipr->ipr_type));
                            $djkiLabel = $djkiStatusLabels[$ipr->djki_status] ?? ucfirst((string) $ipr->djki_status);
                            $djkiStyle = $djkiStatusStyles[$ipr->djki_status] ?? 'bg-slate-100 text-slate-600 border-slate-200';
                        @endphp
                        <article class="p-4 space-y-2.5">
                            <div class="flex items-start justify-between gap-3">
                                <span class="text-xs font-bold text-slate-400 tabular-nums">#{{ $index + 1 }}</span>
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <span class="px-2 py-0.5 rounded-md text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        {{ $iprTypeLabel }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full text-xs font-bold border {{ $djkiStyle }}">
                                        {{ $djkiLabel }}
                                    </span>
                                </div>
                            </div>

                            <h3 class="text-sm font-bold text-slate-900 leading-snug break-words">{{ $ipr->title }}</h3>

                            <dl class="space-y-1.5 text-xs text-slate-600">
                                <div>
                                    <dt class="font-semibold text-slate-500 inline">Pemegang Hak:</dt>
                                    <dd class="inline break-words text-slate-800">{{ $ipr->rights_holder ?? '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="font-semibold text-slate-500 inline">Pencipta/Inventor:</dt>
                                    <dd class="inline break-words text-slate-800">{{ $inventorNames->implode(', ') ?: '-' }}</dd>
                                </div>
                                <div class="font-mono break-all">
                                    <dt class="font-sans font-semibold text-slate-500 inline">No. Registrasi:</dt>
                                    <dd class="inline font-bold text-emerald-700">{{ $ipr->registration_number ?? '-' }}</dd>
                                    @if ($ipr->application_number)
                                        <span class="mx-1.5 text-slate-300 font-sans">&bull;</span>
                                        <span class="text-slate-500">Mohon: {{ $ipr->application_number }}</span>
                                    @endif
                                </div>
                            </dl>
                        </article>
                    @empty
                        <div class="p-8 text-center text-sm text-slate-400">
                            Tidak ada data Karya KI terverifikasi.
                        </div>
                    @endforelse
                </div>

                <!-- Desktop & Print Table (md+ / print) -->
                <div class="hidden md:block print:block overflow-x-auto">
                    <table class="w-full lg:table-fixed text-left text-sm text-slate-700">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200/80">
                            <tr>
                                <th scope="col" class="py-3 px-3 w-12 text-center">No</th>
                                <th scope="col" class="py-3 px-4 w-[29%]">Judul Ciptaan / Invensi</th>
                                <th scope="col" class="py-3 px-3 w-[13%]">Jenis KI</th>
                                <th scope="col" class="py-3 px-4 w-[21%]">Tim Pencipta / Inventor</th>
                                <th scope="col" class="py-3 px-3 w-[18%]">No. Pencatatan / DJKI</th>
                                <th scope="col" class="py-3 px-3 w-[15%] text-center">Status DJKI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($iprs as $index => $ipr)
                                @php
                                    $inventorNames = $ipr->inventors->pluck('inventor_name')->filter()->values();
                                    if ($inventorNames->isEmpty() && $ipr->user?->name) {
                                        $inventorNames = collect([$ipr->user->name]);
                                    }
                                    $isLongTitle = mb_strlen((string) $ipr->title) > 130;
                                    $hasManyInventors = $inventorNames->count() > 3;
                                    $previewInventors = $inventorNames->take(3)->implode(', ');
                                    $fullInventors = $inventorNames->implode(', ');
                                    $iprTypeLabel = $iprTypeLabels[$ipr->ipr_type] ?? ucwords(str_replace('_', ' ', (string) $ipr->ipr_type));
                                    $djkiLabel = $djkiStatusLabels[$ipr->djki_status] ?? ucfirst((string) $ipr->djki_status);
                                    $djkiStyle = $djkiStatusStyles[$ipr->djki_status] ?? 'bg-slate-100 text-slate-600 border-slate-200';
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition break-inside-avoid">
                                    <td class="py-3.5 px-3 text-center align-top text-slate-400 font-semibold tabular-nums">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="py-3.5 px-4 align-top" x-data="{ openTitle: false }">
                                        @if ($isLongTitle)
                                            <p class="font-semibold text-slate-900 leading-snug break-words"
                                                :class="{ 'line-clamp-3 print:line-clamp-none': !openTitle }">
                                                {{ $ipr->title }}
                                            </p>
                                            <button type="button" @click="openTitle = !openTitle"
                                                class="mt-1 text-xs font-semibold text-blue-600 hover:text-blue-800 cursor-pointer print:hidden"
                                                x-text="openTitle ? 'Ringkas' : 'Selengkapnya'"></button>
                                        @else
                                            <p class="font-semibold text-slate-900 leading-snug break-words">
                                                {{ $ipr->title }}
                                            </p>
                                        @endif
                                        <p class="text-xs text-slate-500 mt-1 break-words">
                                            Pemegang: {{ $ipr->rights_holder ?? '-' }}
                                        </p>
                                    </td>
                                    <td class="py-3.5 px-3 align-top">
                                        <span class="inline-block px-2 py-0.5 rounded-md text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 leading-tight">
                                            {{ $iprTypeLabel }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 align-top" x-data="{ openInventors: false }">
                                        @if ($hasManyInventors)
                                            <p class="text-slate-800 leading-snug break-words print:hidden" x-show="!openInventors">
                                                {{ $previewInventors }}
                                                <button type="button" @click="openInventors = true"
                                                    class="inline-flex items-center ml-1 px-1.5 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer">
                                                    +{{ $inventorNames->count() - 3 }} lainnya
                                                </button>
                                            </p>
                                            <p class="text-slate-800 leading-snug break-words hidden print:block" :class="openInventors ? '!block' : 'hidden print:block'">
                                                {{ $fullInventors }}
                                                <button type="button" @click="openInventors = false"
                                                    class="block mt-1 text-xs font-semibold text-blue-600 hover:text-blue-800 cursor-pointer print:hidden">
                                                    Ringkas
                                                </button>
                                            </p>
                                        @else
                                            <p class="text-slate-800 leading-snug break-words">{{ $fullInventors ?: '-' }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-3 align-top font-mono text-xs">
                                        <p class="font-bold text-emerald-700 break-all">{{ $ipr->registration_number ?? '-' }}</p>
                                        @if ($ipr->application_number)
                                            <p class="text-slate-500 mt-0.5 break-all">{{ $ipr->application_number }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-3 text-center align-top">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $djkiStyle }}">
                                            {{ $djkiLabel }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-sm text-slate-400">
                                        Tidak ada data Karya KI terverifikasi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        <!-- ========================================================= -->
        <!-- SECTION 3: PENGABDIAN KEPADA MASYARAKAT                   -->
        <!-- ========================================================= -->
        @if ($type === 'all' || $type === 'community_services')
            <section class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900 flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 shrink-0" aria-hidden="true"></span>
                        <span>Pengabdian kepada Masyarakat Terverifikasi</span>
                    </h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 shrink-0 tabular-nums">
                        {{ $communityServices->count() }} Data
                    </span>
                </div>

                <!-- Mobile Card List (< md) -->
                <div class="md:hidden print:hidden divide-y divide-slate-100">
                    @forelse ($communityServices as $index => $pkm)
                        @php
                            $memberNames = $pkm->members->pluck('member_name')->filter()->values();
                            if ($memberNames->isEmpty() && $pkm->user?->name) {
                                $memberNames = collect([$pkm->user->name]);
                            }
                        @endphp
                        <article class="p-4 space-y-2.5">
                            <div class="flex items-start justify-between gap-3">
                                <span class="text-xs font-bold text-slate-400 tabular-nums">#{{ $index + 1 }}</span>
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <span class="px-2 py-0.5 rounded-md text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                        {{ $pkm->scheme_label }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-md text-xs font-bold bg-slate-100 text-slate-700 tabular-nums">
                                        {{ $pkm->year }}
                                    </span>
                                </div>
                            </div>

                            <h3 class="text-sm font-bold text-slate-900 leading-snug break-words">{{ $pkm->title }}</h3>

                            <dl class="space-y-1.5 text-xs text-slate-600">
                                <div>
                                    <dt class="font-semibold text-slate-500 inline">Tim Pelaksana:</dt>
                                    <dd class="inline break-words text-slate-800">{{ $memberNames->implode(', ') ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="font-semibold text-slate-500 inline">Mitra / Lokasi:</dt>
                                    <dd class="inline break-words text-slate-800">
                                        {{ collect([$pkm->partner_name, $pkm->location])->filter()->implode(' • ') ?: '-' }}
                                    </dd>
                                </div>
                            </dl>
                        </article>
                    @empty
                        <div class="p-8 text-center text-sm text-slate-400">
                            Tidak ada data Pengabdian Masyarakat terverifikasi.
                        </div>
                    @endforelse
                </div>

                <!-- Desktop & Print Table (md+ / print) -->
                <div class="hidden md:block print:block overflow-x-auto">
                    <table class="w-full lg:table-fixed text-left text-sm text-slate-700">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200/80">
                            <tr>
                                <th scope="col" class="py-3 px-3 w-12 text-center">No</th>
                                <th scope="col" class="py-3 px-4 w-[31%]">Judul Kegiatan</th>
                                <th scope="col" class="py-3 px-3 w-[16%]">Skema</th>
                                <th scope="col" class="py-3 px-4 w-[21%]">Tim Pelaksana</th>
                                <th scope="col" class="py-3 px-4 w-[19%]">Mitra &amp; Lokasi</th>
                                <th scope="col" class="py-3 px-3 w-[9%] text-center">Tahun</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($communityServices as $index => $pkm)
                                @php
                                    $memberNames = $pkm->members->pluck('member_name')->filter()->values();
                                    if ($memberNames->isEmpty() && $pkm->user?->name) {
                                        $memberNames = collect([$pkm->user->name]);
                                    }
                                    $isLongTitle = mb_strlen((string) $pkm->title) > 130;
                                    $hasManyMembers = $memberNames->count() > 3;
                                    $previewMembers = $memberNames->take(3)->implode(', ');
                                    $fullMembers = $memberNames->implode(', ');
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition break-inside-avoid">
                                    <td class="py-3.5 px-3 text-center align-top text-slate-400 font-semibold tabular-nums">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="py-3.5 px-4 align-top" x-data="{ openTitle: false }">
                                        @if ($isLongTitle)
                                            <p class="font-semibold text-slate-900 leading-snug break-words"
                                                :class="{ 'line-clamp-3 print:line-clamp-none': !openTitle }">
                                                {{ $pkm->title }}
                                            </p>
                                            <button type="button" @click="openTitle = !openTitle"
                                                class="mt-1 text-xs font-semibold text-blue-600 hover:text-blue-800 cursor-pointer print:hidden"
                                                x-text="openTitle ? 'Ringkas' : 'Selengkapnya'"></button>
                                        @else
                                            <p class="font-semibold text-slate-900 leading-snug break-words">
                                                {{ $pkm->title }}
                                            </p>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-3 align-top">
                                        <span class="inline-block px-2 py-0.5 rounded-md text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 leading-snug break-words">
                                            {{ $pkm->scheme_label }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 align-top" x-data="{ openMembers: false }">
                                        @if ($hasManyMembers)
                                            <p class="text-slate-800 leading-snug break-words print:hidden" x-show="!openMembers">
                                                {{ $previewMembers }}
                                                <button type="button" @click="openMembers = true"
                                                    class="inline-flex items-center ml-1 px-1.5 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer">
                                                    +{{ $memberNames->count() - 3 }} lainnya
                                                </button>
                                            </p>
                                            <p class="text-slate-800 leading-snug break-words hidden print:block" :class="openMembers ? '!block' : 'hidden print:block'">
                                                {{ $fullMembers }}
                                                <button type="button" @click="openMembers = false"
                                                    class="block mt-1 text-xs font-semibold text-blue-600 hover:text-blue-800 cursor-pointer print:hidden">
                                                    Ringkas
                                                </button>
                                            </p>
                                        @else
                                            <p class="text-slate-800 leading-snug break-words">{{ $fullMembers ?: '-' }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 align-top">
                                        @if ($pkm->partner_name || $pkm->location)
                                            @if ($pkm->partner_name)
                                                <p class="font-medium text-slate-800 leading-snug break-words">{{ $pkm->partner_name }}</p>
                                            @endif
                                            @if ($pkm->location)
                                                <p class="text-xs text-slate-500 mt-0.5 leading-snug break-words">{{ $pkm->location }}</p>
                                            @endif
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-3 text-center align-top font-semibold text-slate-700 tabular-nums">
                                        {{ $pkm->year }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-sm text-slate-400">
                                        Tidak ada data Pengabdian Masyarakat terverifikasi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

    </div>
@endsection
