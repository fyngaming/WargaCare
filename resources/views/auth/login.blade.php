<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WargaCare RT/RW</title>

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
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-500 text-white shadow-xl shadow-blue-500/20 mb-4">
                <i class="fa-solid fa-house-chimney-window text-2xl"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">WargaCare</h1>
            <p class="text-sm text-slate-400 mt-1">Sistem Retribusi & Iuran Lingkungan RT/RW</p>
        </div>

        <!-- Card Container -->
        <div class="bg-white rounded-3xl shadow-2xl p-6 sm:p-8 border border-slate-100">
            <div class="mb-6 text-center">
                <h2 class="text-xl font-bold text-slate-900">Masuk ke Akun Anda</h2>
                <p class="text-xs text-slate-500 mt-1">Gunakan nomor WhatsApp terdaftar Anda</p>
            </div>

            <!-- Flash Error / Success -->
            @if(session('success'))
                <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-sm mt-0.5 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('warning'))
                <div class="mb-5 p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-start gap-2.5">
                    <i class="fa-solid fa-triangle-exclamation text-amber-600 text-sm mt-0.5 shrink-0"></i>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-5 p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-info text-blue-600 text-sm mt-0.5 shrink-0"></i>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Nomor HP / WA -->
                <div>
                    <label for="no_hp" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nomor WhatsApp / HP</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-brands fa-whatsapp text-lg"></i>
                        </div>
                        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required autofocus
                            placeholder="Contoh: 081234567890"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border {{ $errors->has('no_hp') ? 'border-rose-500 ring-rose-100' : 'border-slate-200 focus:border-blue-600 focus:ring-blue-100' }} text-sm font-medium focus:ring-4 outline-none transition">
                    </div>
                    @error('no_hp')
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center gap-1">
                            <i class="fa-solid fa-circle-xmark"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </div>
                        <input type="password" id="password" name="password" required
                            placeholder="••••••••"
                            class="w-full pl-10 pr-10 py-3 rounded-xl border {{ $errors->has('password') ? 'border-rose-500 ring-rose-100' : 'border-slate-200 focus:border-blue-600 focus:ring-blue-100' }} text-sm font-medium focus:ring-4 outline-none transition">
                        <button type="button" onclick="const p = document.getElementById('password'); const i = document.getElementById('login-eye'); if(p.type==='password'){p.type='text'; i.classList.replace('fa-eye','fa-eye-slash'); i.classList.add('text-blue-600');}else{p.type='password'; i.classList.replace('fa-eye-slash','fa-eye'); i.classList.remove('text-blue-600');}" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" title="Lihat / Sembunyikan Password">
                            <i id="login-eye" class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center gap-1">
                            <i class="fa-solid fa-circle-xmark"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer select-none text-slate-600">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-blue-600 border-slate-300 focus:ring-blue-500">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-sm shadow-lg shadow-blue-600/30 active:scale-[0.99] transition duration-150">
                    Masuk Sekarang
                </button>
            </form>

            <!-- Register Link -->
            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-500">
                    Warga baru belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:underline">Daftar Mandiri Disini</a>
                </p>
            </div>
        </div>

        <!-- Quick Demo Hint -->
        <div class="mt-6 p-4 rounded-2xl bg-slate-800/60 border border-slate-700/60 text-center text-xs text-slate-400">
            <span class="font-semibold text-slate-300">Akun Admin Default:</span>
            No. WA <code class="text-blue-400 bg-slate-900/60 px-1.5 py-0.5 rounded">081234567890</code> | Password: <code class="text-blue-400 bg-slate-900/60 px-1.5 py-0.5 rounded">admin123</code>
        </div>
    </div>

</body>
</html>
