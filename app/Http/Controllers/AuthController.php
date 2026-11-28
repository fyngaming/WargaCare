<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman formulir login.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('warga.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi login warga/admin menggunakan nomor WhatsApp.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'no_hp' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'no_hp.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('no_hp', $credentials['no_hp'])->first();

        // Validasi keberadaan user dan kecocokan password
        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'no_hp' => 'Nomor WhatsApp atau password yang Anda masukkan salah.',
            ]);
        }

        // Validasi status akun
        if ($user->isPending()) {
            throw ValidationException::withMessages([
                'no_hp' => 'Akun Anda sedang menunggu persetujuan pengurus RT/RW. Silakan hubungi pengurus setempat.',
            ]);
        }

        if ($user->isNonaktif()) {
            throw ValidationException::withMessages([
                'no_hp' => 'Akun Anda telah dinonaktifkan oleh pengurus RT/RW.',
            ]);
        }

        // Login user
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        // Jika wajib ganti password awal (hasil import Excel)
        if ($user->must_change_password) {
            return redirect()->route('password.change')
                ->with('warning', 'Selamat datang! Karena akun Anda baru dibuat oleh pengurus, silakan ubah password Anda terlebih dahulu.');
        }

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang kembali, Pengurus RT/RW!');
        }

        return redirect()->intended(route('warga.dashboard'))
            ->with('success', 'Selamat datang di Sistem Pembayaran Retribusi RT/RW!');
    }

    /**
     * Tampilkan halaman formulir pendaftaran mandiri warga baru.
     */
    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('warga.dashboard');
        }

        return view('auth.register');
    }

    /**
     * Proses simpan pendaftaran mandiri warga baru.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20', 'unique:users,no_hp'],
            'blok_rumah' => ['required', 'string', 'max:100'],
            'lebar_rumah' => ['required', 'numeric', 'min:1', 'max:100'],
            'jumlah_anggota_keluarga' => ['required', 'integer', 'min:1', 'max:30'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama Kepala Keluarga wajib diisi.',
            'no_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_hp.unique' => 'Nomor WhatsApp ini sudah terdaftar. Silakan login atau hubungi pengurus RT/RW.',
            'blok_rumah.required' => 'Blok / Nomor Rumah wajib diisi.',
            'lebar_rumah.required' => 'Lebar depan rumah wajib diisi.',
            'jumlah_anggota_keluarga.required' => 'Jumlah anggota keluarga wajib diisi.',
            'password.min' => 'Password minimal harus 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $validated['name'],
            'no_hp' => $validated['no_hp'],
            'blok_rumah' => $validated['blok_rumah'],
            'lebar_rumah' => $validated['lebar_rumah'],
            'jumlah_anggota_keluarga' => $validated['jumlah_anggota_keluarga'],
            'password' => Hash::make($validated['password']),
            'role' => 'masyarakat',
            'status_akun' => 'pending', // Menunggu persetujuan admin
            'must_change_password' => false,
        ]);

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil! Akun Anda sedang menunggu persetujuan pengurus RT/RW sebelum dapat digunakan untuk login.');
    }

    /**
     * Tampilkan formulir ganti password (wajib ganti awal maupun mandiri).
     */
    public function showChangePasswordForm(): View
    {
        return view('auth.change-password');
    }

    /**
     * Proses ganti password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.min' => 'Password baru minimal harus 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $user->update([
            'password' => Hash::make($validated['password']),
            'must_change_password' => false,
        ]);

        $redirectRoute = $user->isAdmin() ? 'admin.dashboard' : 'warga.dashboard';

        return redirect()->route($redirectRoute)
            ->with('success', 'Password Anda berhasil diperbarui!');
    }

    /**
     * Logout akun dan hancurkan sesi login.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'Anda telah berhasil logout.');
    }
}
