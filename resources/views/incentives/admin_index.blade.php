@extends('layouts.app', ['title' => 'Kelola Insentif', 'header' => 'Panel Pengelolaan & Pencairan Insentif'])

@section('content')
    @php
        $hasFilter = request()->filled('q') || (request()->filled('status') && request('status') !== 'all');
        $statusStyles = [
            'submitted' => 'bg-slate-100 text-slate-700 border-slate-200',
            'verified' => 'bg-blue-50 text-blue-700 border-blue-200',
            'approved_finance' => 'bg-amber-50 text-amber-700 border-amber-200',
            'disbursed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
        ];
        $statusNames = [
            'submitted' => '1. Diajukan',
            'verified' => '2. Verifikasi LPPM',
            'approved_finance' => '3. Disetujui Keuangan',
            'disbursed' => 'Dana Dicairkan',
            'rejected' => 'Ditolak',
        ];
    @endphp

    <div class="space-y-6">

        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Kelola Pengajuan &amp; Pencairan Insentif</h1>
            <p class="text-sm text-slate-500 mt-0.5">Verifikasi berkas klaim insentif dosen, persetujuan keuangan, dan unggah bukti transfer.</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
            <a href="{{ route('admin.incentives.index', ['status' => 'all']) }}"
                class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-2xs flex items-center justify-between gap-3 hover:bg-slate-50 transition">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Klaim</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-1 tabular-nums">{{ number_format($stats['total_claims']) }}</p>
                </div>
                <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </a>

            <a href="{{ route('admin.incentives.index', ['status' => 'submitted']) }}"
                class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-2xs flex items-center justify-between gap-3 hover:bg-slate-50 transition">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Perlu Verifikasi</p>
                    <p class="text-2xl font-extrabold text-amber-600 mt-1 tabular-nums">{{ number_format($stats['pending']) }}</p>
                </div>
                <div class="h-10 w-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </a>

            <a href="{{ route('admin.incentives.index', ['status' => 'disbursed']) }}"
                class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-2xs flex items-center justify-between gap-3 hover:bg-slate-50 transition">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Dicairkan</p>
                    <p class="text-2xl font-extrabold text-emerald-600 mt-1 tabular-nums">{{ number_format($stats['disbursed_count']) }}</p>
                </div>
                <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </a>

            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-2xs flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Realisasi Dana</p>
                    <p class="text-lg sm:text-xl font-extrabold text-purple-700 mt-1 tabular-nums break-words">Rp {{ number_format($stats['disbursed_total'], 0, ',', '.') }}</p>
                </div>
                <div class="h-10 w-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Search & Filter Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
            <form method="GET" action="{{ route('admin.incentives.index') }}"
                class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-6">
                    <label for="admin-inc-search" class="sr-only">Cari dosen atau rekening</label>
                    <div class="relative">
                        <input id="admin-inc-search" type="text" name="q" value="{{ request('q') }}"
                            placeholder="Cari dosen atau nomor rekening..."
                            class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <div class="md:col-span-3">
                    <label for="admin-inc-status" class="sr-only">Filter status insentif</label>
                    <select id="admin-inc-status" name="status"
                        class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white">
                        <option value="all">Semua Status</option>
                        <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>1. Diajukan</option>
                        <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>2. Terverifikasi LPPM</option>
                        <option value="approved_finance" {{ request('status') === 'approved_finance' ? 'selected' : '' }}>3. Disetujui Keuangan</option>
                        <option value="disbursed" {{ request('status') === 'disbursed' ? 'selected' : '' }}>4. Dana Dicairkan</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <div class="md:col-span-3 flex items-center gap-2">
                    <button type="submit"
                        class="flex-1 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-semibold transition cursor-pointer">
                        Filter
                    </button>
                    @if ($hasFilter)
                        <a href="{{ route('admin.incentives.index') }}"
                            class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-semibold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Incentives List / Table -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <!-- Mobile Cards (< md) -->
            <div class="md:hidden divide-y divide-slate-100">
                @forelse ($incentives as $index => $item)
                    <article class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-xs font-bold text-slate-400 tabular-nums">#{{ $incentives->firstItem() + $index }}</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusStyles[$item->status] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                {{ $statusNames[$item->status] ?? $item->status }}
                            </span>
                        </div>

                        <h2 class="text-sm font-bold text-slate-900 leading-snug break-words">
                            {{ $item->claimable ? $item->claimable->title : '-' }}
                        </h2>

                        <div class="text-xs text-slate-600 space-y-1">
                            <p class="font-semibold text-slate-800 break-words">
                                {{ $item->lecturer->user->name }} <span class="font-mono font-normal text-slate-500">(NIDN: {{ $item->lecturer->nidn ?? '-' }})</span>
                            </p>
                            <p class="break-words">Skema: {{ $item->scheme->name }}</p>
                            <p class="break-words">{{ $item->bank_name }} &bull; <span class="font-mono">{{ $item->bank_account_number }}</span> &bull; a.n. {{ $item->bank_account_holder }}</p>
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <p class="text-sm font-extrabold text-slate-900 tabular-nums">
                                Rp {{ number_format($item->approved_amount ?? $item->requested_amount, 0, ',', '.') }}
                            </p>
                            <a href="{{ route('admin.incentives.show', $item) }}"
                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl {{ in_array($item->status, ['disbursed', 'rejected'], true) ? 'bg-slate-100 text-slate-700' : 'bg-indigo-600 text-white' }} font-semibold text-xs transition">
                                {{ in_array($item->status, ['disbursed', 'rejected'], true) ? 'Detail' : 'Proses Klaim' }}
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="p-10 text-center text-sm text-slate-400">
                        Tidak ada pengajuan insentif yang sesuai filter.
                    </div>
                @endforelse
            </div>

            <!-- Desktop Table (md+) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full lg:table-fixed text-left text-sm text-slate-700">
                    <thead class="bg-slate-50 border-b border-slate-200/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="py-3 px-3 w-12 text-center">No</th>
                            <th scope="col" class="py-3 px-3 w-[15%]">Dosen Pengusul</th>
                            <th scope="col" class="py-3 px-4 w-[24%]">Luaran yang Diklaim</th>
                            <th scope="col" class="py-3 px-3 w-[14%]">Skema Tarif</th>
                            <th scope="col" class="py-3 px-3 w-[11%]">Nominal</th>
                            <th scope="col" class="py-3 px-3 w-[14%]">Rekening Tujuan</th>
                            <th scope="col" class="py-3 px-2 w-[10%] text-center">Status</th>
                            <th scope="col" class="py-3 px-3 w-[10%] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($incentives as $index => $item)
                            @php
                                $claimTitle = $item->claimable ? $item->claimable->title : '-';
                                $isLongTitle = mb_strlen((string) $claimTitle) > 100;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-3 text-center align-top text-slate-400 font-semibold tabular-nums">
                                    {{ $incentives->firstItem() + $index }}
                                </td>

                                <td class="py-3.5 px-3 align-top">
                                    <p class="font-bold text-slate-900 leading-snug break-words">{{ $item->lecturer->user->name }}</p>
                                    <p class="text-xs text-slate-500 font-mono mt-0.5">NIDN: {{ $item->lecturer->nidn ?? '-' }}</p>
                                </td>

                                <td class="py-3.5 px-4 align-top" x-data="{ openTitle: false }">
                                    <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold mb-1 {{ $item->claimable_type === \App\Models\Publication::class ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                        {{ $item->claimable_type === \App\Models\Publication::class ? 'Publikasi' : 'Karya KI' }}
                                    </span>
                                    @if ($isLongTitle)
                                        <p class="font-semibold text-slate-900 leading-snug break-words" :class="{ 'line-clamp-2': !openTitle }">{{ $claimTitle }}</p>
                                        <button type="button" @click="openTitle = !openTitle"
                                            class="mt-1 text-xs font-semibold text-blue-600 hover:text-blue-800 cursor-pointer"
                                            x-text="openTitle ? 'Ringkas' : 'Selengkapnya'"></button>
                                    @else
                                        <p class="font-semibold text-slate-900 leading-snug break-words">{{ $claimTitle }}</p>
                                    @endif
                                </td>

                                <td class="py-3.5 px-3 align-top">
                                    <p class="text-xs font-semibold text-slate-800 leading-snug break-words">{{ $item->scheme->name }}</p>
                                </td>

                                <td class="py-3.5 px-3 align-top whitespace-nowrap">
                                    <p class="font-bold text-slate-900 text-xs sm:text-sm tabular-nums">
                                        Rp {{ number_format($item->approved_amount ?? $item->requested_amount, 0, ',', '.') }}
                                    </p>
                                </td>

                                <td class="py-3.5 px-3 align-top text-xs space-y-0.5">
                                    <p class="font-bold text-slate-800 break-words">{{ $item->bank_name }}</p>
                                    <p class="text-slate-600 font-mono break-all">{{ $item->bank_account_number }}</p>
                                    <p class="text-slate-500 break-words">a.n. {{ $item->bank_account_holder }}</p>
                                </td>

                                <td class="py-3.5 px-2 text-center align-top">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold border {{ $statusStyles[$item->status] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                        {{ $statusNames[$item->status] ?? $item->status }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-3 text-right align-top whitespace-nowrap">
                                    @if (in_array($item->status, ['disbursed', 'rejected'], true))
                                        <div class="inline-flex items-center gap-1 justify-end">
                                            <button type="button" disabled
                                                class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-slate-100 text-slate-400 font-semibold text-xs border border-slate-200 cursor-not-allowed select-none"
                                                title="Pengajuan insentif ini sudah selesai diproses ({{ $item->status === 'disbursed' ? 'Dana Dicairkan' : 'Klaim Ditolak' }})">
                                                <span>{{ $item->status === 'disbursed' ? 'Selesai' : 'Ditolak' }}</span>
                                            </button>
                                            <a href="{{ route('admin.incentives.show', $item) }}"
                                                title="Lihat Detail & Bukti Klaim"
                                                class="inline-flex items-center px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                                                <span>Detail</span>
                                            </a>
                                        </div>
                                    @else
                                        <a href="{{ route('admin.incentives.show', $item) }}"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-2xs transition">
                                            <span>Proses Klaim</span>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center text-sm text-slate-400">
                                    Tidak ada pengajuan insentif yang sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($incentives->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $incentives->links() }}
                </div>
            @endif
        </section>

    </div>
@endsection
