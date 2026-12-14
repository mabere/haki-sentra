@extends('layouts.app', ['title' => 'Validasi Pengabdian Masyarakat', 'header' => 'Validasi Pengabdian Masyarakat'])

@section('content')
    @php
        $currentStatus = request('status', 'pending');
        $statusStyles = [
            'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
            'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'revision' => 'bg-orange-50 text-orange-700 border-orange-200',
            'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
        ];
        $statusLabels = [
            'pending' => 'Menunggu',
            'approved' => 'Disetujui',
            'revision' => 'Revisi',
            'rejected' => 'Ditolak',
        ];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Antrian Verifikasi Pengabdian Masyarakat</h1>
        </div>

        <!-- Status Tabs -->
        <div class="flex flex-wrap gap-2">
            @foreach (['pending' => 'Menunggu', 'revision' => 'Revisi', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'all' => 'Semua'] as $key => $label)
                <a href="{{ route('verification.community-services.index', array_merge(request()->except('page'), ['status' => $key])) }}"
                    class="px-3.5 py-2 rounded-xl text-sm font-semibold border transition {{ $currentStatus === $key ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                    <span>{{ $label }}</span>
                    @if ($key !== 'all')
                        <span class="ml-1.5 px-1.5 py-0.5 rounded-md text-xs {{ $currentStatus === $key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                            {{ $counts[$key] ?? 0 }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>

        <!-- Search & Filter -->
        <form method="GET" action="{{ route('verification.community-services.index') }}"
            class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs grid grid-cols-1 md:grid-cols-12 gap-3">
            <input type="hidden" name="status" value="{{ $currentStatus }}">
            <div class="md:col-span-6">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari dosen, judul, mitra, atau lokasi..."
                    class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>
            <div class="md:col-span-4">
                <select name="scheme"
                    class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="all">Semua Skema</option>
                    @foreach (\App\Models\CommunityService::SCHEME_LABELS as $key => $label)
                        <option value="{{ $key }}" @selected(request('scheme') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex gap-2">
                <button type="submit"
                    class="flex-1 py-2 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold cursor-pointer">
                    Cari
                </button>
            </div>
        </form>

        <!-- Queue Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-slate-600 font-semibold text-left">
                        <tr>
                            <th class="px-5 py-3.5">Pengusul &amp; Kegiatan</th>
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
                                    <a href="{{ route('verification.community-services.review', $item) }}"
                                        class="font-semibold text-slate-900 hover:text-amber-700 line-clamp-2">
                                        {{ $item->title }}
                                    </a>
                                    <div class="text-xs text-slate-500 mt-1">
                                        {{ $item->user->name ?? '-' }}
                                        @if ($item->user?->lecturer?->department)
                                            &bull; {{ $item->user->lecturer->department->name }}
                                        @endif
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
                                    <a href="{{ route('verification.community-services.review', $item) }}"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold transition">
                                        Periksa
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-slate-500">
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
        </div>
    </div>
@endsection
