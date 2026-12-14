@extends('layouts.app', ['title' => 'Detail Pengabdian Masyarakat', 'header' => 'Detail Pengabdian Masyarakat'])

@section('content')
    @php
        $statusStyles = [
            'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
            'approved' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'revision' => 'bg-orange-50 text-orange-800 border-orange-200',
            'rejected' => 'bg-rose-50 text-rose-800 border-rose-200',
        ];
        $statusLabels = [
            'pending' => 'Menunggu Validasi LPPM',
            'approved' => 'Disetujui (Terverifikasi)',
            'revision' => 'Perlu Perbaikan (Revisi)',
            'rejected' => 'Ditolak',
        ];
        $memberTypeLabels = [
            'internal_lecturer' => 'Dosen',
            'student' => 'Mahasiswa',
            'external' => 'Mitra / Eksternal',
        ];
    @endphp

    <div class="max-w-5xl mx-auto space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('dosen.community-services.index') }}"
                class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                &larr; Kembali ke Daftar
            </a>
            <div class="flex items-center gap-2">
                @if (auth()->user()->isVerifikator() || auth()->user()->isAdminLppm())
                    <a href="{{ route('verification.community-services.review', $communityService) }}"
                        class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold transition">
                        Halaman Validasi
                    </a>
                @endif
                @if ($communityService->verification_status !== 'approved' || auth()->user()->isAdminLppm())
                    <a href="{{ route('dosen.community-services.edit', $communityService) }}"
                        class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                        Edit Data
                    </a>
                    <form method="POST" action="{{ route('dosen.community-services.destroy', $communityService) }}"
                        onsubmit="return confirm('Hapus data pengabdian ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-sm font-semibold transition cursor-pointer">
                            Hapus
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Status Badge & Header -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
            <div class="flex flex-wrap items-center gap-2">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $statusStyles[$communityService->verification_status] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                    {{ $statusLabels[$communityService->verification_status] ?? ucfirst($communityService->verification_status) }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                    {{ $communityService->scheme_label }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                    {{ $communityService->year }}
                </span>
            </div>

            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 leading-snug">{{ $communityService->title }}</h1>

            @if ($communityService->verification_note)
                <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-sm text-amber-900">
                    <strong>Catatan Verifikator:</strong> {{ $communityService->verification_note }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pt-2 border-t border-slate-100 text-sm">
                <div>
                    <span class="block text-xs font-semibold text-slate-500 uppercase">Mitra Sasaran</span>
                    <span class="font-medium text-slate-900">{{ $communityService->partner_name ?: '-' }}</span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-slate-500 uppercase">Lokasi</span>
                    <span class="font-medium text-slate-900">{{ $communityService->location ?: '-' }}</span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-slate-500 uppercase">Periode</span>
                    <span class="font-medium text-slate-900">
                        @if ($communityService->start_date)
                            {{ $communityService->start_date->format('d M Y') }}
                            @if ($communityService->end_date)
                                – {{ $communityService->end_date->format('d M Y') }}
                            @endif
                        @else
                            {{ $communityService->year }}
                        @endif
                    </span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-slate-500 uppercase">Sumber Dana</span>
                    <span class="font-medium text-slate-900">{{ $communityService->funding_source ?: '-' }}</span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-slate-500 uppercase">Nominal Dana</span>
                    <span class="font-medium text-slate-900">
                        {{ $communityService->funding_amount ? 'Rp ' . number_format($communityService->funding_amount, 0, ',', '.') : '-' }}
                    </span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-slate-500 uppercase">Tautan Luaran</span>
                    @if ($communityService->output_url)
                        <a href="{{ $communityService->output_url }}" target="_blank" rel="noopener noreferrer"
                            class="font-semibold text-blue-600 hover:underline break-all">
                            Buka Tautan &rarr;
                        </a>
                    @else
                        <span class="text-slate-400">-</span>
                    @endif
                </div>
            </div>

            @if ($communityService->summary)
                <div class="pt-3 border-t border-slate-100">
                    <span class="block text-xs font-semibold text-slate-500 uppercase mb-1">Ringkasan Kegiatan</span>
                    <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $communityService->summary }}</p>
                </div>
            @endif
        </div>

        <!-- Tim Pelaksana & Lampiran -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-3">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-2.5">Tim Pelaksana</h2>
                <ul class="divide-y divide-slate-100 text-sm">
                    @foreach ($communityService->members as $member)
                        <li class="py-2.5 flex items-center justify-between gap-2">
                            <div>
                                <div class="font-semibold text-slate-900">{{ $member->member_name }}</div>
                                <div class="text-xs text-slate-500">
                                    {{ $memberTypeLabels[$member->member_type] ?? $member->member_type }}
                                    @if ($member->affiliation)
                                        &bull; {{ $member->affiliation }}
                                    @endif
                                </div>
                            </div>
                            <span
                                class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $member->role === 'ketua' ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $member->role === 'ketua' ? 'Ketua' : 'Anggota' }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-3">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-2.5">Berkas Lampiran</h2>
                <div class="space-y-2.5 text-sm">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3">
                        <span class="font-semibold text-slate-800">SK / Surat Tugas (PDF)</span>
                        @if ($communityService->sk_file)
                            <a href="{{ route('dosen.community-services.file', [$communityService, 'sk']) }}"
                                class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold">
                                Unduh
                            </a>
                        @else
                            <span class="text-xs text-slate-400">Tidak dilampirkan</span>
                        @endif
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3">
                        <span class="font-semibold text-slate-800">Laporan Akhir / Dokumentasi (PDF)</span>
                        @if ($communityService->report_file)
                            <a href="{{ route('dosen.community-services.file', [$communityService, 'report']) }}"
                                class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold">
                                Unduh
                            </a>
                        @else
                            <span class="text-xs text-slate-400">Tidak dilampirkan</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if (auth()->user()->isVerifikator() || auth()->user()->isAdminLppm())
            <!-- Panel Keputusan Validasi Verifikator -->
            <div class="bg-white rounded-2xl border border-amber-200 p-6 shadow-2xs space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-2.5">
                    Keputusan Validasi Verifikator
                </h2>

                @if ($errors->any())
                    <div class="rounded-xl bg-rose-50 border border-rose-200 p-3 text-sm text-rose-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('verification.community-services.verify', $communityService) }}"
                    class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-200 hover:bg-emerald-50/40 cursor-pointer">
                            <input type="radio" name="action" value="approve" checked class="text-emerald-600 focus:ring-emerald-500">
                            <span class="font-semibold text-sm text-emerald-800">Setujui Pengabdian</span>
                        </label>
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-200 hover:bg-amber-50/40 cursor-pointer">
                            <input type="radio" name="action" value="revision" class="text-amber-600 focus:ring-amber-500">
                            <span class="font-semibold text-sm text-amber-800">Minta Revisi</span>
                        </label>
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-200 hover:bg-rose-50/40 cursor-pointer">
                            <input type="radio" name="action" value="reject" class="text-rose-600 focus:ring-rose-500">
                            <span class="font-semibold text-sm text-rose-800">Tolak Usulan</span>
                        </label>
                    </div>

                    <div>
                        <label for="verify-notes" class="block text-sm font-semibold text-slate-700 mb-1">
                            Catatan Verifikator / Alasan Revisi
                        </label>
                        <textarea id="verify-notes" name="notes" rows="2"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">{{ old('notes', $communityService->verification_note) }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-blue-700 text-white font-semibold text-sm transition cursor-pointer">
                            Simpan Keputusan Validasi
                        </button>
                    </div>
                </form>
            </div>
        @endif

        <!-- Dialog Revisi Interaktif -->
        <x-revision-thread :target="$communityService" type="community_service" />
    </div>
@endsection
