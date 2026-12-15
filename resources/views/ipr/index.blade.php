@extends('layouts.app', ['title' => 'Karya KI', 'header' => 'Manajemen Kekayaan Intelektual (KI)'])

@section('content')
    @php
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
        $vStyles = [
            'approved' => 'text-emerald-700 font-semibold',
            'pending' => 'text-amber-700 font-medium',
            'revision' => 'text-rose-700 font-semibold',
            'rejected' => 'text-slate-500',
        ];
        $vLabels = [
            'approved' => 'Disetujui',
            'pending' => 'Menunggu Validasi',
            'revision' => 'Perlu Revisi',
            'rejected' => 'Ditolak',
        ];
    @endphp

    <div class="space-y-6">

        <!-- Top Action & Title Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Daftar Kekayaan Intelektual (KI)</h1>
                <p class="text-sm text-slate-500 mt-0.5">Kelola pendaftaran Hak Cipta, Paten, Merek, dan Desain Industri beserta sertifikat DJKI.</p>
            </div>

            <a href="{{ route('dosen.ipr.create') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm shadow-sm shadow-emerald-600/20 transition duration-150 shrink-0">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Daftarkan Karya KI Baru</span>
            </a>
        </div>

        <!-- Filter Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-2xs">
            <form method="GET" action="{{ route('dosen.ipr.index') }}"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 items-end">

                <div class="lg:col-span-2">
                    <label for="ipr-search" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">
                        Cari Judul / Nomor KI
                    </label>
                    <div class="relative">
                        <input id="ipr-search" type="text" name="q" value="{{ request('q') }}"
                            placeholder="Judul, no. permohonan, atau sertifikat..."
                            class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <div>
                    <label for="ipr-type" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Jenis KI</label>
                    <select id="ipr-type" name="type"
                        class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition">
                        <option value="all">Semua Jenis</option>
                        <option value="hak_cipta" {{ request('type') === 'hak_cipta' ? 'selected' : '' }}>Hak Cipta</option>
                        <option value="paten" {{ request('type') === 'paten' ? 'selected' : '' }}>Paten Biasa</option>
                        <option value="paten_sederhana" {{ request('type') === 'paten_sederhana' ? 'selected' : '' }}>Paten Sederhana</option>
                        <option value="merek" {{ request('type') === 'merek' ? 'selected' : '' }}>Merek Dagang</option>
                        <option value="desain_industri" {{ request('type') === 'desain_industri' ? 'selected' : '' }}>Desain Industri</option>
                    </select>
                </div>

                <div>
                    <label for="ipr-djki-status" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Status DJKI</label>
                    <select id="ipr-djki-status" name="djki_status"
                        class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition">
                        <option value="all">Semua Status DJKI</option>
                        <option value="draft" {{ request('djki_status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="diajukan" {{ request('djki_status') === 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                        <option value="pemeriksaan" {{ request('djki_status') === 'pemeriksaan' ? 'selected' : '' }}>Dalam Pemeriksaan</option>
                        <option value="granted" {{ request('djki_status') === 'granted' ? 'selected' : '' }}>Diberi / Granted</option>
                        <option value="ditolak" {{ request('djki_status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="flex-1 py-2.5 px-3 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-semibold shadow-2xs transition cursor-pointer">
                        Filter
                    </button>
                    @if (request()->anyFilled(['q', 'type', 'djki_status', 'verification_status']))
                        <a href="{{ route('dosen.ipr.index') }}"
                            class="py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-semibold transition"
                            title="Reset filter">
                            Reset
                        </a>
                    @endif
                </div>

            </form>
        </div>

        <!-- IPR List -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">

            <!-- Mobile Cards (< md) -->
            <div class="md:hidden divide-y divide-slate-100">
                @forelse ($iprs as $index => $ipr)
                    @php
                        $typeLabel = $iprTypeLabels[$ipr->ipr_type] ?? ucwords(str_replace('_', ' ', (string) $ipr->ipr_type));
                        $djkiLabel = $djkiStatusLabels[$ipr->djki_status] ?? ucfirst((string) $ipr->djki_status);
                        $djkiStyle = $djkiStatusStyles[$ipr->djki_status] ?? 'bg-slate-100 text-slate-600 border-slate-200';
                    @endphp
                    <article class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-xs font-bold text-slate-400 tabular-nums">#{{ $iprs->firstItem() + $index }}</span>
                            <div class="flex flex-wrap items-center justify-end gap-1.5">
                                <span class="px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">{{ $typeLabel }}</span>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold border {{ $djkiStyle }}">{{ $djkiLabel }}</span>
                            </div>
                        </div>

                        <h2 class="text-sm font-bold text-slate-900 leading-snug break-words">
                            <a href="{{ route('dosen.ipr.show', $ipr) }}" class="hover:text-emerald-600">{{ $ipr->title }}</a>
                        </h2>

                        <div class="text-xs text-slate-600 space-y-1">
                            <p class="break-words">Pemegang: <strong class="text-slate-800">{{ $ipr->rights_holder ?? '-' }}</strong></p>
                            <p class="break-words">Inventor: {{ $ipr->inventors->pluck('inventor_name')->implode(', ') ?: '-' }}</p>
                            @if ($ipr->registration_number || $ipr->application_number)
                                <p class="font-mono break-all text-slate-700">
                                    {{ $ipr->registration_number ? 'Reg: ' . $ipr->registration_number : 'Mohon: ' . $ipr->application_number }}
                                </p>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                            <span class="text-xs {{ $vStyles[$ipr->verification_status] ?? 'text-slate-500' }}">
                                {{ $vLabels[$ipr->verification_status] ?? $ipr->verification_status }}
                            </span>
                            <div class="flex items-center gap-1.5">
                                @if ($ipr->certificate_file)
                                    <a href="{{ route('dosen.ipr.file', [$ipr, 'certificate']) }}" target="_blank" rel="noopener noreferrer"
                                        class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold">PDF</a>
                                @endif
                                <a href="{{ route('dosen.ipr.show', $ipr) }}" class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 text-xs font-semibold">Detail</a>
                                @if ($ipr->verification_status !== 'approved' || auth()->user()->isAdminLppm())
                                    <a href="{{ route('dosen.ipr.edit', $ipr) }}" class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 text-xs font-semibold">Edit</a>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="p-10 text-center space-y-2">
                        <p class="text-sm font-semibold text-slate-800">Belum ada Karya KI terdaftar</p>
                        <a href="{{ route('dosen.ipr.create') }}" class="inline-block px-3.5 py-2 bg-emerald-600 text-white rounded-xl text-xs font-semibold">
                            + Daftarkan Sekarang
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Desktop Table (md+) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full lg:table-fixed text-left text-sm text-slate-700">
                    <thead class="bg-slate-50 border-b border-slate-200/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="py-3 px-3 w-12 text-center">No</th>
                            <th scope="col" class="py-3 px-4 w-[24%]">Judul Ciptaan / Invensi</th>
                            <th scope="col" class="py-3 px-3 w-[15%]">Jenis &amp; Pemegang</th>
                            <th scope="col" class="py-3 px-3 w-[16%]">Nomor DJKI</th>
                            <th scope="col" class="py-3 px-3 w-[17%]">Tim Inventor</th>
                            <th scope="col" class="py-3 px-2 w-[7%] text-center">Berkas</th>
                            <th scope="col" class="py-3 px-2 w-[11%] text-center">Status</th>
                            <th scope="col" class="py-3 px-3 w-[8%] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($iprs as $index => $ipr)
                            @php
                                $isLongTitle = mb_strlen((string) $ipr->title) > 110;
                                $typeLabel = $iprTypeLabels[$ipr->ipr_type] ?? ucwords(str_replace('_', ' ', (string) $ipr->ipr_type));
                                $djkiLabel = $djkiStatusLabels[$ipr->djki_status] ?? ucfirst((string) $ipr->djki_status);
                                $djkiStyle = $djkiStatusStyles[$ipr->djki_status] ?? 'bg-slate-100 text-slate-600 border-slate-200';
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-3 text-center align-top text-slate-400 font-semibold tabular-nums">
                                    {{ $iprs->firstItem() + $index }}
                                </td>

                                <td class="py-3.5 px-4 align-top" x-data="{ openTitle: false }">
                                    @if ($isLongTitle)
                                        <a href="{{ route('dosen.ipr.show', $ipr) }}"
                                            class="font-bold text-slate-900 hover:text-emerald-600 leading-snug break-words block transition"
                                            :class="{ 'line-clamp-2': !openTitle }">
                                            {{ $ipr->title }}
                                        </a>
                                        <button type="button" @click="openTitle = !openTitle"
                                            class="mt-1 text-xs font-semibold text-blue-600 hover:text-blue-800 cursor-pointer"
                                            x-text="openTitle ? 'Ringkas' : 'Selengkapnya'"></button>
                                    @else
                                        <a href="{{ route('dosen.ipr.show', $ipr) }}"
                                            class="font-bold text-slate-900 hover:text-emerald-600 leading-snug break-words block transition">
                                            {{ $ipr->title }}
                                        </a>
                                    @endif
                                    @if ($ipr->sub_type)
                                        <p class="mt-1 text-xs text-slate-500 break-words">Sub-jenis: {{ $ipr->sub_type }}</p>
                                    @endif
                                </td>

                                <td class="py-3.5 px-3 align-top">
                                    <span class="inline-block px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 leading-tight">
                                        {{ $typeLabel }}
                                    </span>
                                    <p class="text-xs text-slate-500 mt-1 leading-snug break-words">
                                        {{ $ipr->rights_holder ?? '-' }}
                                    </p>
                                </td>

                                <td class="py-3.5 px-3 align-top font-mono text-xs space-y-0.5">
                                    @if ($ipr->registration_number)
                                        <p class="font-bold text-slate-900 break-all">{{ $ipr->registration_number }}</p>
                                    @endif
                                    @if ($ipr->application_number)
                                        <p class="text-slate-500 break-all">{{ $ipr->application_number }}</p>
                                    @endif
                                    @if ($ipr->grant_date)
                                        <p class="text-slate-400 font-sans tabular-nums">Terbit: {{ $ipr->grant_date->format('d/m/Y') }}</p>
                                    @endif
                                    @if (!$ipr->registration_number && !$ipr->application_number)
                                        <span class="text-slate-400 font-sans">-</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-3 align-top" x-data="{ openInv: false }">
                                    <ul class="space-y-1 text-xs">
                                        @foreach ($ipr->inventors as $iIdx => $inv)
                                            <li class="flex items-start justify-between gap-1.5 text-slate-700" @if ($iIdx >= 3) x-show="openInv" x-cloak @endif>
                                                <div class="flex items-start gap-1.5 min-w-0">
                                                    <span class="w-1.5 h-1.5 rounded-full shrink-0 mt-1.5 {{ $inv->role === 'inventor_utama' ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                                    <span class="break-words leading-snug">
                                                        {{ $inv->inventor_name }}
                                                        @if ($inv->inventor_type === 'student')
                                                            <span class="ml-0.5 text-[10px] px-1 py-0.5 rounded bg-amber-100 text-amber-800 font-semibold">Mhs</span>
                                                        @endif
                                                    </span>
                                                </div>
                                                @if ($inv->contribution_percentage)
                                                    <span class="text-[11px] font-bold text-slate-400 shrink-0 tabular-nums">{{ $inv->contribution_percentage }}%</span>
                                                @endif
                                            </li>
                                        @endforeach
                                        @if ($ipr->inventors->count() > 3)
                                            <li class="pt-0.5">
                                                <button type="button" @click="openInv = !openInv"
                                                    class="text-xs font-semibold text-blue-600 hover:text-blue-800 cursor-pointer"
                                                    x-text="openInv ? 'Ringkas' : '+{{ $ipr->inventors->count() - 3 }} lainnya'"></button>
                                            </li>
                                        @endif
                                    </ul>
                                </td>

                                <td class="py-3.5 px-2 text-center align-top">
                                    @if ($ipr->certificate_file)
                                        <a href="{{ route('dosen.ipr.file', [$ipr, 'certificate']) }}" target="_blank" rel="noopener noreferrer"
                                            class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition">
                                            PDF
                                        </a>
                                    @else
                                        <span class="text-slate-400 italic">-</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-2 text-center align-top space-y-1">
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-bold border {{ $djkiStyle }}">
                                        {{ $djkiLabel }}
                                    </span>
                                    <span class="block text-[11px] {{ $vStyles[$ipr->verification_status] ?? 'text-slate-500' }}">
                                        {{ $vLabels[$ipr->verification_status] ?? $ipr->verification_status }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-3 text-right align-top whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1">
                                        <a href="{{ route('dosen.ipr.show', $ipr) }}" title="Lihat Detail" aria-label="Lihat detail karya KI"
                                            class="p-1.5 text-slate-500 hover:text-emerald-600 hover:bg-slate-100 rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        @if ($ipr->verification_status !== 'approved' || auth()->user()->isAdminLppm())
                                            <a href="{{ route('dosen.ipr.edit', $ipr) }}" title="Edit Data" aria-label="Edit karya KI"
                                                class="p-1.5 text-slate-500 hover:text-amber-600 hover:bg-slate-100 rounded-lg transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>

                                            <form method="POST" action="{{ route('dosen.ipr.destroy', $ipr) }}"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data KI ini?');"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus Karya KI" aria-label="Hapus karya KI"
                                                    class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center">
                                    <div class="max-w-xs mx-auto space-y-2">
                                        <p class="text-sm font-semibold text-slate-800">Belum ada Karya KI terdaftar</p>
                                        <a href="{{ route('dosen.ipr.create') }}"
                                            class="inline-block mt-2 px-3.5 py-2 bg-emerald-600 text-white rounded-xl text-xs font-semibold">
                                            + Daftarkan Sekarang
                                        </a>
                                    </div>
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
