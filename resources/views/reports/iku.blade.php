@extends('layouts.app', ['title' => 'Capaian IKU', 'header' => 'Dashboard Eksekutif Capaian IKU 3 & 5'])

@section('content')
    @php
        $currentYear = (int) date('Y');
        $yearOptions = range($currentYear, $currentYear - 4);
    @endphp

    <div class="space-y-6">

        <!-- Top Header & Year Filter Bar -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-slate-200/80 pb-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                    Dashboard Capaian IKU 3 &amp; 5
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    {{ app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi') }} &bull; Evaluasi luaran penelitian dan kekayaan intelektual terverifikasi.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0 print:hidden">
                <form method="GET" action="{{ route('reports.iku') }}" class="inline-flex items-center gap-2">
                    <label for="iku-year" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tahun:</label>
                    <select id="iku-year" name="year" onchange="this.form.submit()"
                        class="px-3.5 py-2 bg-white border border-slate-300 rounded-xl text-sm font-bold text-slate-900 shadow-2xs focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
                        <option value="all" {{ (string) $year === 'all' ? 'selected' : '' }}>Semua Tahun</option>
                        @foreach ($yearOptions as $yr)
                            <option value="{{ $yr }}" {{ (string) $year === (string) $yr ? 'selected' : '' }}>
                                Tahun {{ $yr }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <a href="{{ route('reports.export') }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold shadow-2xs transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    <span>Ekspor Laporan</span>
                </a>
            </div>
        </div>

        <!-- Rekapitulasi Luaran IKU -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-2xs p-5 sm:p-7 space-y-5">
            <div class="border-b border-slate-100 pb-3.5 flex items-center justify-between gap-3">
                <h2 class="text-base sm:text-lg font-bold text-slate-900">
                    Rekapitulasi Luaran IKU {{ (string) $year === 'all' ? '(Seluruh Tahun)' : "Tahun {$year}" }}
                </h2>
                <span class="text-xs font-semibold text-slate-500 tabular-nums">
                    Total Terverifikasi: {{ number_format($totalPubs + $totalIpr) }}
                </span>
            </div>

            <!-- Capaian IKU 5 Progress -->
            <div class="bg-amber-50/70 border border-amber-200/90 rounded-2xl p-5 space-y-3.5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <div class="min-w-0">
                        <h3 class="text-sm sm:text-base font-bold text-amber-950">
                            Capaian IKU 5: Karya Riset &amp; KI yang Diterapkan
                        </h3>
                        <p class="text-sm text-amber-900 mt-0.5">
                            Target capaian tahunan institusi: <strong>{{ $targetIku5 }} Luaran Bereputasi</strong>
                        </p>
                    </div>
                    <div class="inline-flex items-center gap-2 shrink-0">
                        <span class="text-sm font-medium text-amber-900">Realisasi:</span>
                        <span class="px-3.5 py-1 bg-amber-600 text-white text-sm font-bold rounded-full shadow-2xs tabular-nums">
                            {{ $realisasiIku5 }} Luaran ({{ $persenIku5 }}%)
                        </span>
                    </div>
                </div>

                <div class="w-full h-3.5 bg-amber-200/70 rounded-full overflow-hidden p-0.5 border border-amber-300/80"
                    role="progressbar" aria-valuenow="{{ $persenIku5 }}" aria-valuemin="0" aria-valuemax="100"
                    aria-label="Persentase capaian IKU 5">
                    <div class="h-full bg-amber-600 rounded-full transition-all duration-500"
                        style="width: {{ $persenIku5 }}%;"></div>
                </div>
            </div>

            <!-- Grid 4 Kartu Metrik (Konsisten) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 pt-1">
                <div class="bg-slate-50/70 hover:bg-white border border-slate-200 hover:border-blue-400 rounded-2xl p-4 sm:p-5 transition shadow-2xs space-y-1.5">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block">Scopus / WoS</span>
                    <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 block tabular-nums">{{ number_format($scopusPubs) }}</span>
                </div>

                <div class="bg-slate-50/70 hover:bg-white border border-slate-200 hover:border-amber-400 rounded-2xl p-4 sm:p-5 transition shadow-2xs space-y-1.5">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block">Paten Granted</span>
                    <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 block tabular-nums">{{ number_format($patentGranted) }}</span>
                </div>

                <div class="bg-slate-50/70 hover:bg-white border border-slate-200 hover:border-indigo-400 rounded-2xl p-4 sm:p-5 transition shadow-2xs space-y-1.5">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block">Hak Cipta Terbit</span>
                    <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 block tabular-nums">{{ number_format($copyrightGranted) }}</span>
                </div>

                <div class="bg-slate-50/70 hover:bg-white border border-slate-200 hover:border-purple-400 rounded-2xl p-4 sm:p-5 transition shadow-2xs space-y-1.5">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block">Jurnal SINTA</span>
                    <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 block tabular-nums">{{ number_format($sintaPubs) }}</span>
                </div>
            </div>
        </section>

        <!-- 2 Column: Fakultas Distribution & Top Contributors -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Distribusi per Fakultas -->
            <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900">Distribusi Luaran per Fakultas</h2>
                    <span class="text-xs font-semibold text-slate-500 tabular-nums">{{ $facultyStats->count() }} Fakultas</span>
                </div>

                <!-- Mobile Cards -->
                <div class="sm:hidden divide-y divide-slate-100">
                    @forelse ($facultyStats as $fStat)
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 text-sm leading-snug break-words">{{ $fStat['faculty'] }}</p>
                                    <p class="text-xs text-slate-500 font-mono mt-0.5">Kode: {{ $fStat['code'] }}</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-900 font-extrabold text-sm shrink-0 tabular-nums">
                                    {{ $fStat['total'] }}
                                </span>
                            </div>
                            <div class="flex items-center gap-4 text-xs">
                                <span class="text-slate-500">Publikasi: <strong class="text-blue-700 tabular-nums">{{ $fStat['publications'] }}</strong></span>
                                <span class="text-slate-500">KI: <strong class="text-emerald-700 tabular-nums">{{ $fStat['iprs'] }}</strong></span>
                            </div>
                        </div>
                    @empty
                        <p class="p-8 text-center text-sm text-slate-400">Belum ada data fakultas terdaftar.</p>
                    @endforelse
                </div>

                <!-- Desktop Table -->
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full table-fixed text-left text-sm text-slate-700">
                        <thead class="bg-slate-50 border-b border-slate-200/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th scope="col" class="py-3 px-4 w-[52%]">Fakultas</th>
                                <th scope="col" class="py-3 px-3 w-[16%] text-center">Publikasi</th>
                                <th scope="col" class="py-3 px-3 w-[14%] text-center">KI</th>
                                <th scope="col" class="py-3 px-4 w-[18%] text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($facultyStats as $fStat)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3.5 px-4 align-top">
                                        <p class="font-bold text-slate-900 leading-snug break-words">{{ $fStat['faculty'] }}</p>
                                        <p class="text-xs text-slate-500 font-mono mt-0.5">Kode: {{ $fStat['code'] }}</p>
                                    </td>
                                    <td class="py-3.5 px-3 text-center align-top font-bold text-blue-700 tabular-nums">
                                        {{ number_format($fStat['publications']) }}
                                    </td>
                                    <td class="py-3.5 px-3 text-center align-top font-bold text-emerald-700 tabular-nums">
                                        {{ number_format($fStat['iprs']) }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right align-top">
                                        <span class="inline-block font-extrabold text-slate-900 px-2.5 py-0.5 rounded-lg bg-slate-100 tabular-nums">
                                            {{ number_format($fStat['total']) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-10 text-center text-sm text-slate-400">
                                        Belum ada data fakultas terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Top Dosen Kontributor (Leaderboard) -->
            <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900">Dosen Kontributor Teraktif</h2>
                    <span class="text-xs font-semibold text-slate-500">Top 5</span>
                </div>

                <div class="divide-y divide-slate-100 px-5">
                    @forelse ($topLecturers as $rank => $tLec)
                        <div class="py-3.5 flex items-start justify-between gap-3 text-sm">
                            <div class="flex items-start gap-3 min-w-0">
                                <span class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-xs shrink-0 mt-0.5 {{ $rank === 0 ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'bg-slate-100 text-slate-700' }}">
                                    #{{ $rank + 1 }}
                                </span>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 leading-snug break-words">{{ $tLec->full_name }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5 leading-snug break-words">{{ $tLec->department->name ?? '-' }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 whitespace-nowrap shrink-0 tabular-nums">
                                {{ $tLec->publications_count }} Publikasi
                            </span>
                        </div>
                    @empty
                        <p class="py-10 text-center text-sm text-slate-400">Belum ada data publikasi terverifikasi.</p>
                    @endforelse
                </div>
            </section>

        </div>

    </div>
@endsection
