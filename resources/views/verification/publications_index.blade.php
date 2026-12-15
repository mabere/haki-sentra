@extends('layouts.app', ['title' => 'Validasi Publikasi', 'header' => 'Panel Verifikasi Publikasi Ilmiah'])

@section('content')
    @php
        $currentStatus = request('status', 'pending');
        $statusStyles = [
            'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
            'revision' => 'bg-rose-50 text-rose-700 border-rose-200',
            'rejected' => 'bg-slate-100 text-slate-700 border-slate-200',
        ];
        $statusNames = [
            'approved' => 'Disetujui',
            'pending' => 'Menunggu Review',
            'revision' => 'Perlu Revisi',
            'rejected' => 'Ditolak',
        ];
        $indexationLabels = [
            'scopus' => 'Scopus',
            'wos' => 'Web of Science',
            'sinta' => 'SINTA',
            'garuda' => 'Garuda',
            'google_scholar' => 'Google Scholar',
            'non_terindeks' => 'Non-Terindeks',
            'lainnya' => 'Lainnya',
        ];
    @endphp

    <div class="space-y-6">

        <!-- Header Title -->
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Antrean Verifikasi Publikasi Ilmiah</h1>
            <p class="text-sm text-slate-500 mt-0.5">Tinjau kelengkapan metadata, indeksasi, dan naskah publikasi dosen.</p>
        </div>

        <!-- Stats Filter Tabs -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <a href="{{ route('verification.publications.index', ['status' => 'pending']) }}"
                class="p-4 rounded-2xl border transition {{ $currentStatus === 'pending' ? 'bg-amber-500 text-white border-amber-600 shadow-sm shadow-amber-500/20' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <p class="text-xs font-bold opacity-90 uppercase tracking-wider">Menunggu Validasi</p>
                <p class="text-2xl font-extrabold mt-1 tabular-nums">{{ number_format($counts['pending']) }}</p>
            </a>

            <a href="{{ route('verification.publications.index', ['status' => 'revision']) }}"
                class="p-4 rounded-2xl border transition {{ $currentStatus === 'revision' ? 'bg-rose-600 text-white border-rose-700 shadow-sm shadow-rose-600/20' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <p class="text-xs font-bold opacity-90 uppercase tracking-wider">Perlu Revisi</p>
                <p class="text-2xl font-extrabold mt-1 tabular-nums">{{ number_format($counts['revision']) }}</p>
            </a>

            <a href="{{ route('verification.publications.index', ['status' => 'approved']) }}"
                class="p-4 rounded-2xl border transition {{ $currentStatus === 'approved' ? 'bg-emerald-600 text-white border-emerald-700 shadow-sm shadow-emerald-600/20' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <p class="text-xs font-bold opacity-90 uppercase tracking-wider">Telah Disetujui</p>
                <p class="text-2xl font-extrabold mt-1 tabular-nums">{{ number_format($counts['approved']) }}</p>
            </a>

            <a href="{{ route('verification.publications.index', ['status' => 'all']) }}"
                class="p-4 rounded-2xl border transition {{ $currentStatus === 'all' ? 'bg-slate-900 text-white border-slate-950 shadow-sm shadow-slate-900/20' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <p class="text-xs font-bold opacity-90 uppercase tracking-wider">Semua Berkas</p>
                <p class="text-2xl font-extrabold mt-1 tabular-nums">{{ number_format(array_sum($counts)) }}</p>
            </a>
        </div>

        <!-- Search Form -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
            <form method="GET" action="{{ route('verification.publications.index') }}" class="flex flex-col sm:flex-row gap-2.5">
                <input type="hidden" name="status" value="{{ $currentStatus }}">
                <label for="verif-pub-search" class="sr-only">Cari berkas publikasi</label>
                <div class="relative flex-1">
                    <input id="verif-pub-search" type="text" name="q" value="{{ request('q') }}"
                        placeholder="Cari dosen, judul, jurnal, atau DOI..."
                        class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="flex-1 sm:flex-none px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-semibold transition cursor-pointer">
                        Cari Berkas
                    </button>
                    @if (request()->filled('q'))
                        <a href="{{ route('verification.publications.index', ['status' => $currentStatus]) }}"
                            class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-semibold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Verification Queue List / Table -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <!-- Mobile Cards (< md) -->
            <div class="md:hidden divide-y divide-slate-100">
                @forelse ($publications as $index => $pub)
                    @php
                        $idxLabel = $indexationLabels[$pub->indexation] ?? ucwords(str_replace('_', ' ', (string) ($pub->indexation ?: 'Non-Terindeks')));
                    @endphp
                    <article class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-xs font-bold text-slate-400 tabular-nums">#{{ $publications->firstItem() + $index }}</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusStyles[$pub->verification_status] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                {{ $statusNames[$pub->verification_status] ?? $pub->verification_status }}
                            </span>
                        </div>

                        <h2 class="text-sm font-bold text-slate-900 leading-snug break-words">{{ $pub->title }}</h2>

                        <div class="text-xs text-slate-600 space-y-1">
                            <p class="font-semibold text-slate-800 break-words">
                                {{ $pub->user->lecturer ? $pub->user->lecturer->full_name : $pub->user->name }}
                                <span class="font-normal text-slate-500">({{ $pub->user->lecturer->department->name ?? '-' }})</span>
                            </p>
                            <p class="break-words">{{ $pub->journal_name }} &bull; {{ $pub->publication_year }}</p>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @if ($pub->quartile)
                                    <span class="px-2 py-0.5 rounded text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">Scopus {{ $pub->quartile }}</span>
                                @elseif ($pub->sinta_grade)
                                    <span class="px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">{{ $pub->sinta_grade }}</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-600">{{ $idxLabel }}</span>
                                @endif
                                @if ($pub->file_path)
                                    <a href="{{ route('verification.publications.file', [$pub, 'manuscript']) }}" target="_blank" rel="noopener noreferrer"
                                        class="px-2 py-0.5 rounded text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">PDF</a>
                                @endif
                            </div>
                            <a href="{{ route('verification.publications.review', $pub) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-xs shadow-2xs transition">
                                Telaah Berkas
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="p-10 text-center text-sm text-slate-400">
                        Tidak ada berkas publikasi dalam antrean ini.
                    </div>
                @endforelse
            </div>

            <!-- Desktop Table (md+) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full lg:table-fixed text-left text-sm text-slate-700">
                    <thead class="bg-slate-50 border-b border-slate-200/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="py-3 px-3 w-12 text-center">No</th>
                            <th scope="col" class="py-3 px-4 w-[21%]">Dosen Pengusul</th>
                            <th scope="col" class="py-3 px-4 w-[31%]">Judul Artikel &amp; Sumber</th>
                            <th scope="col" class="py-3 px-3 w-[12%]">Indeksasi</th>
                            <th scope="col" class="py-3 px-2 w-[8%] text-center">Naskah</th>
                            <th scope="col" class="py-3 px-3 w-[12%] text-center">Status</th>
                            <th scope="col" class="py-3 px-4 w-[12%] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($publications as $index => $pub)
                            @php
                                $isLongTitle = mb_strlen((string) $pub->title) > 120;
                                $idxLabel = $indexationLabels[$pub->indexation] ?? ucwords(str_replace('_', ' ', (string) ($pub->indexation ?: 'Non-Terindeks')));
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-3 text-center align-top text-slate-400 font-semibold tabular-nums">
                                    {{ $publications->firstItem() + $index }}
                                </td>

                                <td class="py-3.5 px-4 align-top">
                                    <p class="font-bold text-slate-900 leading-snug break-words">
                                        {{ $pub->user->lecturer ? $pub->user->lecturer->full_name : $pub->user->name }}
                                    </p>
                                    <p class="text-xs text-slate-500 font-mono mt-0.5">NIDN: {{ $pub->user->lecturer->nidn ?? '-' }}</p>
                                    <p class="text-xs text-slate-400 leading-snug break-words mt-0.5">{{ $pub->user->lecturer->department->name ?? '-' }}</p>
                                </td>

                                <td class="py-3.5 px-4 align-top" x-data="{ openTitle: false }">
                                    @if ($isLongTitle)
                                        <p class="font-semibold text-slate-900 leading-snug break-words"
                                            :class="{ 'line-clamp-2': !openTitle }">
                                            {{ $pub->title }}
                                        </p>
                                        <button type="button" @click="openTitle = !openTitle"
                                            class="mt-1 text-xs font-semibold text-blue-600 hover:text-blue-800 cursor-pointer"
                                            x-text="openTitle ? 'Ringkas' : 'Selengkapnya'"></button>
                                    @else
                                        <p class="font-semibold text-slate-900 leading-snug break-words">{{ $pub->title }}</p>
                                    @endif
                                    <p class="mt-1 text-xs text-slate-500 leading-snug break-words">
                                        {{ $pub->journal_name }} &bull; <span class="tabular-nums">{{ $pub->publication_year }}</span>
                                    </p>
                                </td>

                                <td class="py-3.5 px-3 align-top">
                                    @if ($pub->quartile)
                                        <span class="inline-block px-2 py-0.5 rounded text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            Scopus {{ $pub->quartile }}
                                        </span>
                                    @elseif ($pub->sinta_grade)
                                        <span class="inline-block px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            {{ $pub->sinta_grade }}
                                        </span>
                                    @else
                                        <span class="text-xs font-medium text-slate-600 break-words">{{ $idxLabel }}</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-2 text-center align-top">
                                    @if ($pub->file_path)
                                        <a href="{{ route('verification.publications.file', [$pub, 'manuscript']) }}" target="_blank" rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 transition">
                                            <span>PDF</span>
                                        </a>
                                    @else
                                        <span class="text-slate-400 italic">-</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-3 text-center align-top">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusStyles[$pub->verification_status] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                        {{ $statusNames[$pub->verification_status] ?? $pub->verification_status }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 text-right align-top">
                                    <a href="{{ route('verification.publications.review', $pub) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-xs shadow-2xs transition whitespace-nowrap">
                                        <span>Telaah</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-sm text-slate-400">
                                    Tidak ada berkas publikasi dalam antrean ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($publications->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $publications->links() }}
                </div>
            @endif
        </section>

    </div>
@endsection
