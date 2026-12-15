@extends('layouts.app', ['title' => 'Master Data', 'header' => 'Master Data & Konfigurasi Tarif'])

@section('content')
<div class="space-y-6" x-data="{
    activeTab: '{{ $tab }}',
    editModalOpen: false,
    schemeModalOpen: false,
    facultyModalOpen: false,
    editFacultyModalOpen: false,
    deptModalOpen: false,
    editDeptModalOpen: false,
    editScheme: {
        id: null,
        name: '',
        category: 'publication',
        tier: '',
        amount: 0,
        fiscal_year: {{ date('Y') }},
        description: '',
        is_active: true
    },
    editFaculty: {
        id: null,
        name: '',
        code: ''
    },
    editDept: {
        id: null,
        faculty_id: '',
        name: '',
        code: ''
    },
    openEdit(scheme) {
        this.editScheme = {
            id: scheme.id,
            name: scheme.name,
            category: scheme.category,
            tier: scheme.tier || '',
            amount: scheme.amount,
            fiscal_year: scheme.fiscal_year || {{ date('Y') }},
            description: scheme.description || '',
            is_active: Boolean(scheme.is_active)
        };
        this.editModalOpen = true;
    },
    openEditFaculty(faculty) {
        this.editFaculty = {
            id: faculty.id,
            name: faculty.name,
            code: faculty.code
        };
        this.editFacultyModalOpen = true;
    },
    openEditDept(dept) {
        this.editDept = {
            id: dept.id,
            faculty_id: dept.faculty_id,
            name: dept.name,
            code: dept.code
        };
        this.editDeptModalOpen = true;
    }
}">

    <!-- Header Title & Tab Switcher -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Master Data & Pengaturan Tarif LPPM</h1>
        </div>

        <!-- Tab Buttons -->
        <div class="flex items-center gap-1.5 p-1 bg-slate-200/80 rounded-xl text-sm font-semibold">
            <button type="button"
                    @if(incentive_enabled())
                        @click="activeTab = 'schemes'"
                        :class="activeTab === 'schemes' ? 'bg-white text-slate-900 font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-2 rounded-lg transition-all cursor-pointer"
                    @else
                        disabled
                        title="Modul insentif sedang dinonaktifkan di Pengaturan"
                        class="px-3.5 py-2 rounded-lg text-slate-400 bg-slate-100/80 opacity-75 cursor-not-allowed inline-flex items-center gap-1.5"
                    @endif>
                <span>Tarif &amp; Skema Insentif ({{ $stats['total_schemes'] }})</span>
                @if(!incentive_enabled())
                    <span class="px-1.5 py-0.5 rounded bg-slate-200 text-slate-600 text-sm font-semibold">Nonaktif</span>
                @endif
            </button>
            <button type="button"
                    @click="activeTab = 'faculties'"
                    class="px-3.5 py-2 rounded-lg transition-all cursor-pointer"
                    :class="activeTab === 'faculties' ? 'bg-white text-slate-900 font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900'">
                Fakultas &amp; Prodi ({{ $stats['total_departments'] }})
            </button>
        </div>
    </div>

    <!-- Metric Overview Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-sm font-semibold uppercase tracking-wider text-slate-400 block">Total Skema</span>
            <span class="text-2xl font-extrabold text-slate-900 mt-1 block">{{ $stats['total_schemes'] }}</span>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-sm font-semibold uppercase tracking-wider text-slate-400 block">Skema Aktif</span>
            <div class="flex items-center justify-between mt-1">
                <span class="text-2xl font-extrabold text-emerald-600">{{ $stats['active_schemes'] }}</span>
                <span class="px-2 py-0.5 rounded text-[10px] sm:text-sm font-bold bg-emerald-50 text-emerald-700">Tahun {{ date('Y') }}</span>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-sm font-semibold uppercase tracking-wider text-slate-400 block">Total Fakultas</span>
            <span class="text-2xl font-extrabold text-slate-900 mt-1 block">{{ $stats['total_faculties'] }}</span>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-sm font-semibold uppercase tracking-wider text-slate-400 block">Program Studi</span>
            <span class="text-2xl font-extrabold text-slate-900 mt-1 block">{{ $stats['total_departments'] }}</span>
        </div>
    </div>

    <!-- TAB 1: Skema & Tarif Insentif -->
    <div x-show="activeTab === 'schemes'" @if(!incentive_enabled()) style="display: none;" @endif class="space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900">Daftar Skema & Besaran Insentif Luaran Dosen</h3>
                </div>

                <button type="button"
                        @click="schemeModalOpen = true"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-md shadow-indigo-600/20 transition shrink-0 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Tarif Baru</span>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full lg:table-fixed text-left text-sm text-slate-700">
                    <thead class="bg-slate-50 border-b border-slate-200/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="py-3 px-3 w-12 text-center">No</th>
                            <th scope="col" class="py-3 px-4 w-[28%]">Nama Skema Insentif</th>
                            <th scope="col" class="py-3 px-3 w-[14%]">Kategori</th>
                            <th scope="col" class="py-3 px-3 w-[11%]">Tier</th>
                            <th scope="col" class="py-3 px-3 w-[15%] text-right">Nominal Tarif</th>
                            <th scope="col" class="py-3 px-2 w-[8%] text-center">Tahun</th>
                            <th scope="col" class="py-3 px-2 w-[9%] text-center">Status</th>
                            <th scope="col" class="py-3 px-3 w-[11%] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($schemes as $index => $scheme)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-3 text-center align-top text-slate-400 font-semibold tabular-nums">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4 align-top">
                                <p class="font-bold text-slate-900 leading-snug break-words">{{ $scheme->name }}</p>
                                @if($scheme->description)
                                    <p class="text-xs text-slate-500 mt-0.5 leading-snug break-words">{{ $scheme->description }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 align-top">
                                @if($scheme->category === 'publication')
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        Publikasi
                                    </span>
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Karya KI
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 align-top">
                                <span class="inline-block font-mono font-semibold text-slate-800 bg-slate-100 px-2 py-0.5 rounded text-xs break-words">
                                    {{ $scheme->tier ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-right align-top whitespace-nowrap">
                                <span class="font-extrabold text-sm text-indigo-700 tabular-nums">
                                    Rp {{ number_format($scheme->amount, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="py-3.5 px-2 text-center align-top font-semibold text-xs text-slate-600 tabular-nums">
                                {{ $scheme->fiscal_year ?? date('Y') }}
                            </td>
                            <td class="py-3.5 px-2 text-center align-top">
                                @if($scheme->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-right align-top whitespace-nowrap">
                                @php
                                    $schemePayload = [
                                        'id' => $scheme->id,
                                        'name' => $scheme->name,
                                        'category' => $scheme->category,
                                        'tier' => $scheme->tier,
                                        'amount' => $scheme->amount,
                                        'fiscal_year' => $scheme->fiscal_year,
                                        'description' => $scheme->description,
                                        'is_active' => (bool) $scheme->is_active,
                                    ];
                                @endphp
                                <div class="inline-flex items-center gap-1">
                                    <button type="button"
                                            @click='openEdit(@json($schemePayload))'
                                            class="px-2 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 font-semibold text-xs transition cursor-pointer">
                                        Edit
                                    </button>

                                    <form method="POST" action="{{ route('admin.master.scheme.destroy', $scheme) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus skema insentif ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold text-xs transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-sm text-slate-400">
                                Belum ada skema tarif insentif terdaftar.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 2: Fakultas & Program Studi -->
    <div x-show="activeTab === 'faculties'" @if(incentive_enabled()) style="display: none;" @endif class="grid grid-cols-1 md:grid-cols-12 gap-5">
        <!-- Fakultas Section -->
        <div class="md:col-span-5 bg-white rounded-2xl border border-slate-200 shadow-xs p-5 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900">Daftar Fakultas</h3>
                    <p class="text-sm text-slate-500">{{ $faculties->count() }} Fakultas terdaftar</p>
                </div>
                <button type="button"
                        @click="facultyModalOpen = true"
                        class="px-3 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm transition cursor-pointer">
                    + Fakultas
                </button>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($faculties as $fac)
                @php
                    $facPayload = ['id' => $fac->id, 'name' => $fac->name, 'code' => $fac->code];
                @endphp
                <div class="py-3 flex items-center justify-between gap-3 text-sm">
                    <div class="min-w-0">
                        <span class="font-bold text-slate-900 block truncate">{{ $fac->name }}</span>
                        <span class="text-slate-400 font-mono text-sm">Kode: {{ $fac->code }} &bull; {{ $fac->departments->count() }} Prodi</span>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button"
                                @click='openEditFaculty(@json($facPayload))'
                                class="px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 font-semibold text-sm transition cursor-pointer">
                            Edit
                        </button>
                        <form method="POST" action="{{ route('admin.master.faculty.destroy', $fac) }}"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus fakultas ini?');"
                              class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold text-sm transition cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="py-8 text-center text-sm text-slate-400">Belum ada fakultas terdaftar.</div>
                @endforelse
            </div>
        </div>

        <!-- Program Studi Section -->
        <div class="md:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-xs p-5 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900">Daftar Program Studi / Jurusan</h3>
                    <p class="text-sm text-slate-500">{{ $departments->count() }} Program studi aktif</p>
                </div>
                <button type="button"
                        @click="deptModalOpen = true"
                        class="px-3 py-1.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-semibold text-sm transition cursor-pointer">
                    + Program Studi
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full lg:table-fixed text-left text-sm text-slate-700">
                    <thead class="bg-slate-50 border-b border-slate-200/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="py-2.5 px-3 w-[14%]">Kode</th>
                            <th scope="col" class="py-2.5 px-3 w-[36%]">Program Studi</th>
                            <th scope="col" class="py-2.5 px-3 w-[30%]">Fakultas</th>
                            <th scope="col" class="py-2.5 px-3 w-[20%] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($departments as $dept)
                        @php
                            $deptPayload = ['id' => $dept->id, 'faculty_id' => $dept->faculty_id, 'name' => $dept->name, 'code' => $dept->code];
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-3 align-top font-mono font-bold text-xs text-purple-700 break-all">{{ $dept->code }}</td>
                            <td class="py-3 px-3 align-top font-semibold text-slate-900 leading-snug break-words">{{ $dept->name }}</td>
                            <td class="py-3 px-3 align-top text-xs text-slate-500 leading-snug break-words">{{ $dept->faculty->name ?? '-' }}</td>
                            <td class="py-3 px-3 text-right align-top whitespace-nowrap">
                                <div class="inline-flex items-center gap-1">
                                    <button type="button"
                                            @click='openEditDept(@json($deptPayload))'
                                            class="px-2 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 font-semibold text-xs transition cursor-pointer">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('admin.master.department.destroy', $dept) }}"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus program studi ini?');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold text-xs transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-sm text-slate-400">Belum ada program studi terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH SKEMA BARU -->
    <div x-show="schemeModalOpen" x-cloak role="dialog" aria-modal="true" @keydown.escape.window="schemeModalOpen = false" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 overflow-y-auto" style="display: none;">
        <div class="bg-white rounded-2xl border border-slate-200 max-w-xl w-full p-6 sm:p-7 shadow-2xl space-y-5 max-h-[90vh] overflow-y-auto" @click.outside="schemeModalOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
                <h3 class="text-sm font-bold text-slate-900">Tambah Skema Tarif Insentif Baru</h3>
                <button type="button" @click="schemeModalOpen = false" aria-label="Tutup modal" class="text-slate-400 hover:text-slate-600 text-lg cursor-pointer">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin.master.scheme.store') }}" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Nama Skema Insentif *</label>
                    <input type="text" name="name" required
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">Kategori Luaran *</label>
                        <select name="category" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                            <option value="publication">Publikasi Ilmiah</option>
                            <option value="ipr">Hak Kekayaan Intelektual (HKI)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">Tier / Tingkat</label>
                        <input type="text" name="tier" placeholder="Q1, S1, paten_granted"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">Nominal Insentif (Rp) *</label>
                        <input type="number" name="amount" min="0" step="50000" required
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-bold text-indigo-700 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">Tahun Anggaran *</label>
                        <input type="number" name="fiscal_year" value="{{ date('Y') }}" min="2020" max="2050" required
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Keterangan / Kriteria Tambahan</label>
                    <textarea name="description" rows="2"
                              class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition"></textarea>
                </div>

                <div class="flex items-center gap-2.5 pt-1.5">
                    <input type="checkbox" name="is_active" id="scheme_active" value="1" checked class="w-4 h-4 rounded text-indigo-600 focus:ring-indigo-500">
                    <label for="scheme_active" class="font-semibold text-slate-700 cursor-pointer">Aktifkan skema ini untuk klaim dosen</label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" @click="schemeModalOpen = false" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold shadow-md shadow-indigo-600/30 transition cursor-pointer">Simpan Tarif Baru</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT SKEMA -->
    <div x-show="editModalOpen" x-cloak role="dialog" aria-modal="true" @keydown.escape.window="editModalOpen = false" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 overflow-y-auto" style="display: none;">
        <div class="bg-white rounded-2xl border border-slate-200 max-w-xl w-full p-6 sm:p-7 shadow-2xl space-y-5 max-h-[90vh] overflow-y-auto" @click.outside="editModalOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
                <h3 class="text-sm font-bold text-slate-900">Edit Skema Tarif Insentif</h3>
                <button type="button" @click="editModalOpen = false" aria-label="Tutup modal" class="text-slate-400 hover:text-slate-600 text-lg cursor-pointer">&times;</button>
            </div>

            <form method="POST" :action="`{{ url('admin/master-data/skema') }}/${editScheme.id}`" class="space-y-4 text-sm">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Nama Skema Insentif *</label>
                    <input type="text" name="name" x-model="editScheme.name" required
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">Kategori Luaran *</label>
                        <select name="category" x-model="editScheme.category" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                            <option value="publication">Publikasi Ilmiah</option>
                            <option value="ipr">Hak Kekayaan Intelektual (HKI)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">Tier / Tingkat</label>
                        <input type="text" name="tier" x-model="editScheme.tier"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">Nominal Insentif (Rp) *</label>
                        <input type="number" name="amount" min="0" step="50000" x-model="editScheme.amount" required
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-bold text-indigo-700 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">Tahun Anggaran *</label>
                        <input type="number" name="fiscal_year" x-model="editScheme.fiscal_year" min="2020" max="2050" required
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Keterangan / Kriteria Tambahan</label>
                    <textarea name="description" rows="2" x-model="editScheme.description"
                              class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-hidden transition"></textarea>
                </div>

                <div class="flex items-center gap-2.5 pt-1.5">
                    <input type="checkbox" name="is_active" id="edit_scheme_active" value="1" x-model="editScheme.is_active" class="w-4 h-4 rounded text-indigo-600 focus:ring-indigo-500">
                    <label for="edit_scheme_active" class="font-semibold text-slate-700 cursor-pointer">Aktifkan skema ini untuk klaim dosen</label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" @click="editModalOpen = false" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold shadow-md shadow-indigo-600/30 transition cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL TAMBAH FAKULTAS -->
    <div x-show="facultyModalOpen" x-cloak role="dialog" aria-modal="true" @keydown.escape.window="facultyModalOpen = false" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 overflow-y-auto" style="display: none;">
        <div class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto" @click.outside="facultyModalOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-bold text-slate-900">Tambah Fakultas Baru</h3>
                <button type="button" @click="facultyModalOpen = false" aria-label="Tutup modal" class="text-slate-400 hover:text-slate-600 cursor-pointer">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.master.faculty.store') }}" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Nama Fakultas *</label>
                    <input type="text" name="name" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 outline-hidden transition">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Kode Singkatan *</label>
                    <input type="text" name="code" required placeholder="FIP" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-mono uppercase text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 outline-hidden transition">
                </div>
                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="facultyModalOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-xs transition cursor-pointer">Simpan Fakultas</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL TAMBAH PROGRAM STUDI -->
    <div x-show="deptModalOpen" x-cloak role="dialog" aria-modal="true" @keydown.escape.window="deptModalOpen = false" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 overflow-y-auto" style="display: none;">
        <div class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto" @click.outside="deptModalOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-bold text-slate-900">Tambah Program Studi Baru</h3>
                <button type="button" @click="deptModalOpen = false" aria-label="Tutup modal" class="text-slate-400 hover:text-slate-600 cursor-pointer">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.master.department.store') }}" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Pilih Fakultas *</label>
                    <select name="faculty_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-purple-500/20 focus:border-purple-600 outline-hidden transition">
                        @foreach($faculties as $f)
                            <option value="{{ $f->id }}">{{ $f->name }} ({{ $f->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Nama Program Studi *</label>
                    <input type="text" name="name" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-purple-500/20 focus:border-purple-600 outline-hidden transition">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Kode Prodi *</label>
                    <input type="text" name="code" required placeholder="PBI" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-mono uppercase text-slate-900 focus:bg-white focus:ring-2 focus:ring-purple-500/20 focus:border-purple-600 outline-hidden transition">
                </div>
                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="deptModalOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl shadow-xs transition cursor-pointer">Simpan Prodi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT FAKULTAS -->
    <div x-show="editFacultyModalOpen" x-cloak role="dialog" aria-modal="true" @keydown.escape.window="editFacultyModalOpen = false" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 overflow-y-auto" style="display: none;">
        <div class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto" @click.outside="editFacultyModalOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-bold text-slate-900">Edit Fakultas</h3>
                <button type="button" @click="editFacultyModalOpen = false" aria-label="Tutup modal" class="text-slate-400 hover:text-slate-600 cursor-pointer">&times;</button>
            </div>
            <form method="POST" :action="`{{ url('admin/master-data/fakultas') }}/${editFaculty.id}`" class="space-y-4 text-sm">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Nama Fakultas *</label>
                    <input type="text" name="name" x-model="editFaculty.name" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 outline-hidden transition">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Kode Singkatan *</label>
                    <input type="text" name="code" x-model="editFaculty.code" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-mono uppercase text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 outline-hidden transition">
                </div>
                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="editFacultyModalOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-xs transition cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT PROGRAM STUDI -->
    <div x-show="editDeptModalOpen" x-cloak role="dialog" aria-modal="true" @keydown.escape.window="editDeptModalOpen = false" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 overflow-y-auto" style="display: none;">
        <div class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto" @click.outside="editDeptModalOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-bold text-slate-900">Edit Program Studi</h3>
                <button type="button" @click="editDeptModalOpen = false" aria-label="Tutup modal" class="text-slate-400 hover:text-slate-600 cursor-pointer">&times;</button>
            </div>
            <form method="POST" :action="`{{ url('admin/master-data/prodi') }}/${editDept.id}`" class="space-y-4 text-sm">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Pilih Fakultas *</label>
                    <select name="faculty_id" x-model="editDept.faculty_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-purple-500/20 focus:border-purple-600 outline-hidden transition">
                        @foreach($faculties as $f)
                            <option value="{{ $f->id }}">{{ $f->name }} ({{ $f->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Nama Program Studi *</label>
                    <input type="text" name="name" x-model="editDept.name" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-purple-500/20 focus:border-purple-600 outline-hidden transition">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Kode Prodi *</label>
                    <input type="text" name="code" x-model="editDept.code" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-mono uppercase text-slate-900 focus:bg-white focus:ring-2 focus:ring-purple-500/20 focus:border-purple-600 outline-hidden transition">
                </div>
                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="editDeptModalOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl shadow-xs transition cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
