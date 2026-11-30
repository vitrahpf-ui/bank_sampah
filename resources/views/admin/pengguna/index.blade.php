@extends('layouts.app')

@section('content')
<main id="content" class="mx-auto max-w-[960px] p-5 md:p-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="font-head text-3xl font-semibold text-forest">Kelola Pengguna</h2>
            <p class="mt-2 text-xs text-slate-500">Kelola akun nasabah dan petugas sampahPay.</p>
        </div>

        @if ($tab === 'petugas')
        <a href="{{ route('admin.petugas.create') }}"
            class="inline-flex items-center gap-2 rounded-lg bg-forest px-4 py-2.5 text-xs font-semibold text-white transition hover:opacity-90">
            <span class="text-sm leading-none">+</span>
            <span>Tambah Petugas</span>
        </a>
        @endif
    </div>

    <!-- Bagian Tab (Nasabah & Petugas) -->
    <div role="tablist" class="mt-6 flex gap-6 border-b border-slate-200 text-xs font-semibold">
        <a href="{{ route('admin.pengguna', ['tab' => 'nasabah']) }}" role="tab"
            aria-selected="{{ $tab === 'nasabah' ? 'true' : 'false' }}"
            class="-mb-px border-b-2 px-1 pb-3 {{ $tab === 'nasabah' ? 'border-leaf text-leaf' : 'border-transparent text-forest hover:text-leaf' }}">
            Nasabah
        </a>
        <a href="{{ route('admin.pengguna', ['tab' => 'petugas']) }}" role="tab"
            aria-selected="{{ $tab === 'petugas' ? 'true' : 'false' }}"
            class="-mb-px border-b-2 px-1 pb-3 {{ $tab === 'petugas' ? 'border-leaf text-leaf' : 'border-transparent text-forest hover:text-leaf' }}">
            Petugas
        </a>
    </div>

    <!-- Form Pencarian (Search) -->
    <form method="GET" action="{{ route('admin.pengguna') }}" class="mt-5">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <label class="relative block">
            <span class="sr-only">{{ $tab === 'petugas' ? 'Cari petugas' : 'Cari nasabah' }}</span>
            <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-forest" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.3-4.3" /></svg>
            <input id="q" type="search" name="q" value="{{ $q ?? '' }}"
                placeholder="{{ $tab === 'petugas' ? 'Cari petugas...' : 'Cari nasabah...' }}"
                class="h-10 w-full rounded-lg border border-slate-200 bg-white pl-9 pr-3 text-xs focus:border-leaf focus:outline-none focus:ring-2 focus:ring-leaf/30" />
        </label>
    </form>

    <!-- Tabel Data Pengguna -->
    <div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-xs">
                <thead class="bg-[#EEF0E3] text-[10px] font-semibold uppercase tracking-wider text-forest">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Nomor HP</th>
                        <th class="px-4 py-3">Saldo</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody id="rows" class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-4 font-semibold text-forest">{{ $user->name }}</td>
                        <td class="whitespace-nowrap px-4 py-4">SP-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="whitespace-nowrap px-4 py-4">{{ $user->email }}</td>
                        <td class="whitespace-nowrap px-4 py-4">{{ $user->no_hp ?? '-' }}</td>
                        <td class="whitespace-nowrap px-4 py-4">
                            {{ $tab === 'nasabah' ? 'Rp ' . number_format($user->saldo ?? 0, 0, ',', '.') : '—' }}
                        </td>
                        <td class="px-4 py-4 font-semibold {{ $user->is_active ? 'text-leaf' : 'text-slate-400' }}">
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-4 font-semibold text-leaf">
                            <form method="POST" action="{{ route('admin.pengguna.toggle', $user) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="hover:underline">
                                    {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-xs text-slate-500">
                            {{ $tab === 'petugas' ? 'Tidak ada petugas yang cocok. Coba kata kunci lain.' : 'Tidak ada nasabah yang cocok. Coba kata kunci lain.' }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination Laravel -->
    <div class="mt-4">
        {{ $users->withQueryString()->links() }}
    </div>
</main>
@endsection
