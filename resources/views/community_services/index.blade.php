@extends('layouts.app', ['title' => 'Pengabdian kepada Masyarakat', 'header' => 'Pengabdian kepada Masyarakat'])

@section('content')
    @php
        $statusStyles = [
            'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
            'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'revision' => 'bg-rose-50 text-rose-700 border-rose-200',
            'rejected' => 'bg-slate-100 text-slate-700 border-slate-200',
        ];
        $statusLabels = [
            'pending' => 'Menunggu Validasi',
            'approved' => 'Disetujui',
            'revision' => 'Perlu Revisi',
            'rejected' => 'Ditolak',
        ];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Pengabdian kepada Masyarakat</h1>
                <p class="text-sm text-slate-500 mt-0.5">Kelola usulan kegiatan pengabdian, mitra sasaran, serta berkas SK &amp; laporan akhir.</p>
            </div>
            <a href="{{ route('dosen.community-services.create') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-sm transition shrink-0">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Pengabdian</span>
            </a>
        </div>

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('dosen.community-services.index') }}"
            class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-5">
                <label for="pkm-search" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Cari</label>
                <input id="pkm-search" type="text" name="q" value="{{ request('q') }}" placeholder="Judul, mitra, lokasi, atau anggota..."
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="md:col-span-3">
                <label for="pkm-scheme" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Skema</label>
                <select id="pkm-scheme" name="scheme"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="all">Semua Skema</option>
                    @foreach (\App\Models\CommunityService::SCHEME_LABELS as $key => $label)
                        <option value="{{ $key }}" @selected(request('scheme') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label for="pkm-status" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Status</label>
                <select id="pkm-status" name="status"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="all">Semua Status</option>
                    @foreach ($statusLabels as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex items-center gap-2">
                <button type="submit"
                    class="flex-1 py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition cursor-pointer">
                    Filter
                </button>
                @if (request()->anyFilled(['q', 'scheme', 'status']))
                    <a href="{{ route('dosen.community-services.index') }}"
                        class="py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- List / Table -->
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
                            <a href="{{ route('dosen.community-services.show', $item) }}" class="hover:text-blue-700">{{ $item->title }}</a>
                        </h2>

                        <div class="text-xs text-slate-600 space-y-1">
                            <p class="break-words">Tim: {{ $item->members->pluck('member_name')->implode(', ') ?: ($item->user->name ?? '-') }}</p>
                            <p class="break-words">Mitra: {{ collect([$item->partner_name, $item->location])->filter()->implode(' • ') ?: '-' }}</p>
                        </div>

                        <div class="flex justify-end gap-1.5 pt-1">
                            <a href="{{ route('dosen.community-services.show', $item) }}"
                                class="px-2.5 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold">Detail</a>
                            @if ($item->verification_status !== 'approved' || auth()->user()->isAdminLppm())
                                <a href="{{ route('dosen.community-services.edit', $item) }}"
                                    class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold">Edit</a>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="p-10 text-center text-slate-500 space-y-3">
                        <p class="font-medium text-slate-700">Belum ada data pengabdian masyarakat.</p>
                        <a href="{{ route('dosen.community-services.create') }}"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                            + Tambah Sekarang
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Desktop Table (md+) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full lg:table-fixed text-left text-sm text-slate-700">
                    <thead class="bg-slate-50 border-b border-slate-200/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="py-3 px-4 w-[35%]">Kegiatan &amp; Tim Pelaksana</th>
                            <th scope="col" class="py-3 px-3 w-[18%]">Skema &amp; Tahun</th>
                            <th scope="col" class="py-3 px-4 w-[22%]">Mitra &amp; Lokasi</th>
                            <th scope="col" class="py-3 px-3 w-[13%] text-center">Status</th>
                            <th scope="col" class="py-3 px-4 w-[12%] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($communityServices as $item)
                            @php
                                $isLongTitle = mb_strlen((string) $item->title) > 120;
                                $memberNames = $item->members->pluck('member_name')->filter()->values();
                                if ($memberNames->isEmpty() && $item->user?->name) {
                                    $memberNames = collect([$item->user->name]);
                                }
                                $hasManyMembers = $memberNames->count() > 3;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4 align-top" x-data="{ openTitle: false, openMembers: false }">
                                    @if ($isLongTitle)
                                        <a href="{{ route('dosen.community-services.show', $item) }}"
                                            class="font-semibold text-slate-900 hover:text-blue-700 leading-snug break-words block"
                                            :class="{ 'line-clamp-2': !openTitle }">
                                            {{ $item->title }}
                                        </a>
                                        <button type="button" @click="openTitle = !openTitle"
                                            class="mt-1 text-xs font-semibold text-blue-600 hover:text-blue-800 cursor-pointer"
                                            x-text="openTitle ? 'Ringkas' : 'Selengkapnya'"></button>
                                    @else
                                        <a href="{{ route('dosen.community-services.show', $item) }}"
                                            class="font-semibold text-slate-900 hover:text-blue-700 leading-snug break-words block">
                                            {{ $item->title }}
                                        </a>
                                    @endif

                                    @if ($hasManyMembers)
                                        <p class="text-xs text-slate-500 mt-1 break-words" x-show="!openMembers">
                                            {{ $memberNames->take(3)->implode(', ') }}
                                            <button type="button" @click="openMembers = true"
                                                class="ml-1 text-blue-600 hover:underline font-semibold cursor-pointer">+{{ $memberNames->count() - 3 }} lainnya</button>
                                        </p>
                                        <p class="text-xs text-slate-500 mt-1 break-words" x-show="openMembers" x-cloak>
                                            {{ $memberNames->implode(', ') }}
                                            <button type="button" @click="openMembers = false"
                                                class="ml-1 text-blue-600 hover:underline font-semibold cursor-pointer">Ringkas</button>
                                        </p>
                                    @else
                                        <p class="text-xs text-slate-500 mt-1 break-words">{{ $memberNames->implode(', ') ?: '-' }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3 align-top">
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
                                <td class="py-3.5 px-4 text-right align-top whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('dosen.community-services.show', $item) }}"
                                            class="px-2.5 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold">
                                            Detail
                                        </a>
                                        @if ($item->verification_status !== 'approved' || auth()->user()->isAdminLppm())
                                            <a href="{{ route('dosen.community-services.edit', $item) }}"
                                                class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold">
                                                Edit
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-slate-500 space-y-3">
                                    <p class="font-medium text-slate-700">Belum ada data pengabdian masyarakat.</p>
                                    <a href="{{ route('dosen.community-services.create') }}"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                                        + Tambah Sekarang
                                    </a>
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
