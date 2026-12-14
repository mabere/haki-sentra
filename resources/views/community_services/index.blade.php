@extends('layouts.app', ['title' => 'Pengabdian kepada Masyarakat', 'header' => 'Pengabdian kepada Masyarakat'])

@section('content')
    @php
        $statusStyles = [
            'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
            'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'revision' => 'bg-orange-50 text-orange-700 border-orange-200',
            'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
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
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Pengabdian kepada Masyarakat</h1>
            <a href="{{ route('dosen.community-services.create') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Pengabdian</span>
            </a>
        </div>

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('dosen.community-services.index') }}"
            class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Cari</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Judul, mitra, lokasi, atau anggota..."
                    class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Skema</label>
                <select name="scheme"
                    class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="all">Semua Skema</option>
                    @foreach (\App\Models\CommunityService::SCHEME_LABELS as $key => $label)
                        <option value="{{ $key }}" @selected(request('scheme') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Status</label>
                <select name="status"
                    class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="all">Semua Status</option>
                    @foreach ($statusLabels as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex items-end gap-2">
                <button type="submit"
                    class="flex-1 py-2 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition cursor-pointer">
                    Filter
                </button>
                @if (request()->hasAny(['q', 'scheme', 'status']))
                    <a href="{{ route('dosen.community-services.index') }}"
                        class="py-2 px-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-slate-600 font-semibold text-left">
                        <tr>
                            <th class="px-5 py-3.5">Kegiatan &amp; Tim</th>
                            <th class="px-5 py-3.5">Skema &amp; Tahun</th>
                            <th class="px-5 py-3.5">Mitra / Lokasi</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($communityServices as $item)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-4 max-w-md">
                                    <a href="{{ route('dosen.community-services.show', $item) }}"
                                        class="font-semibold text-slate-900 hover:text-blue-700 line-clamp-2">
                                        {{ $item->title }}
                                    </a>
                                    <div class="text-xs text-slate-500 mt-1 truncate">
                                        {{ $item->members->pluck('member_name')->implode(', ') ?: ($item->user->name ?? '-') }}
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="font-medium text-slate-800">{{ $item->scheme_label }}</div>
                                    <div class="text-xs text-slate-500">{{ $item->year }}</div>
                                </td>
                                <td class="px-5 py-4 text-slate-600">
                                    <div class="font-medium text-slate-800">{{ $item->partner_name ?: '-' }}</div>
                                    @if ($item->location)
                                        <div class="text-xs text-slate-500">{{ $item->location }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusStyles[$item->verification_status] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                        {{ $statusLabels[$item->verification_status] ?? ucfirst($item->verification_status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right">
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
                                <td colspan="5" class="px-5 py-10 text-center text-slate-500 space-y-3">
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
        </div>
    </div>
@endsection
