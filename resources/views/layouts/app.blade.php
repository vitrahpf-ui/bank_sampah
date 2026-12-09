<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'sampahPay')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <!-- Favicon (SVG daun hijau/lime) -->
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='16' fill='%23EAF1A0'/%3E%3Cpath d='M9.5 21.5c0-6.5 4.5-10.5 12-10.5 0 7.5-4 12-10.5 12-.6 0-1.1-.1-1.5-.2' fill='none' stroke='%232F5629' stroke-width='2' stroke-linecap='round'/%3E%3Cpath d='M9.5 22.5 16 16' stroke='%232F5629' stroke-width='2' stroke-linecap='round'/%3E%3C/svg%3E" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: '#2D5A2A',
                        pine: '#2D5A2A',
                        leaf: '#3E9468',
                        lime: '#E9F29C',
                        paper: '#F9F8F4',
                        mint: '#D9EEE2',
                        rose: '#FBDADA'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Poppins', 'sans-serif']
                    }
                }
            }
        }
    </script>

</head>

<body class="bg-paper font-sans text-slate-600 antialiased" data-page="dashboard" data-title="Dashboard"
    data-crumb="Admin">

    @php
        $authUser = auth()->user();
        $userName = $authUser->name ?? 'Pengguna';
        $inisial = collect(explode(' ', trim($userName)))->filter()->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode('');

        $notifBelumDibaca = 0;
        $tarikPendingCount = 0;

        if ($authUser) {
            if ($authUser->role === 'petugas') {
                $notifBelumDibaca = \App\Models\Notifikasi::where('role', 'petugas')->where('is_read', false)->count();

                if (\Illuminate\Support\Facades\Schema::hasTable('penarikan_saldos') && class_exists(\App\Models\PenarikanSaldo::class)) {
                    $tarikPendingCount = \App\Models\PenarikanSaldo::where('status', 'menunggu')->count();
                } elseif (class_exists(\App\Models\Penarikan::class)) {
                    $tarikPendingCount = \App\Models\Penarikan::where('status', 'menunggu')->count();
                }
            } elseif ($authUser->role === 'nasabah') {
                $notifBelumDibaca = \App\Models\Notifikasi::where('role', 'nasabah')->where('user_id', $authUser->id)->where('is_read', false)->count();
            }
        }

        $notifRouteName = match ($authUser->role ?? '') {
            'petugas' => 'petugas.notifikasi',
            'nasabah' => 'nasabah.notifikasi',
            default => null,
        };

        $routeTitleMap = [
            'admin.dashboard' => ['Dashboard', 'SampahPay / Dashboard'],
            'admin.laporan.index' => ['Laporan Bulanan', 'SampahPay / Laporan Bulanan'],
            'admin.harga.index' => ['Harga Sampah', 'SampahPay / Harga Sampah'],
            'admin.harga.create' => ['Tambah Harga Sampah', 'SampahPay / Harga Sampah / Tambah'],
            'admin.harga.edit' => ['Ubah Harga Sampah', 'SampahPay / Harga Sampah / Ubah'],
            'admin.pengguna' => ['Kelola Pengguna', 'SampahPay / Kelola Pengguna'],
            'admin.petugas.create' => ['Tambah Petugas', 'SampahPay / Kelola Pengguna / Tambah Petugas'],
            'petugas.dashboard' => ['Beranda', 'SampahPay / Beranda'],
            'petugas.setoran.create' => ['Input Setoran', 'SampahPay / Input Setoran'],
            'petugas.setoran.index' => ['Riwayat Setoran', 'SampahPay / Riwayat Setoran'],
            'petugas.setoran.edit' => ['Edit Setoran', 'SampahPay / Riwayat Setoran / Edit'],
            'petugas.setoran.show' => ['Detail Setoran', 'SampahPay / Riwayat Setoran / Detail'],
            'petugas.penarikan.index' => ['Tarik Saldo', 'SampahPay / Tarik Saldo'],
            'petugas.penarikan.form_setujui' => ['Bukti Transfer', 'SampahPay / Tarik Saldo / Bukti Transfer'],
            'petugas.notifikasi' => ['Notifikasi', 'SampahPay / Notifikasi'],
            'nasabah.dashboard' => ['Beranda', 'SampahPay / Beranda'],
            'nasabah.buku_tabungan' => ['Buku Tabungan', 'SampahPay / Tabungan'],
            'nasabah.buku_tabungan.penarikan.show' => ['Detail Penarikan Saldo', 'SampahPay / Tabungan / Detail Penarikan'],
            'nasabah.tabungan.show' => ['Detail Setoran', 'SampahPay / Tabungan / Detail'],
            'nasabah.kalkulator' => ['Kalkulator', 'SampahPay / Kalkulator'],
            'nasabah.tarik_saldo' => ['Tarik Saldo', 'SampahPay / Tarik Saldo'],
            'nasabah.notifikasi' => ['Notifikasi', 'SampahPay / Notifikasi'],
            'profile.index' => ['Profil', 'SampahPay / Profil'],
        ];

        $currentRouteName = request()->route()?->getName();
        [$mappedTitle, $mappedCrumb] = $routeTitleMap[$currentRouteName] ?? ['Dashboard', 'SampahPay'];

        $crumbSection = trim($__env->yieldContent('crumb')) ?: trim($__env->yieldContent('breadcrumb'));
        $headerTitle = trim($__env->yieldContent('header_title'))
            ?: (trim($__env->yieldContent('page_title'))
            ?: (trim($__env->yieldContent('title')) ?: $mappedTitle));

        $breadcrumbText = $crumbSection
            ? (str_starts_with(strtolower($crumbSection), 'sampahpay') ? $crumbSection : 'SampahPay / ' . $crumbSection)
            : $mappedCrumb;
    @endphp

    <div class="min-h-screen md:pl-[200px]">

        <!-- ===== SIDEBAR ===== -->
        <aside id="side"
            class="fixed inset-y-0 left-0 z-40 flex w-[200px] -translate-x-full flex-col bg-[#2D5A2A] p-3 text-white transition-transform md:translate-x-0">
            <a href="" class="flex items-center gap-2.5 px-2 py-3 font-display text-lg font-semibold">
                <span class="grid h-7 w-7 place-items-center rounded-full bg-lime text-forest">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10Z" />
                        <path d="M2 21c0-3 1.9-5.4 5.1-6C9.5 14.5 12 13 13 12" />
                    </svg>
                </span>
                <span>sampahPay</span>
            </a>

            <!-- nav admin -->
            @if($authUser && $authUser->role === 'admin')
            <nav class="mt-5 flex flex-1 flex-col gap-1" aria-label="Menu admin">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 3v18h18" />
                        <path d="M18 17V9M13 17V5M8 17v-3" />
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.laporan.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.laporan.*') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                    </svg>
                    <span>Laporan Bulanan</span>
                </a>
                <a href="{{ route('admin.harga.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.harga.*') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path
                            d="M12.6 2.6A2 2 0 0 0 11.2 2H4a2 2 0 0 0-2 2v7.2a2 2 0 0 0 .6 1.4l8.7 8.7a2.4 2.4 0 0 0 3.4 0l6.6-6.6a2.4 2.4 0 0 0 0-3.4z" />
                        <circle cx="7.5" cy="7.5" r=".6" fill="currentColor" />
                    </svg>
                    <span>Harga Sampah</span>
                </a>
                <a href="{{ route('admin.pengguna') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.pengguna*') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8" />
                    </svg>
                    <span>Kelola Pengguna</span>
                </a>
                <a href="{{ route('profile.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('profile.*') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 21a8 8 0 0 1 16 0" />
                    </svg>
                    <span>Profil</span>
                </a>
            </nav>

            <!-- nav petugas -->
            @elseif($authUser && $authUser->role === 'petugas')
            <nav class="mt-5 flex flex-1 flex-col gap-1" aria-label="Menu petugas">
                <a href="{{ route('petugas.dashboard') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] font-medium {{ request()->routeIs('petugas.dashboard') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <path d="M9 22V12h6v10" />
                    </svg>
                    <span class="leading-tight">Beranda</span>
                </a>
                <a href="{{ route('petugas.setoran.create') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] font-medium {{ request()->routeIs('petugas.setoran.create') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v8M8 12h8" />
                    </svg>
                    <span class="leading-tight">Input Setoran</span>
                </a>
                <a href="{{ route('petugas.penarikan.index')}}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] font-medium {{ request()->routeIs('petugas.penarikan.*') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path
                            d="M15 9.5a3 3 0 0 0-3-1.5c-1.7 0-3 1-3 2.25s1.3 2 3 2 3 .8 3 2-1.3 2.25-3 2.25a3 3 0 0 1-3-1.5M12 6v2M12 16v2" />
                    </svg>
                    <span class="leading-tight">Tarik Saldo</span>
                    @if ($tarikPendingCount > 0)
                        <span id="badge-tarik"
                            class="ml-auto grid h-[18px] min-w-[18px] place-items-center rounded-full bg-lime px-1 text-[10px] font-bold text-pine">{{ $tarikPendingCount }}</span>
                    @endif
                </a>
                <a href="{{ route('petugas.setoran.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] font-medium {{ request()->routeIs('petugas.setoran.index') || request()->routeIs('petugas.setoran.edit') || request()->routeIs('petugas.setoran.show') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                        <path d="M3 3v5h5M12 7v5l4 2" />
                    </svg>
                    <span class="leading-tight">Riwayat Setoran</span>
                </a>
                <a href="{{ route('petugas.notifikasi') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] font-medium {{ request()->routeIs('petugas.notifikasi*') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                    </svg>
                    <span class="leading-tight">Notifikasi</span>
                    @if ($notifBelumDibaca > 0)
                        <span class="ml-auto grid h-[18px] min-w-[18px] place-items-center rounded-full bg-lime px-1 text-[10px] font-bold text-pine">
                            {{ $notifBelumDibaca }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('profile.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] font-medium {{ request()->routeIs('profile.*') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 21a8 8 0 0 1 16 0" />
                    </svg>
                    <span class="leading-tight">Profil</span>
                </a>
            </nav>

            <!-- nav nasabah -->
            @else
            <nav class="mt-5 flex flex-1 flex-col gap-1" aria-label="Menu nasabah">
                <a href="{{ route('nasabah.dashboard')}}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('nasabah.dashboard') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <path d="M9 22V12h6v10" />
                    </svg>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('nasabah.buku_tabungan')}}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('nasabah.buku_tabungan*') || request()->routeIs('nasabah.tabungan*') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                    </svg>
                    <span>Buku Tabungan</span>
                </a>
                <a href="{{ route('nasabah.kalkulator')}}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('nasabah.kalkulator*') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="16" height="20" x="4" y="2" rx="2" />
                        <path d="M8 6h8M16 14v4M16 10h.01M12 10h.01M8 10h.01M12 14h.01M8 14h.01M12 18h.01M8 18h.01" />
                    </svg>
                    <span>Kalkulator</span>
                </a>
                <a href="{{ route('nasabah.tarik_saldo')}}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('nasabah.tarik_saldo*') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8M12 18V6" />
                    </svg>
                    <span>Tarik Saldo</span>
                </a>
                <a href="{{ route('nasabah.notifikasi') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('nasabah.notifikasi*') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                    </svg>
                    <span>Notifikasi</span>
                    @if ($notifBelumDibaca > 0)
                        <span class="ml-auto grid h-[18px] min-w-[18px] place-items-center rounded-full bg-lime px-1 text-[10px] font-bold text-pine">
                            {{ $notifBelumDibaca }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('profile.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold {{ request()->routeIs('profile.*') ? 'bg-leaf text-white' : 'text-white/90 hover:bg-white/10' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    <span>Profil</span>
                </a>
            </nav>
            @endif

            <!-- logout -->
            <form method="POST" action="{{ route('logout') }}" class="mb-2 px-2">
                @csrf
                <button type="submit"
                    class="flex w-full items-center gap-2.5 rounded-lg px-2 py-2 text-xs font-medium text-white/80 hover:bg-white/10 hover:text-white">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <path d="M16 17l5-5-5-5M21 12H9" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>

            <div class="flex items-center gap-2.5 border-t border-white/15 px-2 pb-2 pt-4">
                @if ($authUser && $authUser->foto)
                    <img src="{{ Storage::disk('public')->url($authUser->foto) }}" alt="{{ $userName }}"
                        class="h-8 w-8 shrink-0 rounded-full object-cover ring-1 ring-lime" />
                @else
                    <span
                        class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-lime text-[11px] font-bold text-forest">{{ strtoupper($inisial) }}</span>
                @endif
                <div class="leading-tight">
                    <p class="text-xs font-semibold">{{ $userName }}</p>
                    <p class="text-[10px] text-white/70">
                        {{ match($authUser->role ?? '') { 'admin' => 'ADMINISTRATOR', 'petugas' => 'PETUGAS', default => 'NASABAH' } }}
                    </p>
                </div>
            </div>
        </aside>
        <div id="scrim" class="fixed inset-0 z-30 hidden bg-black/40 md:hidden"></div>

        <!-- ===== HEADER ===== -->
        <header
            class="sticky top-0 z-20 flex h-[68px] items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-5 md:px-6">
            <div class="flex items-center gap-2.5 sm:gap-3">
                <button type="button" id="menu-btn" aria-label="Buka menu navigasi" aria-controls="side" aria-expanded="false"
                    class="grid h-9 w-9 shrink-0 place-items-center rounded-lg border border-slate-200 text-forest transition hover:bg-slate-50 md:hidden">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div class="min-w-0">
                    <p class="truncate text-[11px] text-slate-400">{{ $breadcrumbText }}</p>
                    <h2 class="truncate font-display text-[16px] font-semibold text-forest sm:text-[17px]">{{ $headerTitle }}</h2>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-3 sm:gap-4">
                @if ($notifRouteName)
                    <a href="{{ route($notifRouteName) }}" aria-label="Notifikasi"
                        class="relative grid h-9 w-9 place-items-center rounded-full border border-slate-200 bg-paper text-forest transition hover:border-leaf hover:bg-lime/40">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                        </svg>
                        @if ($notifBelumDibaca > 0)
                            <span
                                class="absolute -top-1 -right-1 grid h-[17px] min-w-[17px] place-items-center rounded-full bg-forest px-1 text-[10px] font-bold text-lime ring-2 ring-white">
                                {{ $notifBelumDibaca }}
                            </span>
                        @endif
                    </a>
                @endif

                <div class="max-w-[110px] truncate text-xs font-medium text-forest sm:max-w-none">
                    {{ $userName }}
                </div>
            </div>
        </header>

        <!-- ===== KONTEN HALAMAN ===== -->
        <main class="overflow-x-clip px-4 py-5 sm:px-5 sm:py-6 md:px-8">
            @yield('content')
        </main>
    </div>

    <script>
        (function () {
            const side = document.getElementById('side');
            const scrim = document.getElementById('scrim');
            const menuBtn = document.getElementById('menu-btn');

            if (!side || !scrim || !menuBtn) return;

            function openSidebar() {
                side.classList.remove('-translate-x-full');
                scrim.classList.remove('hidden');
                menuBtn.setAttribute('aria-expanded', 'true');
                document.body.classList.add('overflow-hidden', 'md:overflow-auto');
            }

            function closeSidebar() {
                side.classList.add('-translate-x-full');
                scrim.classList.add('hidden');
                menuBtn.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('overflow-hidden', 'md:overflow-auto');
            }

            menuBtn.addEventListener('click', () => {
                const isClosed = side.classList.contains('-translate-x-full');
                isClosed ? openSidebar() : closeSidebar();
            });

            scrim.addEventListener('click', closeSidebar);

            side.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 768) closeSidebar();
                });
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !side.classList.contains('-translate-x-full')) {
                    closeSidebar();
                }
            });
        })();
    </script>

</body>

</html>