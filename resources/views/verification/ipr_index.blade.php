@extends('layouts.app', ['title' => 'Validasi KI', 'header' => 'Panel Verifikasi Hak Kekayaan Intelektual'])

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
    @endphp

    <div class="space-y-6">

        <!-- Header Title -->
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Antrian Verifikasi Karya KI</h1>
            <p class="text-sm text-slate-500 mt-0.5">Validasi usulan Hak Cipta, Paten, Merek, dan Desain Industri beserta sertifikat DJKI.</p>
        </div>

        <!-- Stats Filter Tabs -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <a href="{{ route('verification.ipr.index', ['status' => 'pending']) }}"
                class="p-4 rounded-2xl border transition {{ $currentStatus === 'pending' ? 'bg-amber-500 text-white border-amber-600 shadow-sm shadow-amber-500/20' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <p class="text-xs font-bold opacity-90 uppercase tracking-wider">Menunggu Validasi</p>
                <p class="text-2xl font-extrabold mt-1 tabular-nums">{{ number_format($counts['pending']) }}</p>
            </a>

            <a href="{{ route('verification.ipr.index', ['status' => 'revision']) }}"
                class="p-4 rounded-2xl border transition {{ $currentStatus === 'revision' ? 'bg-rose-600 text-white border-rose-700 shadow-sm shadow-rose-600/20' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <p class="text-xs font-bold opacity-90 uppercase tracking-wider">Perlu Revisi</p>
                <p class="text-2xl font-extrabold mt-1 tabular-nums">{{ number_format($counts['revision']) }}</p>
            </a>

            <a href="{{ route('verification.ipr.index', ['status' => 'approved']) }}"
                class="p-4 rounded-2xl border transition {{ $currentStatus === 'approved' ? 'bg-emerald-600 text-white border-emerald-700 shadow-sm shadow-emerald-600/20' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <p class="text-xs font-bold opacity-90 uppercase tracking-wider">Telah Disetujui</p>
                <p class="text-2xl font-extrabold mt-1 tabular-nums">{{ number_format($counts['approved']) }}</p>
            </a>

            <a href="{{ route('verification.ipr.index', ['status' => 'all']) }}"
                class="p-4 rounded-2xl border transition {{ $currentStatus === 'all' ? 'bg-slate-900 text-white border-slate-950 shadow-sm shadow-slate-900/20' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <p class="text-xs font-bold opacity-90 uppercase tracking-wider">Semua Berkas KI</p>
                <p class="text-2xl font-extrabold mt-1 tabular-nums">{{ number_format(array_sum($counts)) }}</p>
            </a>
        </div>

        <!-- Search Form -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
            <form method="GET" action="{{ route('verification.ipr.index') }}" class="flex flex-col sm:flex-row gap-2.5">
                <input type="hidden" name="status" value="{{ $currentStatus }}">
                <label for="verif-ipr-search" class="sr-only">Cari berkas KI</label>
                <div class="relative flex-1">
                    <input id="verif-ipr-search" type="text" name="q" value="{{ request('q') }}"
                        placeholder="Cari dosen, judul, atau nomor KI..."
                        class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="flex-1 sm:flex-none px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-semibold transition cursor-pointer">
                        Cari Berkas KI
                    </button>
                    @if (request()->filled('q'))
                        <a href="{{ route('verification.ipr.index', ['status' => $currentStatus]) }}"
                            class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-semibold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Verification List / Table -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <!-- Mobile Cards (< md) -->
            <div class="md:hidden divide-y divide-slate-100">
                @forelse ($iprs as $index => $ipr)
                    @php
                        $iprTypeLabel = $iprTypeLabels[$ipr->ipr_type] ?? ucwords(str_replace('_', ' ', (string) $ipr->ipr_type));
                        $djkiLabel = $djkiStatusLabels[$ipr->djki_status] ?? ucfirst((string) $ipr->djki_status);
                        $djkiStyle = $djkiStatusStyles[$ipr->djki_status] ?? 'bg-slate-100 text-slate-600 border-slate-200';
                    @endphp
                    <article class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-xs font-bold text-slate-400 tabular-nums">#{{ $iprs->firstItem() + $index }}</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusStyles[$ipr->verification_status] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                {{ $statusNames[$ipr->verification_status] ?? $ipr->verification_status }}
                            </span>
                        </div>

                        <h2 class="text-sm font-bold text-slate-900 leading-snug break-words">{{ $ipr->title }}</h2>

                        <div class="text-xs text-slate-600 space-y-1">
                            <p class="font-semibold text-slate-800 break-words">
                                {{ $ipr->user->lecturer ? $ipr->user->lecturer->full_name : $ipr->user->name }}
                            </p>
                            <p class="break-words">Pemegang: {{ $ipr->rights_holder ?? '-' }}</p>
                            @if ($ipr->application_number)
                                <p class="font-mono text-slate-700 break-all">No: {{ $ipr->application_number }}</p>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">{{ $iprTypeLabel }}</span>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold border {{ $djkiStyle }}">{{ $djkiLabel }}</span>
                                @if ($ipr->certificate_file)
                                    <a href="{{ route('verification.ipr.file', [$ipr, 'certificate']) }}" target="_blank" rel="noopener noreferrer"
                                        class="px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">PDF</a>
                                @endif
                            </div>
                            <a href="{{ route('verification.ipr.review', $ipr) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-xs shadow-2xs transition">
                                Telaah KI
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="p-10 text-center text-sm text-slate-400">
                        Tidak ada berkas KI dalam antrean ini.
                    </div>
                @endforelse
            </div>

            <!-- Desktop Table (md+) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full lg:table-fixed text-left text-sm text-slate-700">
                    <thead class="bg-slate-50 border-b border-slate-200/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="py-3 px-3 w-12 text-center">No</th>
                            <th scope="col" class="py-3 px-4 w-[19%]">Dosen / Pemohon</th>
                            <th scope="col" class="py-3 px-4 w-[28%]">Judul Ciptaan / Invensi</th>
                            <th scope="col" class="py-3 px-3 w-[11%]">Jenis KI</th>
                            <th scope="col" class="py-3 px-2 w-[10%] text-center">DJKI</th>
                            <th scope="col" class="py-3 px-2 w-[7%] text-center">Berkas</th>
                            <th scope="col" class="py-3 px-3 w-[11%] text-center">Status</th>
                            <th scope="col" class="py-3 px-4 w-[10%] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($iprs as $index => $ipr)
                            @php
                                $isLongTitle = mb_strlen((string) $ipr->title) > 120;
                                $iprTypeLabel = $iprTypeLabels[$ipr->ipr_type] ?? ucwords(str_replace('_', ' ', (string) $ipr->ipr_type));
                                $djkiLabel = $djkiStatusLabels[$ipr->djki_status] ?? ucfirst((string) $ipr->djki_status);
                                $djkiStyle = $djkiStatusStyles[$ipr->djki_status] ?? 'bg-slate-100 text-slate-600 border-slate-200';
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-3 text-center align-top text-slate-400 font-semibold tabular-nums">
                                    {{ $iprs->firstItem() + $index }}
                                </td>

                                <td class="py-3.5 px-4 align-top">
                                    <p class="font-bold text-slate-900 leading-snug break-words">
                                        {{ $ipr->user->lecturer ? $ipr->user->lecturer->full_name : $ipr->user->name }}
                                    </p>
                                    @if ($ipr->user->lecturer)
                                        <p class="text-xs text-slate-500 font-mono mt-0.5">NIDN: {{ $ipr->user->lecturer->nidn ?? '-' }}</p>
                                    @else
                                        <span class="inline-block mt-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                                            Pemohon Publik
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 align-top" x-data="{ openTitle: false }">
                                    @if ($isLongTitle)
                                        <p class="font-semibold text-slate-900 leading-snug break-words"
                                            :class="{ 'line-clamp-2': !openTitle }">
                                            {{ $ipr->title }}
                                        </p>
                                        <button type="button" @click="openTitle = !openTitle"
                                            class="mt-1 text-xs font-semibold text-blue-600 hover:text-blue-800 cursor-pointer"
                                            x-text="openTitle ? 'Ringkas' : 'Selengkapnya'"></button>
                                    @else
                                        <p class="font-semibold text-slate-900 leading-snug break-words">{{ $ipr->title }}</p>
                                    @endif
                                    <p class="text-xs text-slate-500 mt-1 break-words">
                                        @if ($ipr->application_number)
                                            <span class="font-mono text-slate-700 font-semibold break-all">{{ $ipr->application_number }}</span>
                                            &bull;
                                        @endif
                                        Pemegang: {{ $ipr->rights_holder ?? '-' }}
                                    </p>
                                </td>

                                <td class="py-3.5 px-3 align-top">
                                    <span class="inline-block px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 leading-tight">
                                        {{ $iprTypeLabel }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-2 text-center align-top">
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-bold border {{ $djkiStyle }}">
                                        {{ $djkiLabel }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-2 text-center align-top">
                                    @if ($ipr->certificate_file)
                                        <a href="{{ route('verification.ipr.file', [$ipr, 'certificate']) }}" target="_blank" rel="noopener noreferrer"
                                            class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition">
                                            PDF
                                        </a>
                                    @else
                                        <span class="text-slate-400 italic">-</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-3 text-center align-top">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusStyles[$ipr->verification_status] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                        {{ $statusNames[$ipr->verification_status] ?? $ipr->verification_status }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 text-right align-top">
                                    <a href="{{ route('verification.ipr.review', $ipr) }}"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-xs shadow-2xs transition whitespace-nowrap">
                                        <span>Telaah</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center text-sm text-slate-400">
                                    Tidak ada berkas KI dalam antrean ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($iprs->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $iprs->links() }}
                </div>
            @endif
        </section>

    </div>
@endsection
