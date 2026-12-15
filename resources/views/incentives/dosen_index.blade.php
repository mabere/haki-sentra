@extends('layouts.app', ['title' => 'Insentif Luaran', 'header' => 'Pengajuan & Riwayat Insentif Luaran'])

@section('content')
    @php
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

        <!-- Top Action & Title Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Pengajuan Insentif Luaran Riset &amp; KI</h1>
                <p class="text-sm text-slate-500 mt-0.5">Pantau status pengajuan dan pencairan insentif publikasi maupun KI Anda.</p>
            </div>

            <a href="{{ route('dosen.incentives.create') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm shadow-sm shadow-indigo-600/20 transition shrink-0">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Ajukan Insentif Baru</span>
            </a>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-2xs flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Diajukan</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-1 tabular-nums">{{ number_format($stats['total_submitted']) }}</p>
                </div>
                <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-2xs flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Sedang Diproses</p>
                    <p class="text-2xl font-extrabold text-amber-600 mt-1 tabular-nums">{{ number_format($stats['total_pending']) }}</p>
                </div>
                <div class="h-10 w-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-2xs flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Insentif Dicairkan</p>
                    <p class="text-2xl font-extrabold text-emerald-600 mt-1 tabular-nums">Rp {{ number_format($stats['total_disbursed'], 0, ',', '.') }}</p>
                </div>
                <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Incentives List -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <!-- Mobile Cards (< md) -->
            <div class="md:hidden divide-y divide-slate-100">
                @forelse ($incentives as $index => $item)
                    <article class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <span class="px-2 py-0.5 rounded text-xs font-bold {{ $item->claimable_type === \App\Models\Publication::class ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                {{ $item->claimable_type === \App\Models\Publication::class ? 'Publikasi' : 'Karya KI' }}
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusStyles[$item->status] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                {{ $statusNames[$item->status] ?? $item->status }}
                            </span>
                        </div>

                        <h2 class="text-sm font-bold text-slate-900 leading-snug break-words">
                            {{ $item->claimable ? $item->claimable->title : '-' }}
                        </h2>

                        <div class="text-xs text-slate-600 space-y-1">
                            <p class="font-medium text-slate-800 break-words">{{ $item->scheme->name }} ({{ $item->scheme->fiscal_year ?? date('Y') }})</p>
                            <p class="break-words">{{ $item->bank_name }} &bull; <span class="font-mono">{{ $item->bank_account_number }}</span> &bull; a.n. {{ $item->bank_account_holder }}</p>
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <p class="text-sm font-extrabold text-slate-900 tabular-nums">
                                Rp {{ number_format($item->approved_amount ?? $item->requested_amount, 0, ',', '.') }}
                            </p>
                            <a href="{{ route('dosen.incentives.show', $item) }}"
                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                                Rincian &rarr;
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="p-10 text-center text-sm text-slate-400">
                        Belum ada pengajuan insentif yang dilakukan.
                    </div>
                @endforelse
            </div>

            <!-- Desktop Table (md+) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full lg:table-fixed text-left text-sm text-slate-700">
                    <thead class="bg-slate-50 border-b border-slate-200/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="py-3 px-3 w-12 text-center">No</th>
                            <th scope="col" class="py-3 px-4 w-[27%]">Luaran yang Diklaim</th>
                            <th scope="col" class="py-3 px-3 w-[18%]">Skema Tarif</th>
                            <th scope="col" class="py-3 px-3 w-[13%]">Nominal</th>
                            <th scope="col" class="py-3 px-3 w-[16%]">Rekening Penerima</th>
                            <th scope="col" class="py-3 px-2 w-[13%] text-center">Status</th>
                            <th scope="col" class="py-3 px-3 w-[9%] text-right">Aksi</th>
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
                                    <p class="font-medium text-slate-800 leading-snug break-words">{{ $item->scheme->name }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5 tabular-nums">TA {{ $item->scheme->fiscal_year ?? date('Y') }}</p>
                                </td>

                                <td class="py-3.5 px-3 align-top whitespace-nowrap">
                                    <p class="font-bold text-slate-900 tabular-nums">
                                        Rp {{ number_format($item->approved_amount ?? $item->requested_amount, 0, ',', '.') }}
                                    </p>
                                    @if ($item->approved_amount !== null && (float) $item->approved_amount !== (float) $item->requested_amount)
                                        <span class="text-xs text-slate-400 line-through tabular-nums">
                                            Rp {{ number_format($item->requested_amount, 0, ',', '.') }}
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-3 align-top text-xs space-y-0.5">
                                    <p class="font-bold text-slate-800 break-words">{{ $item->bank_name }}</p>
                                    <p class="text-slate-600 font-mono break-all">{{ $item->bank_account_number }}</p>
                                    <p class="text-slate-500 break-words">a.n. {{ $item->bank_account_holder }}</p>
                                </td>

                                <td class="py-3.5 px-2 text-center align-top">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusStyles[$item->status] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                        {{ $statusNames[$item->status] ?? $item->status }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-3 text-right align-top whitespace-nowrap">
                                    <a href="{{ route('dosen.incentives.show', $item) }}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                                        <span>Detail</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-sm text-slate-400">
                                    Belum ada pengajuan insentif yang dilakukan.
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
