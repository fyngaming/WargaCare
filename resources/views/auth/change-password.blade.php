<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wajib Ganti Password - WargaCare</title>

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
<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-950 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <div class="bg-white rounded-3xl shadow-2xl p-6 sm:p-8 border border-slate-100">
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-amber-500/10 text-amber-600 border border-amber-200 mb-3">
                    <i class="fa-solid fa-key text-xl"></i>
                </div>
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Ganti Password Wajib</h1>
                <p class="text-xs text-slate-500 mt-1">Demi keamanan, silakan perbarui password awal yang diberikan pengurus RT/RW.</p>
            </div>

            @if(session('warning'))
                <div class="mb-5 p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-start gap-2.5">
                    <i class="fa-solid fa-triangle-exclamation text-amber-600 text-sm mt-0.5 shrink-0"></i>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Current Password -->
                <div>
                    <label for="current_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Password Saat Ini (Password Default)</label>
                    <div class="relative">
                        <input type="password" id="current_password" name="current_password" required
                            placeholder="Password bawaan akun Anda"
                            class="w-full pl-4 pr-11 py-3 rounded-xl border {{ $errors->has('current_password') ? 'border-rose-500' : 'border-slate-200 focus:border-blue-600' }} text-sm focus:ring-4 focus:ring-blue-100 outline-none transition">
                        <button type="button" onclick="togglePass('current_password', 'eye-curr')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" title="Lihat Password">
                            <i id="eye-curr" class="fa-regular fa-eye text-sm"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- New Password -->
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Password Baru</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                            placeholder="Minimal 6 karakter baru"
                            class="w-full pl-4 pr-11 py-3 rounded-xl border {{ $errors->has('password') ? 'border-rose-500' : 'border-slate-200 focus:border-blue-600' }} text-sm focus:ring-4 focus:ring-blue-100 outline-none transition">
                        <button type="button" onclick="togglePass('password', 'eye-new')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" title="Lihat Password">
                            <i id="eye-new" class="fa-regular fa-eye text-sm"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm New Password -->
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Konfirmasi Password Baru</label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            placeholder="Ketik ulang password baru"
                            class="w-full pl-4 pr-11 py-3 rounded-xl border border-slate-200 focus:border-blue-600 text-sm focus:ring-4 focus:ring-blue-100 outline-none transition">
                        <button type="button" onclick="togglePass('password_confirmation', 'eye-conf')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" title="Lihat Password">
                            <i id="eye-conf" class="fa-regular fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-sm shadow-lg shadow-blue-600/30 transition">
                        Simpan & Masuk ke Dashboard
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-4 border-t border-slate-100 text-center">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs text-slate-400 hover:text-rose-600 font-semibold transition">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Batal dan Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePass(inputId, iconId) {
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
