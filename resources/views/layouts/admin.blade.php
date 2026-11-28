<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin RT/RW') - WargaCare</title>

    <!-- Favicon WargaCare -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Wrapper -->
    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar Desktop -->
        <aside class="hidden lg:flex lg:flex-col w-72 bg-slate-900 text-slate-300 border-r border-slate-800 shrink-0">
            <!-- Brand Logo -->
            <div class="h-20 flex items-center px-6 gap-3 border-b border-slate-800/80 bg-slate-950/40">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-500 flex items-center justify-center text-white shadow-lg shadow-blue-500/30">
                    <i class="fa-solid fa-house-chimney-window text-lg"></i>
                </div>
                <div>
                    <h1 class="font-extrabold text-white text-lg tracking-tight">WargaCare</h1>
                    <p class="text-xs text-blue-400 font-medium">Panel Pengurus RT/RW</p>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="flex-1 overflow-y-auto px-4 py-6 space-y-1.5">
                <p class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Utama</p>

                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30 font-semibold' : 'hover:bg-slate-800/60 hover:text-white' }}">
                    <i class="fa-solid fa-chart-pie w-5 text-center text-base"></i>
                    <span>Dashboard</span>
                </a>

                <p class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider pt-5 mb-2">Kelola Warga</p>

                <a href="{{ route('admin.warga.index') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.warga.index', 'admin.warga.create', 'admin.warga.edit') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30 font-semibold' : 'hover:bg-slate-800/60 hover:text-white' }}">
                    <i class="fa-solid fa-users w-5 text-center text-base"></i>
                    <span>Data Warga</span>
                </a>

                @php
                    $pendingCount = \App\Models\User::where('role', 'masyarakat')->where('status_akun', 'pending')->count();
                @endphp
                <a href="{{ route('admin.warga.pending') }}" class="flex items-center justify-between px-3.5 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.warga.pending') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30 font-semibold' : 'hover:bg-slate-800/60 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-user-clock w-5 text-center text-base"></i>
                        <span>Approval Warga</span>
                    </div>
                    @if($pendingCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-amber-500 text-slate-950 animate-pulse">{{ $pendingCount }}</span>
                    @endif
                </a>

                <p class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider pt-5 mb-2">Keuangan & Tagihan</p>

                <a href="{{ route('admin.tagihan.index') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.tagihan.index') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30 font-semibold' : 'hover:bg-slate-800/60 hover:text-white' }}">
                    <i class="fa-solid fa-file-invoice-dollar w-5 text-center text-base"></i>
                    <span>Kelola Tagihan</span>
                </a>

                @php
                    $verifCount = \App\Models\Tagihan::where('status', 'menunggu_verifikasi')->count();
                @endphp
                <a href="{{ route('admin.tagihan.verifikasi') }}" class="flex items-center justify-between px-3.5 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.tagihan.verifikasi') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30 font-semibold' : 'hover:bg-slate-800/60 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check w-5 text-center text-base"></i>
                        <span>Verifikasi Pembayaran</span>
                    </div>
                    @if($verifCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-500 text-slate-950">{{ $verifCount }}</span>
                    @endif
                </a>

                <p class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider pt-5 mb-2">Konfigurasi</p>

                <a href="{{ route('admin.pengaturan.index') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.pengaturan.index') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30 font-semibold' : 'hover:bg-slate-800/60 hover:text-white' }}">
                    <i class="fa-solid fa-qrcode w-5 text-center text-base"></i>
                    <span>Pengaturan QRIS & Tarif</span>
                </a>
            </div>

            <!-- Admin Profile Bottom -->
            <div class="p-4 border-t border-slate-800 bg-slate-950/60 flex items-center justify-between">
                <div class="flex items-center gap-3 truncate">
                    <div class="w-10 h-10 rounded-full bg-blue-600/20 text-blue-400 font-bold flex items-center justify-center border border-blue-500/30 shrink-0">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <div class="truncate">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ auth()->user()->no_hp }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Logout" class="w-9 h-9 rounded-lg hover:bg-rose-500/20 text-slate-400 hover:text-rose-400 flex items-center justify-center transition">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

            <!-- Top Header -->
            <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-6 z-10 shrink-0">
                <div class="flex items-center gap-4">
                    <!-- Mobile Hamburger -->
                    <button onclick="document.getElementById('mobile-sidebar').classList.toggle('-translate-x-full')" class="lg:hidden w-10 h-10 rounded-xl border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-100">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <div>
                        <h2 class="text-xl font-bold text-slate-800 tracking-tight">@yield('page_title', 'Dashboard')</h2>
                        <p class="text-xs text-slate-500 hidden sm:block">@yield('page_subtitle', 'Sistem Retribusi & Iuran Lingkungan RT/RW')</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Admin Aktif
                    </span>

                    <a href="{{ route('admin.pengaturan.index') }}" title="Pengaturan Tarif" class="w-10 h-10 rounded-xl border border-slate-200 hover:bg-slate-100 flex items-center justify-center text-slate-600 transition">
                        <i class="fa-solid fa-sliders"></i>
                    </a>
                </div>
            </header>

            <!-- Page Body -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                <!-- Alerts / Flash Messages -->
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-sm">
                        <i class="fa-solid fa-circle-check text-emerald-500 text-lg mt-0.5 shrink-0"></i>
                        <div class="text-sm font-medium">{!! session('success') !!}</div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-3 shadow-sm">
                        <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg mt-0.5 shrink-0"></i>
                        <div class="text-sm font-medium">{!! session('error') !!}</div>
                    </div>
                @endif

                @if(session('info'))
                    <div class="mb-6 p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 flex items-start gap-3 shadow-sm">
                        <i class="fa-solid fa-circle-info text-blue-500 text-lg mt-0.5 shrink-0"></i>
                        <div class="text-sm font-medium">{!! session('info') !!}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-3 shadow-sm">
                        <i class="fa-solid fa-triangle-exclamation text-rose-500 text-lg mt-0.5 shrink-0"></i>
                        <div class="text-sm">
                            <p class="font-semibold mb-1">Periksa kembali data yang dimasukkan:</p>
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Sidebar Drawer -->
    <div id="mobile-sidebar" class="fixed inset-0 z-50 lg:hidden -translate-x-full transition-transform duration-300">
        <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm" onclick="document.getElementById('mobile-sidebar').classList.add('-translate-x-full')"></div>
        <aside class="relative w-72 max-w-[85%] h-full bg-slate-900 text-slate-300 flex flex-col z-10 shadow-2xl">
            <div class="h-20 flex items-center justify-between px-6 border-b border-slate-800 bg-slate-950">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center text-white">
                        <i class="fa-solid fa-house-chimney-window"></i>
                    </div>
                    <span class="font-bold text-white text-lg">WargaCare</span>
                </div>
                <button onclick="document.getElementById('mobile-sidebar').classList.add('-translate-x-full')" class="text-slate-400 hover:text-white p-2">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto px-4 py-6 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                    <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.warga.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm {{ request()->routeIs('admin.warga.index') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                    <i class="fa-solid fa-users w-5 text-center"></i>
                    <span>Data Warga</span>
                </a>
                <a href="{{ route('admin.warga.pending') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm {{ request()->routeIs('admin.warga.pending') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                    <i class="fa-solid fa-user-clock w-5 text-center"></i>
                    <span>Approval Warga</span>
                </a>
                <a href="{{ route('admin.tagihan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm {{ request()->routeIs('admin.tagihan.index') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                    <i class="fa-solid fa-file-invoice-dollar w-5 text-center"></i>
                    <span>Kelola Tagihan</span>
                </a>
                <a href="{{ route('admin.tagihan.verifikasi') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm {{ request()->routeIs('admin.tagihan.verifikasi') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                    <i class="fa-solid fa-circle-check w-5 text-center"></i>
                    <span>Verifikasi Pembayaran</span>
                </a>
                <a href="{{ route('admin.pengaturan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm {{ request()->routeIs('admin.pengaturan.index') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                    <i class="fa-solid fa-qrcode w-5 text-center"></i>
                    <span>Pengaturan QRIS & Tarif</span>
                </a>
            </div>
            <div class="p-4 border-t border-slate-800 bg-slate-950">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-rose-600/20 text-rose-400 font-semibold text-sm hover:bg-rose-600 hover:text-white transition">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>
    </div>

    @stack('scripts')
</body>
</html>
