<?php

/**
 * @copyright Copyright (c) 2026 Ramli (ramli.baharuddin@gmail.com)
 * @license   All Rights Reserved
 */

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\Lecturer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Show login form.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Handle login submission.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login_id' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login_id.required' => 'Email atau NIDN wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $loginId = trim($credentials['login_id']);
        $throttleKey = Str::transliterate(Str::lower($loginId).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'login_id' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        $password = $credentials['password'];
        $remember = $request->boolean('remember');

        $email = null;

        // Check if loginId is an email
        if (filter_var($loginId, FILTER_VALIDATE_EMAIL)) {
            $email = $loginId;
        } else {
            // Find by NIDN or NIP in lecturers table
            $lecturer = Lecturer::where('nidn', $loginId)
                ->orWhere('nip', $loginId)
                ->first();

            if ($lecturer && $lecturer->user) {
                $email = $lecturer->user->email;
            }
        }

        if (!$email || !Auth::attempt(['email' => $email, 'password' => $password], $remember)) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'login_id' => 'Kombinasi Email/NIDN dan kata sandi yang Anda masukkan tidak sesuai.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'login_id' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi admin LPPM.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
    }

    /**
     * Show self-registration form for dosen.
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $faculties = Faculty::with(['departments' => fn ($q) => $q->orderBy('name')])
            ->orderBy('name')
            ->get();

        return view('auth.register', compact('faculties'));
    }

    /**
     * Handle self-registration and assign the dosen role automatically.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'nidn' => ['nullable', 'string', 'max:20', 'unique:lecturers,nidn'],
            'department_id' => ['required', 'exists:departments,id'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'max:128', Password::defaults(), 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar di sistem.',
            'nidn.unique' => 'NIDN ini sudah terdaftar di sistem.',
            'department_id.required' => 'Program studi wajib dipilih.',
            'department_id.exists' => 'Program studi yang dipilih tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'password' => Hash::make($validated['password']),
                'role' => 'dosen',
                'phone' => !empty($validated['phone']) ? trim($validated['phone']) : null,
                'is_active' => true,
            ]);

            Lecturer::create([
                'user_id' => $user->id,
                'department_id' => $validated['department_id'],
                'nidn' => !empty($validated['nidn']) ? trim($validated['nidn']) : null,
                'academic_rank' => 'Tenaga Pengajar',
                'phone' => !empty($validated['phone']) ? trim($validated['phone']) : null,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang, ' . $user->name . '.');
    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'Anda telah berhasil keluar dari sistem.');
    }
}

