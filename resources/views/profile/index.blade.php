@extends('layouts.app')

@section('title', 'Profil Saya · sampahPay')
@section('breadcrumb', 'sampahPay / Profil')
@section('header_title', 'Profil Saya')

@section('content')

@php
    $nama = $user->name ?? 'Pengguna';
    $inisial = strtoupper(
        collect(explode(' ', trim($nama)))
            ->filter()
            ->map(fn ($kata) => mb_substr($kata, 0, 1))
            ->take(2)
            ->implode('') ?: 'U'
    );
    $roleLabel = match ($user->role ?? '') {
        'admin'   => 'Administrator',
        'petugas' => 'Petugas',
        default   => 'Nasabah',
    };
@endphp
<div>
    @if (session('success'))
    <div class="mb-6 rounded-xl border border-[#3E9468]/30 bg-[#D9EEE2] px-4 py-3 text-sm font-medium text-[#2D5A2A]">
        {{ session('success') }}
    </div>
    @endif

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold tracking-tight text-[#2D5A2A] sm:text-3xl">
                Profil Saya
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Kelola informasi pribadi dan keamanan akun Anda.
            </p>
        </div>
    </div>

    <div class="grid items-start gap-6 lg:grid-cols-[280px_1fr]">
        <!-- KARTU KIRI: RINGKASAN PROFIL -->
        <aside class="rounded-2xl border border-slate-200 bg-white p-7 text-center">
            @if ($user->foto)
            <img src="{{ Storage::disk('public')->url($user->foto) }}" alt=""
                class="mx-auto h-24 w-24 rounded-full object-cover border border-slate-200">
            @else
            <div
                class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-[#E9F29C] font-display text-3xl font-bold text-[#2D5A2A]">
                {{ $inisial }}
            </div>
            @endif

            <h2 class="mt-5 font-display font-bold break-words text-[#2D5A2A]">{{ $nama }}</h2>
            <p class="mt-2 text-xs break-words text-slate-500">{{ $user->email }}</p>
            <span class="mt-4 inline-flex rounded-full bg-[#D9EEE2] px-4 py-1 text-xs font-bold text-[#2D5A2A]">
                {{ $roleLabel }}
            </span>

            <dl class="mt-6 space-y-4 border-t border-slate-100 pt-5 text-left text-xs">
                <div>
                    <dt class="text-slate-400">Nomor HP</dt>
                    <dd class="mt-1.5 text-slate-700">{{ $user->no_hp ?: 'Belum diisi' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-400">Alamat</dt>
                    <dd class="mt-1.5 leading-6 break-words text-slate-700">
                        {{ $user->alamat ?: 'Belum diisi' }}
                    </dd>
                </div>
            </dl>
        </aside>

        <!-- KOLOM KANAN: FORM INFORMASI PRIBADI & UBAH PASSWORD -->
        <div class="space-y-6">
            <!-- FORM INFORMASI PRIBADI -->
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
                class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                @csrf
                @method('PUT')

                <h2 class="font-display text-lg font-bold text-[#2D5A2A]">Informasi Pribadi</h2>
                <p class="mt-2 text-xs text-slate-500">
                    Pastikan informasi kontak Anda selalu terbaru.
                </p>

                <div class="mt-7 space-y-5">
                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nama lengkap
                        </label>
                        <input type="text" id="name" name="name" autocomplete="name" required
                            value="{{ old('name', $user->name) }}"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-[#3E9468] focus:ring-3 focus:ring-[#D9EEE2] read-only:bg-slate-50" />
                        @error('name')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                            Email
                        </label>
                        <input type="email" id="email" name="email" aria-describedby="email-help"
                            value="{{ $user->email }}" readonly
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500 outline-none read-only:bg-slate-50" />
                        <p id="email-help" class="mt-2 text-xs leading-relaxed text-slate-500">
                            Email tidak dapat diubah.
                        </p>
                    </div>

                    <div>
                        <label for="no_hp" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nomor HP
                        </label>
                        <input type="tel" id="no_hp" name="no_hp" autocomplete="tel"
                            value="{{ old('no_hp', $user->no_hp) }}"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-[#3E9468] focus:ring-3 focus:ring-[#D9EEE2] read-only:bg-slate-50" />
                        @error('no_hp')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="alamat" class="mb-2 block text-sm font-semibold text-slate-700">
                            Alamat
                        </label>
                        <textarea id="alamat" name="alamat" autocomplete="street-address" rows="3"
                            class="min-h-32 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-[#3E9468] focus:ring-3 focus:ring-[#D9EEE2]">{{ old('alamat', $user->alamat) }}</textarea>
                        @error('alamat')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="foto" class="mb-2 block text-sm font-semibold text-slate-700">
                            Foto profil
                        </label>
                        <input type="file" id="foto" name="foto" aria-describedby="foto-help"
                            accept="image/jpeg,image/png,image/webp"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none focus:border-[#3E9468] focus:ring-3 focus:ring-[#D9EEE2] file:mr-3 file:rounded-lg file:border-0 file:bg-[#D9EEE2] file:px-3 file:py-2 file:text-xs file:font-semibold file:text-[#2D5A2A]" />
                        <p id="foto-help" class="mt-2 text-xs leading-relaxed text-slate-500">
                            JPG, PNG, atau WebP. Maksimal 2 MB.
                        </p>
                        @error('foto')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-7 flex justify-end">
                    <button type="submit" style="background-color: #2D5A2A;"
                        class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:opacity-95">
                        <span>Simpan Profil</span>
                    </button>
                </div>
            </form>

            <!-- FORM UBAH PASSWORD -->
            <form method="POST" action="{{ route('profile.password') }}"
                class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                @csrf
                @method('PUT')

                <div class="flex items-center gap-3">
                    <span class="rounded-xl bg-[#D9EEE2] p-2 text-[#2D5A2A]">
                        <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <circle cx="12" cy="16" r="1"></circle>
                            <rect x="3" y="10" width="18" height="12" rx="2"></rect>
                            <path d="M7 10V7a5 5 0 0 1 10 0v3"></path>
                        </svg>
                    </span>
                    <div>
                        <h2 class="font-display text-lg font-bold text-[#2D5A2A]">Ubah Password</h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Gunakan password yang kuat untuk melindungi akun.
                        </p>
                    </div>
                </div>

                <div class="mt-7 space-y-5">
                    <div>
                        <label for="current_password" class="mb-2 block text-sm font-semibold text-slate-700">
                            Password saat ini
                        </label>
                        <input type="password" id="current_password" name="current_password"
                            autocomplete="current-password" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-[#3E9468] focus:ring-3 focus:ring-[#D9EEE2]" />
                        @error('current_password')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                            Password baru
                        </label>
                        <input type="password" id="password" name="password" aria-describedby="password-help"
                            autocomplete="new-password" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-[#3E9468] focus:ring-3 focus:ring-[#D9EEE2]" />
                        <p id="password-help" class="mt-2 text-xs leading-relaxed text-slate-500">
                            Minimal 8 karakter, mengandung huruf dan angka.
                        </p>
                        @error('password')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                            Konfirmasi password baru
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            autocomplete="new-password" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-[#3E9468] focus:ring-3 focus:ring-[#D9EEE2]" />
                    </div>
                </div>

                <div class="mt-7 flex justify-end">
                    <button type="submit" style="background-color: #2D5A2A;"
                        class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:opacity-95">
                        <span>Ubah Password</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
