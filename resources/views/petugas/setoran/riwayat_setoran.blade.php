@extends('layouts.app')

@section('title', 'Riwayat Setoran')
@section('breadcrumb', 'SampahPay / Setoran')
@section('header_title', 'Riwayat Setoran')

@section('content')
<h1 class="font-display text-[28px] font-semibold text-pine">Riwayat Setoran</h1>
<p class="mt-1 text-sm text-gray-500">Lihat, edit, atau hapus data setoran.</p>

@if (session('status'))
<div class="mt-4 rounded-xl border border-emerald-200 bg-mint px-4 py-3 text-sm font-medium text-pine">
    {{ session('status') }}
</div>
@endif

<form method="GET" action="{{ route('petugas.setoran.index') }}" class="mt-6 flex flex-wrap gap-3">
    <div
        class="flex flex-1 min-w-[220px] items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-gray-400 focus-within:border-leaf">
        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8" />
            <path d="M21 21l-4.300-4.300" />
        </svg>
        <input id="cari" type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari nama atau nomor transaksi"
            class="w-full text-sm text-gray-800 outline-none placeholder:text-gray-400">
    </div>

    <input type="date" name="tanggal" value="{{ $tanggal ?? '' }}" aria-label="Filter tanggal"
        class="rounded-lg border border-gray-200 bg-white px-3.5 py-2.5 text-[13px] text-gray-700 outline-none focus:border-leaf">

    <button type="submit"
        class="rounded-lg border border-leaf bg-white px-4 py-2.5 text-[13px] font-semibold text-pine hover:bg-paper">
        Filter tanggal
    </button>

    @if (!empty($q) || !empty($tanggal))
    <a href="{{ route('petugas.setoran.index') }}"
        class="inline-flex items-center rounded-lg px-3 py-2.5 text-[13px] font-medium text-gray-500 hover:text-pine">
        Reset
    </a>
    @endif
</form>

<div class="mt-4 overflow-hidden rounded-xl bg-white ring-1 ring-black/5">
    <table class="w-full text-left text-[13px]">
        <thead class="bg-[#EEF0E6] text-[10px] font-semibold uppercase tracking-wider text-gray-500">
            <tr>
                <th class="px-5 py-3">Tanggal</th>
                <th class="px-5 py-3">Nasabah</th>
                <th class="px-5 py-3">Rincian</th>
                <th class="px-5 py-3">Total</th>
                <th class="px-5 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody id="isi">
            @forelse ($setorans as $setoran)
            @php
            $rincian = $setoran->items
            ->map(fn ($item) => $item->jenisSampah->nama ?? null)
            ->filter()
            ->unique()
            ->implode(', ');
            $tgl = $setoran->tanggal_setoran ?? $setoran->created_at;
            @endphp
            <tr class="baris border-t border-black/5">
                <td class="px-5 py-4">{{ $tgl ? $tgl->translatedFormat('j M Y') : '-' }}</td>
                <td class="px-5 py-4">
                    <p class="font-semibold text-pine">{{ $setoran->nasabah->name ?? 'Nasabah' }}</p>
                    <p class="text-[11px] text-gray-500">{{ $setoran->kode_transaksi }}</p>
                </td>
                <td class="px-5 py-4">{{ $rincian !== '' ? $rincian : '-' }}</td>
                <td class="px-5 py-4 font-semibold text-pine">
                    Rp {{ number_format((int) $setoran->total_harga, 0, ',', '.') }}
                </td>
              <td class="px-5 py-4">
                    <span class="inline-flex items-center gap-4 text-[13px] font-semibold">
                        <a href="{{ route('petugas.setoran.show', $setoran->id) }}"
                            class="inline-flex items-center gap-1 text-pine hover:underline">
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <span>Detail</span>
                        </a>

                        <a href="{{ route('petugas.setoran.edit', $setoran) }}"
                            class="inline-flex items-center gap-1 text-leaf hover:underline">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20h9M16.500 3.500a2.100 2.100 0 0 1 3 3L7 19l-4 1 1-4z" />
                            </svg>
                            Edit
                        </a>

                        <form action="{{ route('petugas.setoran.destroy', $setoran) }}" method="POST"
                            class="inline form-hapus">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="hapus inline-flex items-center gap-1 text-red-600 hover:underline">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6" />
                                </svg>
                                Hapus
                            </button>
                        </form>
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-6 text-sm text-gray-500">Belum ada data setoran.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <p id="kosong" class="hidden px-5 py-6 text-sm text-gray-500">Tidak ada setoran yang cocok.</p>
</div>

@if ($setorans->hasPages())
<div class="mt-4">
    {{ $setorans->links() }}
</div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const cariInput = document.getElementById('cari');
        const rows = document.querySelectorAll('#isi .baris');
        const kosongEl = document.getElementById('kosong');

        if (cariInput && rows.length > 0 && kosongEl) {
            cariInput.addEventListener('input', function (e) {
                const q = e.target.value.toLowerCase().trim();
                let ada = 0;

                rows.forEach((r) => {
                    const cocok = r.textContent.toLowerCase().includes(q);
                    r.classList.toggle('hidden', !cocok);
                    if (cocok) ada++;
                });

                kosongEl.classList.toggle('hidden', ada > 0);
            });
        }

        document.querySelectorAll('form.form-hapus').forEach((form) => {
            form.addEventListener('submit', function (e) {
                if (!confirm('Hapus data setoran ini?')) {
                    e.preventDefault();
                }
            });
        });
    });

</script>
@endsection
