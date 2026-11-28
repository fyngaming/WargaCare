<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfilController extends Controller
{
    /**
     * Tampilkan halaman data profil dan rumah warga.
     */
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        return view('warga.profil.index', compact('user'));
    }

    /**
     * Perbarui data profil akun warga secara mandiri.
     */
    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama Kepala Keluarga wajib diisi.',
            'password.min' => 'Password baru minimal harus 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $data = ['name' => $validated['name']];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
            $data['must_change_password'] = false;
        }

        $user->update($data);

        return back()->with('success', 'Data profil Anda berhasil diperbarui!');
    }
}
