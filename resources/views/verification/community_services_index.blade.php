@extends('layouts.app', ['title' => 'Validasi Pengabdian Masyarakat', 'header' => 'Validasi Pengabdian Masyarakat'])

@section('content')
    @php
        $currentStatus = request('status', 'pending');
        $hasFilter = request()->filled('q') || (request()->filled('scheme') && request('scheme') !== 'all');
        $statusStyles = [
            'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
            'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'revision' => 'bg-rose-50 text-rose-700 border-rose-200',
            'rejected' => 'bg-slate-100 text-slate-700 border-slate-200',
        ];
        $statusLabels = [
            'pending' => 'Menunggu Review',
            'approved' => 'Disetujui',
            'revision' => 'Perlu Revisi',
            'rejected' => 'Ditolak',
        ];
    @endphp

    <div class="space-y-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Antrean Verifikasi Pengabdian Masyarakat</h1>
            <p class="text-sm text-slate-500 mt-0.5">Tinjau usulan kegiatan pengabdian, skema, mitra sasaran, dan berkas laporan akhir.</p>
        </div>

        <!-- Stats Filter Cards (Konsisten dengan Publikasi & KI) -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <a href="{{ route('verification.community-services.index', ['status' => 'pending']) }}"
                class="p-4 rounded-2xl border transition {{ $currentStatus === 'pending' ? 'bg-amber-500 text-white border-amber-600 shadow-sm shadow-amber-500/20' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <p class="text-xs font-bold opacity-90 uppercase tracking-wider">Menunggu Validasi</p>
                <p class="text-2xl font-extrabold mt-1 tabular-nums">{{ number_format($counts['pending'] ?? 0) }}</p>
            </a>

            <a href="{{ route('verification.community-services.index', ['status' => 'revision']) }}"
                class="p-4 rounded-2xl border transition {{ $currentStatus === 'revision' ? 'bg-rose-600 text-white border-rose-700 shadow-sm shadow-rose-600/20' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <p class="text-xs font-bold opacity-90 uppercase tracking-wider">Perlu Revisi</p>
                <p class="text-2xl font-extrabold mt-1 tabular-nums">{{ number_format($counts['revision'] ?? 0) }}</p>
            </a>

            <a href="{{ route('verification.community-services.index', ['status' => 'approved']) }}"
                class="p-4 rounded-2xl border transition {{ $currentStatus === 'approved' ? 'bg-emerald-600 text-white border-emerald-700 shadow-sm shadow-emerald-600/20' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <p class="text-xs font-bold opacity-90 uppercase tracking-wider">Telah Disetujui</p>
                <p class="text-2xl font-extrabold mt-1 tabular-nums">{{ number_format($counts['approved'] ?? 0) }}</p>
            </a>

            <a href="{{ route('verification.community-services.index', ['status' => 'all']) }}"
                class="p-4 rounded-2xl border transition {{ $currentStatus === 'all' ? 'bg-slate-900 text-white border-slate-950 shadow-sm shadow-slate-900/20' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <p class="text-xs font-bold opacity-90 uppercase tracking-wider">Semua Usulan</p>
                <p class="text-2xl font-extrabold mt-1 tabular-nums">{{ number_format(array_sum($counts ?? [])) }}</p>
            </a>
        </div>

        <!-- Search & Filter -->
        <form method="GET" action="{{ route('verification.community-services.index') }}"
            class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <input type="hidden" name="status" value="{{ $currentStatus }}">
            <div class="md:col-span-5">
                <label for="verif-pkm-search" class="sr-only">Cari pengabdian</label>
                <input id="verif-pkm-search" type="text" name="q" value="{{ request('q') }}" placeholder="Cari dosen, judul, mitra, atau lokasi..."
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>
            <div class="md:col-span-4">
                <label for="verif-pkm-scheme" class="sr-only">Filter skema pengabdian</label>
                <select id="verif-pkm-scheme" name="scheme"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="all">Semua Skema</option>
                    @foreach (\App\Models\CommunityService::SCHEME_LABELS as $key => $label)
                        <option value="{{ $key }}" @selected(request('scheme') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-3 flex gap-2">
                <button type="submit"
                    class="flex-1 py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold cursor-pointer transition">
                    Cari
                </button>
                @if ($hasFilter)
                    <a href="{{ route('verification.community-services.index', ['status' => $currentStatus]) }}"
                        class="py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold text-center transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Queue List / Table -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <!-- Mobile Cards (< md) -->
            <div class="md:hidden divide-y divide-slate-100">
                @forelse ($communityServices as $item)
                    <article class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <span class="px-2 py-0.5 rounded text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                {{ $item->scheme_label }} &bull; {{ $item->year }}
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border shrink-0 {{ $statusStyles[$item->verification_status] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                {{ $statusLabels[$item->verification_status] ?? ucfirst($item->verification_status) }}
                            </span>
                        </div>

                        <h2 class="text-sm font-bold text-slate-900 leading-snug break-words">
                            <a href="{{ route('verification.community-services.review', $item) }}" class="hover:text-amber-700">
                                {{ $item->title }}
                            </a>
                        </h2>

                        <div class="text-xs text-slate-600 space-y-1">
                            <p class="font-semibold text-slate-800 break-words">
                                {{ $item->user->name ?? '-' }}
                                @if ($item->user?->lecturer?->department)
                                    <span class="font-normal text-slate-500">({{ $item->user->lecturer->department->name }})</span>
                                @endif
                            </p>
                            <p class="break-words">Mitra: {{ collect([$item->partner_name, $item->location])->filter()->implode(' • ') ?: '-' }}</p>
                        </div>

                        <div class="flex justify-end pt-1">
                            <a href="{{ route('verification.community-services.review', $item) }}"
                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold transition">
                                Periksa
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="p-10 text-center text-sm text-slate-400">
                        Tidak ada usulan pengabdian pada status ini.
                    </div>
                @endforelse
            </div>

            <!-- Desktop Table (md+) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full lg:table-fixed text-left text-sm text-slate-700">
                    <thead class="bg-slate-50 border-b border-slate-200/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="py-3 px-4 w-[36%]">Pengusul &amp; Kegiatan</th>
                            <th scope="col" class="py-3 px-4 w-[19%]">Skema &amp; Tahun</th>
                            <th scope="col" class="py-3 px-4 w-[22%]">Mitra &amp; Lokasi</th>
                            <th scope="col" class="py-3 px-3 w-[13%] text-center">Status</th>
                            <th scope="col" class="py-3 px-4 w-[10%] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($communityServices as $item)
                            @php $isLongTitle = mb_strlen((string) $item->title) > 120; @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4 align-top" x-data="{ openTitle: false }">
                                    @if ($isLongTitle)
                                        <a href="{{ route('verification.community-services.review', $item) }}"
                                            class="font-semibold text-slate-900 hover:text-amber-700 leading-snug break-words block"
                                            :class="{ 'line-clamp-2': !openTitle }">
                                            {{ $item->title }}
                                        </a>
                                        <button type="button" @click="openTitle = !openTitle"
                                            class="mt-1 text-xs font-semibold text-blue-600 hover:text-blue-800 cursor-pointer"
                                            x-text="openTitle ? 'Ringkas' : 'Selengkapnya'"></button>
                                    @else
                                        <a href="{{ route('verification.community-services.review', $item) }}"
                                            class="font-semibold text-slate-900 hover:text-amber-700 leading-snug break-words block">
                                            {{ $item->title }}
                                        </a>
                                    @endif
                                    <p class="text-xs text-slate-500 mt-1 break-words">
                                        {{ $item->user->name ?? '-' }}
                                        @if ($item->user?->lecturer?->department)
                                            &bull; {{ $item->user->lecturer->department->name }}
                                        @endif
                                    </p>
                                </td>
                                <td class="py-3.5 px-4 align-top">
                                    <span class="inline-block px-2 py-0.5 rounded-md text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 leading-snug break-words">
                                        {{ $item->scheme_label }}
                                    </span>
                                    <p class="text-xs text-slate-500 mt-1 font-semibold tabular-nums">{{ $item->year }}</p>
                                </td>
                                <td class="py-3.5 px-4 align-top">
                                    <p class="font-medium text-slate-800 leading-snug break-words">{{ $item->partner_name ?: '-' }}</p>
                                    @if ($item->location)
                                        <p class="text-xs text-slate-500 mt-0.5 leading-snug break-words">{{ $item->location }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3 text-center align-top">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusStyles[$item->verification_status] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                        {{ $statusLabels[$item->verification_status] ?? ucfirst($item->verification_status) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right align-top">
                                    <a href="{{ route('verification.community-services.review', $item) }}"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold transition whitespace-nowrap">
                                        Periksa
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-sm text-slate-400">
                                    Tidak ada usulan pengabdian pada status ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($communityServices->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-100">
                    {{ $communityServices->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
