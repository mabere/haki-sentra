@extends('layouts.app', ['title' => 'Edit Pengabdian Masyarakat', 'header' => 'Edit Pengabdian Masyarakat'])

@section('content')
    @php
        $defaultAffiliation = app_setting('institution_short_name', 'Universitas');
        $initialMembers = old(
            'members',
            $communityService->members->map(fn ($m) => [
                'member_name' => $m->member_name,
                'member_type' => $m->member_type,
                'role' => $m->role,
                'lecturer_id' => $m->lecturer_id,
                'affiliation' => $m->affiliation ?? $defaultAffiliation,
            ])->toArray()
        );
        if (empty($initialMembers)) {
            $initialMembers = [[
                'member_name' => auth()->user()->name,
                'member_type' => 'internal_lecturer',
                'role' => 'ketua',
                'lecturer_id' => auth()->user()->lecturer?->id,
                'affiliation' => $defaultAffiliation,
            ]];
        }
    @endphp

    <div class="max-w-4xl mx-auto space-y-6" x-data="{
        members: @js($initialMembers),
        addMember() {
            this.members.push({
                member_name: '',
                member_type: 'student',
                role: 'anggota',
                lecturer_id: '',
                affiliation: @js($defaultAffiliation),
            });
        },
        removeMember(index) {
            if (this.members.length > 1) {
                this.members.splice(index, 1);
            }
        }
    }">
        <div class="flex items-center justify-between gap-4">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Edit Data Pengabdian</h1>
            <a href="{{ route('dosen.community-services.show', $communityService) }}"
                class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                &larr; Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800 space-y-1">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('dosen.community-services.update', $communityService) }}"
            enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Informasi Kegiatan</h2>

                <div>
                    <label for="title" class="block text-sm font-semibold text-slate-700 mb-1">
                        Judul Kegiatan Pengabdian <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" required
                        value="{{ old('title', $communityService->title) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="scheme" class="block text-sm font-semibold text-slate-700 mb-1">
                            Skema <span class="text-rose-500">*</span>
                        </label>
                        <select id="scheme" name="scheme" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-600">
                            @foreach (\App\Models\CommunityService::SCHEME_LABELS as $key => $label)
                                <option value="{{ $key }}" @selected(old('scheme', $communityService->scheme) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="year" class="block text-sm font-semibold text-slate-700 mb-1">
                            Tahun <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" id="year" name="year" required min="2000" max="{{ date('Y') + 1 }}"
                            value="{{ old('year', $communityService->year) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>

                    <div>
                        <label for="funding_amount" class="block text-sm font-semibold text-slate-700 mb-1">
                            Nominal Dana (Rp)
                        </label>
                        <input type="number" id="funding_amount" name="funding_amount" min="0"
                            value="{{ old('funding_amount', $communityService->funding_amount) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="partner_name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Mitra Sasaran</label>
                        <input type="text" id="partner_name" name="partner_name"
                            value="{{ old('partner_name', $communityService->partner_name) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                    <div>
                        <label for="location" class="block text-sm font-semibold text-slate-700 mb-1">Lokasi Kegiatan</label>
                        <input type="text" id="location" name="location"
                            value="{{ old('location', $communityService->location) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="start_date" class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Mulai</label>
                        <input type="date" id="start_date" name="start_date"
                            value="{{ old('start_date', $communityService->start_date?->format('Y-m-d')) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Selesai</label>
                        <input type="date" id="end_date" name="end_date"
                            value="{{ old('end_date', $communityService->end_date?->format('Y-m-d')) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                    <div>
                        <label for="funding_source" class="block text-sm font-semibold text-slate-700 mb-1">Sumber Dana</label>
                        <input type="text" id="funding_source" name="funding_source"
                            value="{{ old('funding_source', $communityService->funding_source) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                </div>

                <div>
                    <label for="output_url" class="block text-sm font-semibold text-slate-700 mb-1">Tautan Luaran / Publikasi Berita</label>
                    <input type="url" id="output_url" name="output_url"
                        value="{{ old('output_url', $communityService->output_url) }}" placeholder="https://..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div>
                    <label for="summary" class="block text-sm font-semibold text-slate-700 mb-1">Ringkasan Kegiatan &amp; Dampak</label>
                    <textarea id="summary" name="summary" rows="3"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">{{ old('summary', $communityService->summary) }}</textarea>
                </div>
            </div>

            <!-- Tim Pelaksana -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-base font-bold text-slate-900">Tim Pelaksana</h2>
                    <button type="button" @click="addMember()"
                        class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold cursor-pointer">
                        + Tambah Anggota
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(member, index) in members" :key="index">
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                            <div class="sm:col-span-4">
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap *</label>
                                <input type="text" :name="`members[${index}][member_name]`" x-model="member.member_name" required
                                    class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm">
                            </div>
                            <div class="sm:col-span-3">
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                                <select :name="`members[${index}][member_type]`" x-model="member.member_type"
                                    class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm">
                                    <option value="internal_lecturer">Dosen Internal</option>
                                    <option value="student">Mahasiswa</option>
                                    <option value="external">Mitra / Eksternal</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Peran</label>
                                <select :name="`members[${index}][role]`" x-model="member.role"
                                    class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm">
                                    <option value="ketua">Ketua</option>
                                    <option value="anggota">Anggota</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Afiliasi</label>
                                <input type="text" :name="`members[${index}][affiliation]`" x-model="member.affiliation"
                                    class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm">
                            </div>
                            <div class="sm:col-span-1 flex justify-end">
                                <button type="button" @click="removeMember(index)" :disabled="members.length === 1"
                                    class="p-2 rounded-lg text-rose-600 hover:bg-rose-50 disabled:opacity-40 cursor-pointer"
                                    title="Hapus anggota">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Lampiran Opsional -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Ganti Berkas Lampiran (Opsional)</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="sk_file" class="block text-sm font-semibold text-slate-700 mb-1">SK / Surat Tugas (PDF)</label>
                        <input type="file" id="sk_file" name="sk_file" accept=".pdf"
                            class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold hover:file:bg-blue-100">
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $communityService->sk_file ? 'File tersimpan. Kosongkan jika tidak diganti.' : 'PDF, maks. 10 MB.' }}
                        </p>
                    </div>
                    <div>
                        <label for="report_file" class="block text-sm font-semibold text-slate-700 mb-1">Laporan Akhir / Dokumentasi (PDF)</label>
                        <input type="file" id="report_file" name="report_file" accept=".pdf"
                            class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold hover:file:bg-blue-100">
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $communityService->report_file ? 'File tersimpan. Kosongkan jika tidak diganti.' : 'PDF, maks. 10 MB.' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('dosen.community-services.show', $communityService) }}"
                    class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-sm hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-xs transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
