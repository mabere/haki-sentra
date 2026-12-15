<?php

/**
 * @copyright Copyright (c) 2026 Ramli (ramli.baharuddin@gmail.com)
 * @license   All Rights Reserved
 */

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RoleManagementController extends Controller
{
    /**
     * Display user role management page (Admin LPPM only).
     */
    public function index(Request $request)
    {
        $roles = Role::withCount('users')->get()->sortBy(function (Role $role) {
            $pos = array_search($role->slug, Role::PRIORITY_ORDER, true);

            return $pos === false ? 99 : $pos;
        })->values();

        $query = User::with(['roles', 'lecturer.department']);

        if ($request->filled('q')) {
            $search = trim($request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('lecturer', function ($lq) use ($search) {
                        $lq->where('nidn', 'like', "%{$search}%")
                            ->orWhere('nip', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('role') && $request->input('role') !== 'all') {
            $roleSlug = $request->input('role');
            $query->where(function ($q) use ($roleSlug) {
                $q->whereHas('roles', fn ($rq) => $rq->where('slug', $roleSlug))
                    ->orWhere('role', $roleSlug);
            });
        }

        $users = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.roles_index', compact('users', 'roles'));
    }

    /**
     * Sync roles assigned to a specific user (Admin LPPM only).
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['required', 'string', 'exists:roles,slug'],
        ], [
            'roles.required' => 'Pilih minimal satu role untuk pengguna.',
            'roles.min' => 'Pengguna wajib memiliki minimal satu role.',
            'roles.*.exists' => 'Role yang dipilih tidak valid.',
        ]);

        $selectedRoles = array_values(array_unique($validated['roles']));

        // Prevent current admin from revoking their own admin_lppm access
        if ($user->id === Auth::id() && !in_array('admin_lppm', $selectedRoles, true)) {
            return redirect()->route('admin.roles.index')
                ->withErrors(['roles' => 'Anda tidak dapat mencabut role Admin Sentra KI dari akun Anda sendiri.']);
        }

        $user->syncRoles($selectedRoles);

        if ($user->id !== Auth::id()) {
            try {
                DB::table('sessions')->where('user_id', $user->id)->delete();
            } catch (\Throwable $e) {
                // Ignore if sessions table is not used by the active session driver
            }
        }

        $roleNames = Role::whereIn('slug', $selectedRoles)->pluck('name')->implode(', ');

        return redirect()->route('admin.roles.index')
            ->with('success', "Role untuk {$user->name} berhasil diperbarui ({$roleNames}).");
    }
}
