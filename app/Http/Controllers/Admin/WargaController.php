<?php

namespace App\Http\Controllers\Admin;

use App\Exports\WargaTemplateExport;
use App\Http\Controllers\Controller;
use App\Imports\WargaImport;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class WargaController extends Controller
{
    /**
     * Tampilkan daftar seluruh warga (aktif & nonaktif) dengan filter dan pencarian.
     */
    public function index(Request $request): View
    {
        $query = User::where('role', 'masyarakat')->where('status_akun', '!=', 'pending');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%")
                    ->orWhere('blok_rumah', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status_akun', $request->status);
        }

        $wargas = $query->latest()->paginate(15)->withQueryString();
        $totalPending = User::where('role', 'masyarakat')->where('status_akun', 'pending')->count();

        return view('admin.warga.index', compact('wargas', 'totalPending'));
    }

    /**
     * Tampilkan daftar warga baru pendaftaran mandiri yang berstatus 'pending'.
     */
    public function pending(): View
    {
        $wargas = User::where('role', 'masyarakat')
            ->where('status_akun', 'pending')
            ->latest()
            ->paginate(15);

        return view('admin.warga.pending', compact('wargas'));
    }

    /**
     * Setujui akun warga pending.
     */
    public function approve(User $user): RedirectResponse
    {
        $user->update(['status_akun' => 'aktif']);

        return back()->with('success', "Akun warga {$user->name} ({$user->blok_rumah}) berhasil disetujui dan telah aktif.");
    }

    /**
     * Tolak pendaftaran warga pending.
     */
    public function reject(User $user): RedirectResponse
    {
        $nama = $user->name;
        $user->delete();

        return back()->with('info', "Pendaftaran warga {$nama} telah ditolak dan data dihapus.");
    }

    /**
     * Form tambah warga manual.
     */
    public function create(): View
    {
        return view('admin.warga.create');
    }

    /**
     * Simpan warga baru manual.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20', 'unique:users,no_hp'],
            'blok_rumah' => ['required', 'string', 'max:100'],
            'lebar_rumah' => ['nullable', 'numeric', 'min:0'],
            'jumlah_anggota_keluarga' => ['nullable', 'integer', 'min:1'],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'name.required' => 'Nama Kepala Keluarga wajib diisi.',
            'no_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_hp.unique' => 'Nomor WhatsApp ini sudah terdaftar di sistem.',
            'blok_rumah.required' => 'Blok/Nomor rumah wajib diisi.',
        ]);

        $cleanHp = preg_replace('/[^0-9]/', '', $validated['no_hp']);

        // Jika password tidak diisi manual, gunakan 6 digit terakhir nomor HP dan set must_change_password = true
        if (empty($validated['password'])) {
            $defaultPassword = strlen($cleanHp) >= 6 ? substr($cleanHp, -6) : '123456';
            $password = Hash::make($defaultPassword);
            $mustChange = true;
        } else {
            $password = Hash::make($validated['password']);
            $mustChange = false;
        }

        User::create([
            'name' => $validated['name'],
            'no_hp' => $cleanHp,
            'password' => $password,
            'role' => 'masyarakat',
            'blok_rumah' => $validated['blok_rumah'],
            'lebar_rumah' => $validated['lebar_rumah'] ?? 0,
            'jumlah_anggota_keluarga' => $validated['jumlah_anggota_keluarga'] ?? 1,
            'status_akun' => 'aktif',
            'must_change_password' => $mustChange,
        ]);

        return redirect()->route('admin.warga.index')
            ->with('success', "Warga {$validated['name']} berhasil ditambahkan!");
    }

    /**
     * Form edit warga.
     */
    public function edit(User $user): View
    {
        return view('admin.warga.edit', compact('user'));
    }

    /**
     * Simpan perubahan data warga.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20', 'unique:users,no_hp,'.$user->id],
            'blok_rumah' => ['required', 'string', 'max:100'],
            'lebar_rumah' => ['nullable', 'numeric', 'min:0'],
            'jumlah_anggota_keluarga' => ['nullable', 'integer', 'min:1'],
            'status_akun' => ['required', 'in:aktif,nonaktif'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $cleanHp = preg_replace('/[^0-9]/', '', $validated['no_hp']);

        $data = [
            'name' => $validated['name'],
            'no_hp' => $cleanHp,
            'blok_rumah' => $validated['blok_rumah'],
            'lebar_rumah' => $validated['lebar_rumah'] ?? $user->lebar_rumah ?? 0,
            'jumlah_anggota_keluarga' => $validated['jumlah_anggota_keluarga'] ?? $user->jumlah_anggota_keluarga ?? 1,
            'status_akun' => $validated['status_akun'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
            $data['must_change_password'] = false;
        }

        $user->update($data);

        return redirect()->route('admin.warga.index')
            ->with('success', "Data warga {$user->name} berhasil diperbarui.");
    }

    /**
     * Nonaktifkan atau aktifkan kembali status warga.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        $newStatus = $user->isAktif() ? 'nonaktif' : 'aktif';
        $user->update(['status_akun' => $newStatus]);

        $pesan = $newStatus === 'aktif' ? 'diaktifkan kembali' : 'dinonaktifkan';

        return back()->with('success', "Status akun warga {$user->name} berhasil {$pesan}.");
    }

    /**
     * Hapus permanen data warga beserta riwayat tagihannya.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Akun Pengurus RT/RW (Admin) tidak dapat dihapus.');
        }

        $nama = $user->name;
        $blok = $user->blok_rumah;

        $user->delete();

        return back()->with('success', "Data warga {$nama} ({$blok}) berhasil dihapus permanen dari sistem.");
    }

    /**
     * Unduh template file Excel untuk import warga.
     */
    public function downloadTemplate(): BinaryFileResponse
    {
        return Excel::download(new WargaTemplateExport, 'template_import_warga.xlsx');
    }

    /**
     * Proses unggah dan impor file Excel data warga.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ], [
            'file.required' => 'Pilih file Excel terlebih dahulu.',
            'file.mimes' => 'File harus berformat .xlsx, .xls, atau .csv.',
            'file.max' => 'Ukuran file maksimal adalah 5MB.',
        ]);

        $import = new WargaImport;
        Excel::import($import, $request->file('file'));

        return redirect()->route('admin.warga.index')
            ->with('success', "Berhasil mengimpor {$import->importedCount} data warga! Password default otomatis diset ke 6 digit terakhir nomor HP.");
    }
}
