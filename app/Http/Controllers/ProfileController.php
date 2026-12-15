<?php

/**
 * @copyright Copyright (c) 2026 Ramli (ramli.baharuddin@gmail.com)
 * @license   All Rights Reserved
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Tampilkan form edit profil pengguna.
     */
    public function edit()
    {
        $user = auth()->user()->load('lecturer.department.faculty');

        return view('profile.edit', compact('user'));
    }

    /**
     * Simpan pembaruan profil dan foto pengguna.
     */
    public function update(Request $request, \App\Services\AcademicProfileSyncService $syncService)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:12', 'max:128', Password::defaults(), 'confirmed'],
        ];

        if ($user->lecturer) {
            $rules['nidn'] = ['nullable', 'string', 'max:20', Rule::unique('lecturers', 'nidn')->ignore($user->lecturer->id)];
            $rules['nip'] = ['nullable', 'string', 'max:30', Rule::unique('lecturers', 'nip')->ignore($user->lecturer->id)];
            $rules['front_title'] = ['nullable', 'string', 'max:30'];
            $rules['back_title'] = ['nullable', 'string', 'max:30'];
            $rules['academic_rank'] = ['nullable', 'string', 'max:50'];
            $rules['sinta_id'] = ['nullable', 'string', 'max:50'];
            $rules['scopus_id'] = ['nullable', 'string', 'max:50'];
            $rules['google_scholar_id'] = ['nullable', 'string', 'max:50'];
            $rules['orcid_id'] = ['nullable', 'string', 'max:50'];
        }

        $validated = $request->validate($rules);

        $oldPhotos = [];
        $newPhotoPath = null;
        if ($request->hasFile('photo')) {
            if ($user->photo) {
                $oldPhotos[] = $user->photo;
            }
            if ($user->avatar && $user->avatar !== $user->photo) {
                $oldPhotos[] = $user->avatar;
            }
            $newPhotoPath = $request->file('photo')->store('photos', 'public');
        }

        $passwordChanged = !empty($validated['password']);

        try {
            DB::transaction(function () use ($user, $validated, $newPhotoPath, $passwordChanged, $oldPhotos) {
                if ($newPhotoPath !== null) {
                    $user->photo = $newPhotoPath;
                    $user->avatar = $newPhotoPath;
                }

                $user->name = $validated['name'];
                $user->email = $validated['email'];
                $user->phone = $validated['phone'] ?? null;

                if ($passwordChanged) {
                    $user->password = Hash::make($validated['password']);
                }

                $user->save();

                if ($user->lecturer) {
                    $user->lecturer->update([
                        'nidn' => $validated['nidn'] ?? null,
                        'nip' => $validated['nip'] ?? null,
                        'front_title' => $validated['front_title'] ?? null,
                        'back_title' => $validated['back_title'] ?? null,
                        'academic_rank' => $validated['academic_rank'] ?? null,
                        'sinta_id' => $validated['sinta_id'] ?? null,
                        'scopus_id' => $validated['scopus_id'] ?? null,
                        'google_scholar_id' => $validated['google_scholar_id'] ?? null,
                        'orcid_id' => $validated['orcid_id'] ?? null,
                        'phone' => $validated['phone'] ?? null,
                    ]);
                }

                DB::afterCommit(function () use ($oldPhotos) {
                    foreach ($oldPhotos as $oldPath) {
                        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                            Storage::disk('public')->delete($oldPath);
                        }
                    }
                });
            });
        } catch (\Throwable $e) {
            if ($newPhotoPath && Storage::disk('public')->exists($newPhotoPath)) {
                Storage::disk('public')->delete($newPhotoPath);
            }
            throw $e;
        }

        if ($passwordChanged) {
            $request->session()->regenerate();
        }

        $syncMsg = '';
        if ($user->lecturer && $request->input('action') === 'save_and_sync') {
            $rateKey = 'academic-sync:' . $user->id;
            if (RateLimiter::tooManyAttempts($rateKey, 10)) {
                $seconds = RateLimiter::availableIn($rateKey);
                $syncMsg = " Sinkronisasi ditunda karena batas frekuensi tercapai (coba lagi dalam {$seconds} detik).";
            } else {
                RateLimiter::hit($rateKey, 60);
                $syncRes = $syncService->sync($user->lecturer);
                $syncMsg = ' ' . $syncRes['message'];
            }
        }

        return redirect()->route('profile.edit')->with('success', 'Profil dan foto pengguna berhasil diperbarui.' . $syncMsg);
    }

    /**
     * Sinkronkan profil akademik dosen dengan SINTA & Google Scholar.
     */
    public function syncAcademic(\App\Services\AcademicProfileSyncService $syncService)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        if (!$user->lecturer) {
            return redirect()->route('profile.edit')->with('error', 'Profil dosen tidak ditemukan.');
        }

        $res = $syncService->sync($user->lecturer);

        return redirect()->route('profile.edit')->with('success', $res['message']);
    }
}
