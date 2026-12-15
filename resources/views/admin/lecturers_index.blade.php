@extends('layouts.app', ['title' => 'Data Dosen', 'header' => 'Data Dosen & Manajemen Akun'])

@section('content')
    <div class="space-y-6" x-data="{
        createModalOpen: false,
        editModalOpen: false,
        editData: {
            id: null,
            name: '',
            email: '',
            nidn: '',
            nip: '',
            department_id: '',
            front_title: '',
            back_title: '',
            academic_rank: 'Tenaga Pengajar',
            phone: '',
            sinta_id: '',
            scopus_id: '',
            google_scholar_id: '',
            orcid_id: ''
        },
        openEdit(lecturer) {
            this.editData = {
                id: lecturer.id,
                name: lecturer.user ? lecturer.user.name : '',
                email: lecturer.user ? lecturer.user.email : '',
                nidn: lecturer.nidn || '',
                nip: lecturer.nip || '',
                department_id: lecturer.department_id || '',
                front_title: lecturer.front_title || '',
                back_title: lecturer.back_title || '',
                academic_rank: lecturer.academic_rank || 'Tenaga Pengajar',
                phone: lecturer.phone || '',
                sinta_id: lecturer.sinta_id || '',
                scopus_id: lecturer.scopus_id || '',
                google_scholar_id: lecturer.google_scholar_id || '',
                orcid_id: lecturer.orcid_id || ''
            };
            this.editModalOpen = true;
        }
    }">

        <!-- Top Action & Title Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Data Dosen & Manajemen Akun</h1>
            </div>

            <div class="flex items-center gap-2.5">
                <form method="POST" action="{{ route('admin.lecturers.sync-all') }}" onsubmit="return confirm('Jalankan proses pemutakhiran dan sinkronisasi skor SINTA & Google Scholar untuk seluruh dosen?')">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow-xs transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Sinkronkan Semua Data Dosen</span>
                    </button>
                </form>

                <button type="button" @click="createModalOpen = true"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-md shadow-indigo-600/30 transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    <span>Tambah Dosen Baru</span>
                </button>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Total Dosen Terdata</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $stats['total_lecturers'] }}</p>
                </div>
                <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Akun Dosen Aktif</p>
                    <p class="text-2xl font-extrabold text-emerald-600 mt-0.5">{{ $stats['active_accounts'] }}</p>
                </div>
                <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Lektor Kepala & Guru Besar</p>
                    <p class="text-2xl font-extrabold text-purple-600 mt-0.5">{{ $stats['lektor_kepala'] }}</p>
                </div>
                <div class="h-10 w-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Search & Filter Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <form method="GET" action="{{ route('admin.lecturers.index') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <input type="text" name="q" value="{{ request('q') }}"
                        placeholder="Cari nama dosen, NIDN, NIP, atau email..."
                        class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <div class="w-full sm:w-60">
                    <select name="department_id"
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500">
                        <option value="all">Semua Program Studi</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}"
                                {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }} ({{ $dept->faculty->code ?? '' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit"
                    class="px-5 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-semibold transition shrink-0 cursor-pointer">
                    Filter Data
                </button>
                @if (request()->hasAny(['q', 'department_id']))
                    <a href="{{ route('admin.lecturers.index') }}"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm font-semibold flex items-center justify-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Lecturers List / Table Card -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <!-- Mobile Cards (< md) -->
            <div class="md:hidden divide-y divide-slate-100">
                @forelse ($lecturers as $index => $lec)
                    @php
                        $lecPayload = [
                            'id' => $lec->id,
                            'user' => [
                                'name' => $lec->user?->name ?? '',
                                'email' => $lec->user?->email ?? '',
                            ],
                            'nidn' => $lec->nidn,
                            'nip' => $lec->nip,
                            'department_id' => $lec->department_id,
                            'front_title' => $lec->front_title,
                            'back_title' => $lec->back_title,
                            'academic_rank' => $lec->academic_rank,
                            'phone' => $lec->phone,
                            'sinta_id' => $lec->sinta_id,
                            'scopus_id' => $lec->scopus_id,
                            'google_scholar_id' => $lec->google_scholar_id,
                            'orcid_id' => $lec->orcid_id,
                        ];
                    @endphp
                    <article class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-start gap-2.5 min-w-0">
                                <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 font-bold flex items-center justify-center text-xs shrink-0 overflow-hidden border border-slate-200">
                                    @if ($lec->user && $lec->user->photo_url)
                                        <img src="{{ $lec->user->photo_url }}" alt="{{ $lec->full_name }}" class="w-full h-full object-cover">
                                    @else
                                        {{ $lec->user ? $lec->user->initials() : 'DS' }}
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 text-sm leading-snug break-words">{{ $lec->full_name }}</p>
                                    <p class="text-xs text-slate-500 break-all">{{ $lec->user->email ?? '-' }}</p>
                                </div>
                            </div>
                            @if ($lec->user && $lec->user->is_active)
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">Aktif</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 shrink-0">Nonaktif</span>
                            @endif
                        </div>

                        <div class="text-xs text-slate-600 space-y-1">
                            <p class="font-mono">NIDN: <strong class="text-slate-800">{{ $lec->nidn ?? '-' }}</strong> &bull; NIP: {{ $lec->nip ?? '-' }}</p>
                            <p class="break-words">{{ $lec->department->name ?? '-' }} ({{ $lec->department->faculty->name ?? '-' }})</p>
                            <p>Jabatan: <span class="font-semibold text-slate-800">{{ $lec->academic_rank ?? 'Tenaga Pengajar' }}</span></p>
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5 text-xs font-mono">
                            @if ($lec->sinta_id)
                                <a href="{{ $lec->sinta_url }}" target="_blank" rel="noopener noreferrer"
                                    class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 font-semibold">
                                    @if (($lec->sinta_score_overall ?? 0) > 0 || ($lec->sinta_score_3year ?? 0) > 0)
                                        SINTA: {{ number_format($lec->sinta_score_overall ?? 0) }} (3Yr: {{ number_format($lec->sinta_score_3year ?? 0) }})
                                    @else
                                        SINTA: {{ $lec->sinta_id }}
                                    @endif
                                </a>
                            @endif
                            @if ($lec->google_scholar_id)
                                <a href="{{ $lec->scholar_url }}" target="_blank" rel="noopener noreferrer"
                                    class="px-2 py-0.5 rounded bg-blue-50 text-blue-800 border border-blue-200 font-semibold">
                                    Scholar: {{ $lec->google_scholar_citations ? number_format($lec->google_scholar_citations) : 'ID' }}
                                </a>
                            @endif
                            @if ($lec->scopus_id)
                                <a href="{{ $lec->scopus_url }}" target="_blank" rel="noopener noreferrer"
                                    class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 border border-amber-200 font-semibold">Scopus</a>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-1.5 pt-1">
                            <form method="POST" action="{{ route('admin.lecturers.sync-academic', $lec) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-semibold text-xs cursor-pointer">Sync</button>
                            </form>
                            <button type="button" @click='openEdit(@json($lecPayload))' class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 font-semibold text-xs cursor-pointer">Edit</button>
                            <form method="POST" action="{{ route('admin.lecturers.toggle-status', $lec) }}"
                                data-action="{{ $lec->user && $lec->user->is_active ? 'menonaktifkan' : 'mengaktifkan kembali' }}"
                                data-name="{{ $lec->user?->name ?? $lec->full_name }}"
                                onsubmit="return confirm('Yakin ingin ' + this.dataset.action + ' akun ' + this.dataset.name + '?');"
                                class="inline">
                                @csrf
                                <button type="submit" class="px-2.5 py-1 rounded-lg {{ $lec->user && $lec->user->is_active ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-700' }} font-semibold text-xs cursor-pointer">
                                    {{ $lec->user && $lec->user->is_active ? 'Suspend' : 'Aktifkan' }}
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="p-10 text-center text-sm text-slate-400">
                        Tidak ada data dosen yang sesuai pencarian.
                    </div>
                @endforelse
            </div>

            <!-- Desktop Table (md+) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full lg:table-fixed text-left text-sm text-slate-700">
                    <thead class="bg-slate-50 border-b border-slate-200/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="py-3 px-2 w-10 text-center">No</th>
                            <th scope="col" class="py-3 px-3 w-[23%]">Nama Lengkap &amp; Email</th>
                            <th scope="col" class="py-3 px-3 w-[13%]">NIDN / NIP</th>
                            <th scope="col" class="py-3 px-3 w-[16%]">Unit &amp; Jabatan</th>
                            <th scope="col" class="py-3 px-3 w-[20%] text-center">Profil Sitasi</th>
                            <th scope="col" class="py-3 px-2 w-[8%] text-center">Status</th>
                            <th scope="col" class="py-3 px-3 w-[16%] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($lecturers as $index => $lec)
                            @php
                                $lecPayload = [
                                    'id' => $lec->id,
                                    'user' => [
                                        'name' => $lec->user?->name ?? '',
                                        'email' => $lec->user?->email ?? '',
                                    ],
                                    'nidn' => $lec->nidn,
                                    'nip' => $lec->nip,
                                    'department_id' => $lec->department_id,
                                    'front_title' => $lec->front_title,
                                    'back_title' => $lec->back_title,
                                    'academic_rank' => $lec->academic_rank,
                                    'phone' => $lec->phone,
                                    'sinta_id' => $lec->sinta_id,
                                    'scopus_id' => $lec->scopus_id,
                                    'google_scholar_id' => $lec->google_scholar_id,
                                    'orcid_id' => $lec->orcid_id,
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-2 text-center align-top text-slate-400 font-semibold tabular-nums">
                                    {{ $lecturers->firstItem() + $index }}
                                </td>

                                <td class="py-3.5 px-3 align-top">
                                    <div class="flex items-start gap-2.5 min-w-0">
                                        <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-700 font-bold flex items-center justify-center text-xs shrink-0 overflow-hidden border border-slate-200 mt-0.5">
                                            @if ($lec->user && $lec->user->photo_url)
                                                <img src="{{ $lec->user->photo_url }}" alt="{{ $lec->full_name }}" class="w-full h-full object-cover">
                                            @else
                                                {{ $lec->user ? $lec->user->initials() : 'DS' }}
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-900 leading-snug break-words">{{ $lec->full_name }}</p>
                                            <p class="text-xs text-slate-500 break-all mt-0.5">{{ $lec->user->email ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3.5 px-3 align-top font-mono text-xs space-y-0.5">
                                    <p class="font-bold text-slate-800 break-all">{{ $lec->nidn ?? '-' }}</p>
                                    <p class="text-slate-400 break-all">{{ $lec->nip ? 'NIP: ' . $lec->nip : '-' }}</p>
                                </td>

                                <td class="py-3.5 px-3 align-top">
                                    <p class="font-semibold text-slate-900 leading-snug break-words text-xs">{{ $lec->department->name ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-500 leading-snug break-words mt-0.5">{{ $lec->department->faculty->name ?? '-' }}</p>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $lec->academic_rank ?? 'Tenaga Pengajar' }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-3 text-center align-top">
                                    <div class="flex flex-wrap justify-center gap-1 font-mono text-[11px]">
                                        @if ($lec->sinta_id)
                                            <a href="{{ $lec->sinta_url }}" target="_blank" rel="noopener noreferrer"
                                                class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 font-semibold hover:bg-emerald-100 transition"
                                                title="SINTA ID: {{ $lec->sinta_id }} (Overall: {{ number_format($lec->sinta_score_overall ?? 0) }}, 3Yr: {{ number_format($lec->sinta_score_3year ?? 0) }})">
                                                @if (($lec->sinta_score_overall ?? 0) > 0 || ($lec->sinta_score_3year ?? 0) > 0)
                                                    SINTA: {{ number_format($lec->sinta_score_overall ?? 0) }} <span class="text-emerald-600/80">(3Yr: {{ number_format($lec->sinta_score_3year ?? 0) }})</span>
                                                @else
                                                    SINTA: {{ $lec->sinta_id }}
                                                @endif
                                            </a>
                                        @endif
                                        @if ($lec->google_scholar_id)
                                            <a href="{{ $lec->scholar_url }}" target="_blank" rel="noopener noreferrer"
                                                class="px-2 py-0.5 rounded bg-blue-50 text-blue-800 border border-blue-200 font-semibold hover:bg-blue-100 transition"
                                                title="Google Scholar: {{ $lec->google_scholar_citations }} sitasi, h-index {{ $lec->google_scholar_h_index }}">
                                                Scholar: {{ $lec->google_scholar_citations ? number_format($lec->google_scholar_citations) : 'ID' }}
                                            </a>
                                        @endif
                                        @if ($lec->scopus_id)
                                            <a href="{{ $lec->scopus_url }}" target="_blank" rel="noopener noreferrer"
                                                class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 border border-amber-200 font-semibold hover:bg-amber-100 transition"
                                                title="Scopus Author ID: {{ $lec->scopus_id }}">
                                                Scopus
                                            </a>
                                        @endif
                                        @if (!$lec->sinta_id && !$lec->scopus_id && !$lec->google_scholar_id)
                                            <span class="text-slate-400 italic font-sans">-</span>
                                        @endif
                                    </div>
                                    @if ($lec->last_synced_at)
                                        <p class="text-[10px] text-slate-400 mt-1 tabular-nums">Sync: {{ $lec->last_synced_at->format('d/m/y') }}</p>
                                    @endif
                                </td>

                                <td class="py-3.5 px-2 text-center align-top">
                                    @if ($lec->user && $lec->user->is_active)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-3 text-right align-top">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-1">
                                        <form method="POST" action="{{ route('admin.lecturers.sync-academic', $lec) }}" class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold text-xs transition cursor-pointer inline-flex items-center gap-1"
                                                title="Sinkronkan SINTA & Scholar dosen ini">
                                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                                <span>Sync</span>
                                            </button>
                                        </form>

                                        <button type="button" @click='openEdit(@json($lecPayload))'
                                            class="px-2 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 font-semibold text-xs transition cursor-pointer">
                                            Edit
                                        </button>

                                        <form method="POST" action="{{ route('admin.lecturers.toggle-status', $lec) }}"
                                            data-action="{{ $lec->user && $lec->user->is_active ? 'menonaktifkan' : 'mengaktifkan kembali' }}"
                                            data-name="{{ $lec->user?->name ?? $lec->full_name }}"
                                            onsubmit="return confirm('Yakin ingin ' + this.dataset.action + ' akun ' + this.dataset.name + '?');"
                                            class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="px-2 py-1 rounded-lg {{ $lec->user && $lec->user->is_active ? 'bg-rose-50 text-rose-700 hover:bg-rose-100' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} font-semibold text-xs transition cursor-pointer"
                                                title="{{ $lec->user && $lec->user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                                {{ $lec->user && $lec->user->is_active ? 'Suspend' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-sm text-slate-400">
                                    Tidak ada data dosen yang sesuai pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($lecturers->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $lecturers->links() }}
                </div>
            @endif
        </section>

        <!-- MODAL TAMBAH DOSEN BARU -->
        <div x-show="createModalOpen" x-cloak role="dialog" aria-modal="true" @keydown.escape.window="createModalOpen = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4"
            style="display: none;">
            <div class="bg-white rounded-2xl border border-slate-200 max-w-xl w-full p-6 sm:p-7 shadow-2xl space-y-5 max-h-[90vh] overflow-y-auto"
                @click.outside="createModalOpen = false">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
                    <h3 class="text-sm font-bold text-slate-900">Tambah Dosen &amp; Akun Pengguna Baru</h3>
                    <button type="button" @click="createModalOpen = false" aria-label="Tutup modal"
                        class="text-slate-400 hover:text-slate-600 text-lg cursor-pointer">&times;</button>
                </div>

                <form method="POST" action="{{ route('admin.lecturers.store') }}" class="space-y-4 text-sm">
                    @csrf
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">Nama Lengkap (Tanpa Gelar) *</label>
                        <input type="text" name="name" required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm block font-semibold text-slate-700 mb-1.5">Gelar Depan</label>
                            <input type="text" name="front_title" placeholder="Dr., Prof."
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                        <div>
                            <label class="text-sm block font-semibold text-slate-700 mb-1.5">Gelar Belakang</label>
                            <input type="text" name="back_title" placeholder="M.Kom., Ph.D."
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm block font-semibold text-slate-700 mb-1.5">NIDN *</label>
                            <input type="text" name="nidn" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-mono text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                        <div>
                            <label class="text-sm block font-semibold text-slate-700 mb-1.5">NIP</label>
                            <input type="text" name="nip"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-mono text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm block font-semibold text-slate-700 mb-1.5">Program Studi *</label>
                            <select name="department_id" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                                @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}
                                        ({{ $dept->faculty->code ?? '' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-sm block font-semibold text-slate-700 mb-1.5">Jabatan Akademik *</label>
                            <select name="academic_rank"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                                <option value="Tenaga Pengajar">Tenaga Pengajar</option>
                                <option value="Asisten Ahli">Asisten Ahli</option>
                                <option value="Lektor">Lektor</option>
                                <option value="Lektor Kepala">Lektor Kepala</option>
                                <option value="Guru Besar">Guru Besar</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm block font-semibold text-slate-700 mb-1.5">Email *</label>
                            <input type="email" name="email" required placeholder="dosen@kampus.ac.id"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                        <div>
                            <label class="text-sm block font-semibold text-slate-700 mb-1.5">Password awal (minimal 12 karakter)</label>
                            <input type="password" name="password" required minlength="12" maxlength="128" autocomplete="new-password"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm block font-semibold text-slate-700 mb-1.5">SINTA ID</label>
                            <input type="text" name="sinta_id"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-mono text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                        <div>
                            <label class="text-sm block font-semibold text-slate-700 mb-1.5">Scopus Author ID</label>
                            <input type="text" name="scopus_id"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-mono text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm block font-semibold text-slate-700 mb-1.5">Google Scholar ID</label>
                            <input type="text" name="google_scholar_id"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-mono text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                        <div>
                            <label class="text-sm block font-semibold text-slate-700 mb-1.5">ORCID ID</label>
                            <input type="text" name="orcid_id" placeholder="0000-0002-1234-5678"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-mono text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                    </div>

                    <div>
                        <label class="text-sm block font-semibold text-slate-700 mb-1.5">Nomor WhatsApp / HP</label>
                        <input type="text" name="phone"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" @click="createModalOpen = false"
                            class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition cursor-pointer">Batal</button>
                        <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold shadow-md shadow-indigo-600/30 transition cursor-pointer">Simpan
                            Dosen Baru</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL EDIT DOSEN -->
        <div x-show="editModalOpen" x-cloak role="dialog" aria-modal="true" @keydown.escape.window="editModalOpen = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4"
            style="display: none;">
            <div class="bg-white rounded-2xl border border-slate-200 max-w-xl w-full p-6 sm:p-7 shadow-2xl space-y-5 max-h-[90vh] overflow-y-auto"
                @click.outside="editModalOpen = false">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
                    <h3 class="text-sm font-bold text-slate-900">Perbarui Data Dosen</h3>
                    <button type="button" @click="editModalOpen = false" aria-label="Tutup modal"
                        class="text-slate-400 hover:text-slate-600 text-lg cursor-pointer">&times;</button>
                </div>

                <form method="POST" :action="`{{ url('admin/dosen') }}/${editData.id}`" class="space-y-4 text-sm">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">Nama Lengkap (Tanpa Gelar) *</label>
                        <input type="text" name="name" x-model="editData.name" required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">Gelar Depan</label>
                            <input type="text" name="front_title" x-model="editData.front_title"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">Gelar Belakang</label>
                            <input type="text" name="back_title" x-model="editData.back_title"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">NIDN *</label>
                            <input type="text" name="nidn" x-model="editData.nidn" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-mono text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">NIP</label>
                            <input type="text" name="nip" x-model="editData.nip"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-mono text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">Program Studi *</label>
                            <select name="department_id" x-model="editData.department_id" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                                @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}
                                        ({{ $dept->faculty->code ?? '' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">Jabatan Akademik *</label>
                            <select name="academic_rank" x-model="editData.academic_rank"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                                <option value="Tenaga Pengajar">Tenaga Pengajar</option>
                                <option value="Asisten Ahli">Asisten Ahli</option>
                                <option value="Lektor">Lektor</option>
                                <option value="Lektor Kepala">Lektor Kepala</option>
                                <option value="Guru Besar">Guru Besar</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">Email Akun *</label>
                            <input type="email" name="email" x-model="editData.email" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">Reset Password (Kosongkan jika tidak
                                ganti)</label>
                            <input type="password" name="password" minlength="12" maxlength="128" autocomplete="new-password" placeholder="Minimal 12 karakter"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">SINTA ID</label>
                            <input type="text" name="sinta_id" x-model="editData.sinta_id"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-mono text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">Scopus Author ID</label>
                            <input type="text" name="scopus_id" x-model="editData.scopus_id"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-mono text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">Google Scholar ID</label>
                            <input type="text" name="google_scholar_id" x-model="editData.google_scholar_id"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-mono text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">ORCID ID</label>
                            <input type="text" name="orcid_id" x-model="editData.orcid_id"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-mono text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">Nomor WhatsApp / HP</label>
                        <input type="text" name="phone" x-model="editData.phone"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" @click="editModalOpen = false"
                            class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition cursor-pointer">Batal</button>
                        <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold shadow-md shadow-indigo-600/30 transition cursor-pointer">Simpan
                            Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
