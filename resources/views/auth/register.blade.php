<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Warga Baru - WargaCare</title>

    <!-- Favicon WargaCare -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-950 min-h-screen py-10 px-4 flex items-center justify-center">

    <div class="w-full max-w-xl">
        <!-- Logo & Header -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-500 text-white shadow-xl shadow-blue-500/20 mb-3">
                <i class="fa-solid fa-user-plus text-xl"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Pendaftaran Warga Baru</h1>
            <p class="text-xs text-slate-400 mt-1">Sistem Retribusi & Iuran Lingkungan RT/RW (1 Rumah = 1 Akun)</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-3xl shadow-2xl p-6 sm:p-8 border border-slate-100">
            <div class="mb-5 p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs flex items-start gap-2.5">
                <i class="fa-solid fa-circle-info text-blue-600 text-sm mt-0.5 shrink-0"></i>
                <div>
                    <p class="font-bold">Ketentuan Akun RT/RW:</p>
                    <p class="mt-0.5">Setelah mendaftar, akun Anda akan berstatus <strong>Pending</strong> hingga disetujui oleh Pengurus RT/RW.</p>
                </div>
            </div>

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Nama Kepala Keluarga -->
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Kepala Keluarga (KK)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            placeholder="Nama Lengkap Kepala Keluarga"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border {{ $errors->has('name') ? 'border-rose-500' : 'border-slate-200 focus:border-blue-600' }} text-sm focus:ring-4 focus:ring-blue-100 outline-none transition">
                    </div>
                    @error('name')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Grid: No HP & Blok Rumah -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="no_hp" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nomor WhatsApp</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-brands fa-whatsapp text-lg"></i>
                            </div>
                            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required
                                placeholder="08xxxxxxxxxx"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border {{ $errors->has('no_hp') ? 'border-rose-500' : 'border-slate-200 focus:border-blue-600' }} text-sm focus:ring-4 focus:ring-blue-100 outline-none transition">
                        </div>
                        @error('no_hp')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="blok_rumah" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Blok / Nomor Rumah</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <input type="text" id="blok_rumah" name="blok_rumah" value="{{ old('blok_rumah') }}" required
                                placeholder="Contoh: Blok B2 No. 08"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border {{ $errors->has('blok_rumah') ? 'border-rose-500' : 'border-slate-200 focus:border-blue-600' }} text-sm focus:ring-4 focus:ring-blue-100 outline-none transition">
                        </div>
                        @error('blok_rumah')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Grid: Parameter Tarif Retribusi (Lebar Rumah & Jumlah Anggota) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-200/80">
                    <div>
                        <label for="lebar_rumah" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Lebar Depan Rumah (Meter)
                        </label>
                        <div class="relative">
                            <input type="number" step="0.5" min="1" max="100" id="lebar_rumah" name="lebar_rumah" value="{{ old('lebar_rumah', '6') }}" required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white focus:border-blue-600 text-sm font-semibold outline-none transition">
                            <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-xs font-bold text-slate-400 pointer-events-none">Meter</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1">Dasar perhitungan retribusi</p>
                        @error('lebar_rumah')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jumlah_anggota_keluarga" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Jumlah Anggota Keluarga
                        </label>
                        <div class="relative">
                            <input type="number" min="1" max="30" id="jumlah_anggota_keluarga" name="jumlah_anggota_keluarga" value="{{ old('jumlah_anggota_keluarga', '3') }}" required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white focus:border-blue-600 text-sm font-semibold outline-none transition">
                            <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-xs font-bold text-slate-400 pointer-events-none">Orang</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1">Yang tinggal di rumah ini</p>
                        @error('jumlah_anggota_keluarga')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Grid: Password & Konfirmasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Password</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required placeholder="Minimal 6 karakter"
                                class="w-full pl-4 pr-11 py-3 rounded-xl border {{ $errors->has('password') ? 'border-rose-500' : 'border-slate-200 focus:border-blue-600' }} text-sm focus:ring-4 focus:ring-blue-100 outline-none transition">
                            <button type="button" onclick="togglePasswordVisibility('password', 'eye-icon-1')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition focus:outline-none" title="Lihat / Sembunyikan Password">
                                <i id="eye-icon-1" class="fa-regular fa-eye text-sm"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ulangi Password</label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Konfirmasi password"
                                class="w-full pl-4 pr-11 py-3 rounded-xl border border-slate-200 focus:border-blue-600 text-sm focus:ring-4 focus:ring-blue-100 outline-none transition">
                            <button type="button" onclick="togglePasswordVisibility('password_confirmation', 'eye-icon-2')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition focus:outline-none" title="Lihat / Sembunyikan Password">
                                <i id="eye-icon-2" class="fa-regular fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-sm shadow-lg shadow-blue-600/30 transition">
                        Kirim Pendaftaran
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-500">
                    Sudah punya akun warga?
                    <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline">Kembali ke Halaman Login</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
                icon.classList.add('text-blue-600');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.remove('text-blue-600');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
