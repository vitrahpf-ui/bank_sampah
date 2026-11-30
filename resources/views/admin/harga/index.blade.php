@extends('layouts.app')

@section('title', 'Harga Sampah')
@section('crumb', 'Harga')

@section('content')
<main id="content" class="mx-auto max-w-[960px] p-5 md:p-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h2 class="font-head text-3xl font-semibold text-forest">Harga Sampah</h2>
            <p class="mt-2 text-xs text-slate-500">Kelola jenis, harga, dan ketersediaan sampah.</p>
        </div>
        <a href="{{ route('admin.harga.create') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-forest px-5 py-3 text-xs font-semibold text-white hover:bg-forest-dark">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14M12 5v14" /></svg>Tambah Jenis Sampah
        </a>
    </div>

    <!-- {{-- Pesan sukses / gagal --}} -->
    @if (session('status'))
    <p class="mt-5 rounded-lg bg-lime px-4 py-3 text-xs font-semibold text-forest" role="status">{{ session('status') }}
    </p>
    @endif
    @if (session('error'))
    <p class="mt-5 rounded-lg bg-red-50 px-4 py-3 text-xs font-semibold text-danger" role="alert">{{ session('error') }}
    </p>
    @endif

    <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <table class="w-full min-w-[720px] text-left text-xs">
            <thead class="bg-[#EEF0E3] text-[10px] font-semibold uppercase tracking-wider text-forest">
                <tr>
                    <th class="px-5 py-3">Jenis</th>
                    <th class="px-5 py-3">Satuan</th>
                    <th class="px-5 py-3">Harga saat ini</th>
                    <th class="px-5 py-3">Diperbarui</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse ($daftar as $j)
                <tr>
                    <td class="px-5 py-3.5 font-semibold text-forest">{{ $j->nama }}</td>
                    <td class="px-5 py-3.5">{{ $j->satuan }}</td>
                    <td class="px-5 py-3.5 font-semibold text-forest">Rp {{ number_format($j->harga, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3.5">{{ $j->harga_diperbarui_at->translatedFormat('j M Y') }}</td>

                    <!-- {{-- Status: klik untuk aktif/nonaktif --}} -->
                    <td class="px-5 py-3.5">
                        <form method="POST" action="{{ route('admin.harga.toggle', $j) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" role="switch" aria-checked="{{ $j->aktif ? 'true' : 'false' }}"
                                aria-label="Status {{ $j->nama }}"
                                class="inline-flex items-center gap-2 font-normal {{ $j->is_aktif ? 'text-green-700 font-medium' : 'text-slate-500' }}">

                                <span
                                    class="relative h-4 w-7 rounded-full transition-colors {{ $j->aktif ? 'bg-green-600' : 'bg-slate-300' }}">
                                    <span
                                        class="absolute top-0.5 h-3 w-3 rounded-full bg-white transition-all {{ $j->is_aktif ? 'left-3.5' : 'left-0.5' }}"></span>
                                </span>

                                {{ $j->aktif ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                    </td>

                    <!-- {{-- Aksi: ubah harga + hapus --}} -->
                    <td class="whitespace-nowrap px-5 py-3.5 font-semibold">
                        <div class="flex items-center gap-4">
                            <a href="{{ route('admin.harga.edit', $j) }}"
                                class="inline-flex items-center gap-1.5 text-leaf hover:underline">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="M17 3a2.85 2.85 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" /></svg>Edit
                            </a>

                            <form method="POST" action="{{ route('admin.harga.destroy', $j) }}"
                                onsubmit="return confirm('Hapus jenis sampah ini? Tindakan ini tidak bisa dibatalkan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-danger hover:underline">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                        Belum ada jenis sampah. Klik "Tambah Jenis Sampah" untuk membuat yang pertama.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection
