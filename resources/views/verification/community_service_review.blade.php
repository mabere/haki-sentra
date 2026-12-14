@extends('layouts.app', ['title' => 'Tinjau Pengabdian Masyarakat', 'header' => 'Tinjau Pengabdian Masyarakat'])

@section('content')
    @php
        $memberTypeLabels = [
            'internal_lecturer' => 'Dosen',
            'student' => 'Mahasiswa',
            'external' => 'Mitra / Eksternal',
        ];
    @endphp

    <div class="max-w-5xl mx-auto space-y-6">
        <div class="flex items-center justify-between gap-3">
            <a href="{{ route('verification.community-services.index') }}"
                class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                &larr; Kembali ke Antrian
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left Details -->
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                            {{ $communityService->scheme_label }}
                        </span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                            {{ $communityService->year }}
                        </span>
                    </div>

                    <h1 class="text-xl font-bold text-slate-900 leading-snug">{{ $communityService->title }}</h1>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-slate-100 text-sm">
                        <div>
                            <span class="block text-xs font-semibold text-slate-500 uppercase">Pengusul</span>
                            <span class="font-medium text-slate-900">{{ $communityService->user->name ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-slate-500 uppercase">Program Studi</span>
                            <span class="font-medium text-slate-900">{{ $communityService->user?->lecturer?->department?->name ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-slate-500 uppercase">Mitra Sasaran</span>
                            <span class="font-medium text-slate-900">{{ $communityService->partner_name ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-slate-500 uppercase">Lokasi</span>
                            <span class="font-medium text-slate-900">{{ $communityService->location ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-slate-500 uppercase">Sumber / Nominal Dana</span>
                            <span class="font-medium text-slate-900">
                                {{ $communityService->funding_source ?: '-' }}
                                @if ($communityService->funding_amount)
                                    (Rp {{ number_format($communityService->funding_amount, 0, ',', '.') }})
                                @endif
                            </span>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-slate-500 uppercase">Tautan Luaran</span>
                            @if ($communityService->output_url)
                                <a href="{{ $communityService->output_url }}" target="_blank" rel="noopener noreferrer"
                                    class="font-semibold text-blue-600 hover:underline">Buka Tautan &rarr;</a>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </div>
                    </div>

                    @if ($communityService->summary)
                        <div class="pt-3 border-t border-slate-100">
                            <span class="block text-xs font-semibold text-slate-500 uppercase mb-1">Ringkasan</span>
                            <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $communityService->summary }}</p>
                        </div>
                    @endif
                </div>

                <!-- Tim & Berkas -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
                    <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-2.5">Tim Pelaksana</h2>
                    <ul class="divide-y divide-slate-100 text-sm">
                        @foreach ($communityService->members as $member)
                            <li class="py-2 flex items-center justify-between gap-2">
                                <div>
                                    <span class="font-semibold text-slate-900">{{ $member->member_name }}</span>
                                    <span class="text-xs text-slate-500 ml-1">({{ $memberTypeLabels[$member->member_type] ?? $member->member_type }})</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                    {{ $member->role === 'ketua' ? 'Ketua' : 'Anggota' }}
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-2.5 pt-2">Berkas Lampiran</h2>
                    <div class="space-y-2 text-sm">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                            <span class="font-semibold text-slate-800">SK / Surat Tugas (PDF)</span>
                            @if ($communityService->sk_file)
                                <a href="{{ route('dosen.community-services.file', [$communityService, 'sk']) }}"
                                    class="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                                    Unduh
                                </a>
                            @else
                                <span class="text-xs text-slate-400">Tidak dilampirkan</span>
                            @endif
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                            <span class="font-semibold text-slate-800">Laporan Akhir (PDF)</span>
                            @if ($communityService->report_file)
                                <a href="{{ route('dosen.community-services.file', [$communityService, 'report']) }}"
                                    class="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                                    Unduh
                                </a>
                            @else
                                <span class="text-xs text-slate-400">Tidak dilampirkan</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Decision Panel -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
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
                        <div class="space-y-2.5">
                            <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-emerald-50/40 cursor-pointer">
                                <input type="radio" name="action" value="approve" checked class="text-emerald-600 focus:ring-emerald-500">
                                <span class="font-semibold text-sm text-emerald-800">Setujui Pengabdian</span>
                            </label>
                            <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-amber-50/40 cursor-pointer">
                                <input type="radio" name="action" value="revision" class="text-amber-600 focus:ring-amber-500">
                                <span class="font-semibold text-sm text-amber-800">Minta Revisi</span>
                            </label>
                            <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-rose-50/40 cursor-pointer">
                                <input type="radio" name="action" value="reject" class="text-rose-600 focus:ring-rose-500">
                                <span class="font-semibold text-sm text-rose-800">Tolak Usulan</span>
                            </label>
                        </div>

                        <div>
                            <label for="notes" class="block text-sm font-semibold text-slate-700 mb-1">
                                Catatan Verifikator / Alasan Revisi
                            </label>
                            <textarea id="notes" name="notes" rows="3"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">{{ old('notes', $communityService->verification_note) }}</textarea>
                        </div>

                        <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-blue-700 text-white font-semibold text-sm transition cursor-pointer">
                            Simpan Keputusan Validasi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <x-revision-thread :target="$communityService" type="community_service" />
    </div>
@endsection
