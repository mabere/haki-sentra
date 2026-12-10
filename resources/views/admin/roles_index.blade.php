@extends('layouts.app', ['title' => 'Manajemen Role Pengguna', 'header' => 'Manajemen Role Pengguna'])

@section('content')
    @php
        $roleBadges = [
            'admin_lppm' => 'bg-blue-50 text-blue-700 border-blue-200',
            'pimpinan' => 'bg-purple-50 text-purple-700 border-purple-200',
            'verifikator' => 'bg-amber-50 text-amber-700 border-amber-200',
            'dosen' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        ];
    @endphp

    <div class="space-y-6" x-data="{
        editModalOpen: false,
        editAction: '',
        editUserName: '',
        editUserEmail: '',
        editIsSelf: false,
        selectedRoles: [],
        openEditModal(user) {
            this.editAction = user.updateUrl;
            this.editUserName = user.name;
            this.editUserEmail = user.email;
            this.editIsSelf = user.isSelf;
            this.selectedRoles = [...user.roles];
            this.editModalOpen = true;
        }
    }">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Manajemen Role Pengguna</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Atur satu atau beberapa role sekaligus per pengguna (misalnya Dosen yang juga menjabat Pimpinan / Kepala LPPM).
                </p>
            </div>
        </div>

        @if ($errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Summary Cards per Role -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($roles as $role)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $roleBadges[$role->slug] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                            {{ $role->name }}
                        </span>
                        <span class="text-xl font-extrabold text-slate-900">{{ $role->users_count }}</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">{{ $role->description }}</p>
                </div>
            @endforeach
        </div>

        <!-- Search & Filter Bar -->
        <form method="GET" action="{{ route('admin.roles.index') }}"
            class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="Cari nama, email, atau NIDN/NIP pengguna..."
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
            </div>
            <div class="sm:w-56">
                <select name="role"
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                    <option value="all">Semua Role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->slug }}" @selected(request('role') === $role->slug)>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                    class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition cursor-pointer">
                    Filter
                </button>
                @if (request()->filled('q') || (request()->filled('role') && request('role') !== 'all'))
                    <a href="{{ route('admin.roles.index') }}"
                        class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Users Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-slate-600 font-semibold text-left">
                        <tr>
                            <th class="px-5 py-3.5">Pengguna</th>
                            <th class="px-5 py-3.5">Unit / NIDN</th>
                            <th class="px-5 py-3.5">Role Aktif</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $item)
                            @php
                                $assignedSlugs = $item->roleSlugs();
                                $userPayload = [
                                    'name' => $item->name,
                                    'email' => $item->email,
                                    'roles' => $assignedSlugs,
                                    'isSelf' => $item->id === auth()->id(),
                                    'updateUrl' => route('admin.roles.update', $item),
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ $item->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $item->email }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">
                                    @if ($item->lecturer)
                                        <div class="font-medium text-slate-800">
                                            {{ $item->lecturer->department->name ?? '-' }}
                                        </div>
                                        <div class="text-xs text-slate-500 font-mono">
                                            NIDN: {{ $item->lecturer->nidn ?? '-' }}
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">Akun Non-Dosen</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($roles as $r)
                                            @if (in_array($r->slug, $assignedSlugs, true))
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $roleBadges[$r->slug] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                                    {{ $r->name }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    @if ($item->is_active)
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Aktif
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <button type="button" @click='openEditModal(@json($userPayload))'
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-blue-700 text-white text-xs font-semibold transition cursor-pointer">
                                        <span>Atur Role</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                    Tidak ada pengguna yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-100">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

        <!-- Edit Role Modal -->
        <div x-show="editModalOpen" x-transition.opacity
            class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
            style="display: none;" @keydown.escape.window="editModalOpen = false">
            <div @click.away="editModalOpen = false"
                class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-5">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3.5">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Atur Role Pengguna</h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            <span class="font-semibold text-slate-700" x-text="editUserName"></span>
                            (<span x-text="editUserEmail"></span>)
                        </p>
                    </div>
                    <button type="button" @click="editModalOpen = false"
                        class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form method="POST" :action="editAction" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="space-y-2.5">
                        @foreach ($roles as $role)
                            <label
                                class="flex items-start gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer transition">
                                <input type="checkbox" name="roles[]" value="{{ $role->slug }}"
                                    x-model="selectedRoles"
                                    :disabled="editIsSelf && '{{ $role->slug }}' === 'admin_lppm'"
                                    class="mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <div class="space-y-0.5">
                                    <div class="text-sm font-semibold text-slate-900">{{ $role->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $role->description }}</div>
                                </div>
                            </label>
                        @endforeach

                        <template x-if="editIsSelf">
                            <div>
                                <input type="hidden" name="roles[]" value="admin_lppm">
                                <p class="text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-xl p-2.5">
                                    Role <strong>Admin Sentra KI</strong> pada akun Anda sendiri terkunci agar Anda tidak kehilangan akses admin.
                                </p>
                            </div>
                        </template>
                    </div>

                    <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" @click="editModalOpen = false"
                            class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" :disabled="selectedRoles.length === 0"
                            class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-sm font-semibold transition cursor-pointer">
                            Simpan Role
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
