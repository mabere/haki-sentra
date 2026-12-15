@extends('layouts.app', ['title' => 'Log Verifikasi', 'header' => 'Audit Trail Riwayat Verifikasi'])

@section('content')
    <div class="space-y-6">

        <!-- Header & Actions -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Riwayat Log &amp; Audit Trail Verifikasi</h1>
                <p class="text-sm text-slate-500 mt-0.5">Rekam jejak seluruh perubahan status validasi publikasi, KI, pengabdian, dan insentif.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <!-- Download TXT -->
                <a href="{{ route('verification.logs.download', request()->only('q')) }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-sm font-semibold shadow-2xs transition">
                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Download (.txt)</span>
                </a>

                <!-- Hapus Log (Khusus Admin LPPM) -->
                @if (auth()->user()->isAdminLppm() && $logs->total() > 0)
                    <form method="POST" action="{{ route('verification.logs.destroy') }}"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan log verifikasi sesuai rentang yang dipilih? Tindakan ini tidak dapat dibatalkan.');"
                        class="inline-flex flex-wrap items-center gap-2 bg-rose-50/70 border border-rose-200 rounded-xl p-1">
                        @csrf
                        @method('DELETE')
                        <select name="older_than" aria-label="Pilih rentang log yang dihapus"
                            class="bg-white border border-rose-200 rounded-lg px-2.5 py-1.5 text-sm text-slate-700 font-medium focus:outline-none focus:ring-2 focus:ring-rose-500">
                            <option value="30">&gt; 30 Hari</option>
                            <option value="90">&gt; 90 Hari</option>
                            <option value="365">&gt; 1 Tahun</option>
                            <option value="all">Semua Log</option>
                        </select>
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold transition cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>Hapus Log</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Filter Pencarian Catatan -->
        <form method="GET" action="{{ route('verification.logs') }}"
            class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
            <label for="logs-search" class="sr-only">Cari catatan log verifikasi</label>
            <div class="relative flex-1 max-w-md">
                <input id="logs-search" type="text" name="q" value="{{ request('q') }}" placeholder="Cari catatan log..."
                    class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <button type="submit"
                class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition cursor-pointer">
                Cari
            </button>
            @if (request()->filled('q'))
                <a href="{{ route('verification.logs') }}"
                    class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold text-center transition">
                    Reset
                </a>
            @endif
        </form>

        <!-- Log List / Table -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900">Daftar Aktivitas Validasi</h2>
                <span class="text-xs font-semibold text-slate-500 tabular-nums">{{ number_format($logs->total()) }} Catatan</span>
            </div>

            <!-- Mobile Cards (< md) -->
            <div class="md:hidden divide-y divide-slate-100">
                @forelse ($logs as $index => $log)
                    @php
                        $objectTitle = $log->verifiable ? ($log->verifiable->title ?? 'Pengajuan #' . $log->verifiable_id) : 'Objek telah dihapus';
                    @endphp
                    <article class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-xs text-slate-500 tabular-nums">
                                #{{ $logs->firstItem() + $index }} &bull; {{ $log->created_at->format('d M Y, H:i') }}
                            </span>
                            @if ($log->verifiable_type === \App\Models\Publication::class)
                                <span class="px-2 py-0.5 rounded text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 shrink-0">Publikasi</span>
                            @elseif ($log->verifiable_type === \App\Models\IntellectualProperty::class)
                                <span class="px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">KI</span>
                            @elseif ($log->verifiable_type === \App\Models\CommunityService::class)
                                <span class="px-2 py-0.5 rounded text-xs font-bold bg-teal-50 text-teal-700 border border-teal-200 shrink-0">Pengabdian</span>
                            @else
                                <span class="px-2 py-0.5 rounded text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200 shrink-0">Insentif</span>
                            @endif
                        </div>

                        <p class="text-sm font-bold text-slate-900 leading-snug break-words">{{ $objectTitle }}</p>

                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="font-semibold text-slate-700 break-words">{{ $log->reviewer ? $log->reviewer->name : 'Sistem' }}</span>
                            <span class="text-slate-300">&bull;</span>
                            <span class="inline-flex items-center gap-1 font-mono bg-slate-100 px-2 py-0.5 rounded text-slate-700">
                                <span class="text-slate-500">{{ $log->status_before }}</span>
                                <span>&rarr;</span>
                                <strong class="text-slate-900">{{ $log->status_after }}</strong>
                            </span>
                        </div>

                        @if ($log->notes)
                            <p class="text-xs text-slate-600 leading-relaxed break-words bg-slate-50 rounded-lg p-2.5 border border-slate-100">
                                {{ $log->notes }}
                            </p>
                        @endif
                    </article>
                @empty
                    <div class="p-10 text-center text-sm text-slate-400">
                        Belum ada riwayat aktivitas verifikasi yang tercatat.
                    </div>
                @endforelse
            </div>

            <!-- Desktop Table (md+) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full lg:table-fixed text-left text-sm text-slate-700">
                    <thead class="bg-slate-50 border-b border-slate-200/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="py-3 px-3 w-12 text-center">No</th>
                            <th scope="col" class="py-3 px-3 w-[13%]">Waktu</th>
                            <th scope="col" class="py-3 px-3 w-[15%]">Verifikator / Aktor</th>
                            <th scope="col" class="py-3 px-3 w-[10%]">Jenis</th>
                            <th scope="col" class="py-3 px-4 w-[24%]">Judul Luaran Terkait</th>
                            <th scope="col" class="py-3 px-3 w-[14%] text-center">Perubahan Status</th>
                            <th scope="col" class="py-3 px-4 w-[20%]">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($logs as $index => $log)
                            @php
                                $objectTitle = $log->verifiable ? ($log->verifiable->title ?? 'Pengajuan #' . $log->verifiable_id) : 'Objek telah dihapus';
                                $isLongTitle = mb_strlen((string) $objectTitle) > 100;
                                $isLongNote = mb_strlen((string) ($log->notes ?? '')) > 110;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-3 text-center align-top text-slate-400 font-semibold tabular-nums">
                                    {{ $logs->firstItem() + $index }}
                                </td>
                                <td class="py-3.5 px-3 align-top text-xs text-slate-600 tabular-nums">
                                    <span class="block font-medium text-slate-700">{{ $log->created_at->format('d M Y') }}</span>
                                    <span class="text-slate-400">{{ $log->created_at->format('H:i') }}</span>
                                </td>
                                <td class="py-3.5 px-3 align-top font-semibold text-slate-900 leading-snug break-words">
                                    {{ $log->reviewer ? $log->reviewer->name : 'Sistem' }}
                                </td>
                                <td class="py-3.5 px-3 align-top">
                                    @if ($log->verifiable_type === \App\Models\Publication::class)
                                        <span class="inline-block px-2 py-0.5 rounded text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">Publikasi</span>
                                    @elseif ($log->verifiable_type === \App\Models\IntellectualProperty::class)
                                        <span class="inline-block px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">KI</span>
                                    @elseif ($log->verifiable_type === \App\Models\CommunityService::class)
                                        <span class="inline-block px-2 py-0.5 rounded text-xs font-bold bg-teal-50 text-teal-700 border border-teal-200">Pengabdian</span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200">Insentif</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 align-top" x-data="{ openTitle: false }">
                                    @if ($isLongTitle)
                                        <p class="font-medium text-slate-800 leading-snug break-words"
                                            :class="{ 'line-clamp-2': !openTitle }">
                                            {{ $objectTitle }}
                                        </p>
                                        <button type="button" @click="openTitle = !openTitle"
                                            class="mt-1 text-xs font-semibold text-blue-600 hover:text-blue-800 cursor-pointer"
                                            x-text="openTitle ? 'Ringkas' : 'Selengkapnya'"></button>
                                    @else
                                        <p class="font-medium text-slate-800 leading-snug break-words">{{ $objectTitle }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3 text-center align-top">
                                    <span class="inline-flex flex-wrap items-center justify-center gap-1 font-mono text-xs bg-slate-50 border border-slate-200 px-2 py-1 rounded-lg">
                                        <span class="text-slate-500">{{ $log->status_before }}</span>
                                        <span class="text-slate-400">&rarr;</span>
                                        <strong class="text-slate-900">{{ $log->status_after }}</strong>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 align-top" x-data="{ openNote: false }">
                                    @if ($isLongNote)
                                        <p class="text-xs text-slate-600 leading-relaxed break-words"
                                            :class="{ 'line-clamp-2': !openNote }">
                                            {{ $log->notes }}
                                        </p>
                                        <button type="button" @click="openNote = !openNote"
                                            class="mt-1 text-xs font-semibold text-blue-600 hover:text-blue-800 cursor-pointer"
                                            x-text="openNote ? 'Ringkas' : 'Selengkapnya'"></button>
                                    @else
                                        <p class="text-xs text-slate-600 leading-relaxed break-words">{{ $log->notes ?: '-' }}</p>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-sm text-slate-400">
                                    Belum ada riwayat aktivitas verifikasi yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($logs->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $logs->links() }}
                </div>
            @endif
        </section>

    </div>
@endsection
