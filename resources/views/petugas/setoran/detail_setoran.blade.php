@extends('layouts.app')

@section('title', 'Detail Setoran · sampahPay')
@section('breadcrumb', 'SampahPay / Setoran / Detail')
@section('header_title', 'Detail Setoran')

@section('content')
  <div class="mx-auto max-w-4xl space-y-6">
    <!-- Header & Tombol Aksi -->
    <div class="flex flex-wrap items-center justify-between gap-4">
      <div>
        <a href="{{ route('petugas.setoran.index') }}"
          class="inline-flex items-center gap-1 text-xs font-semibold text-[#3E9468] hover:underline">
          <span>‹ Kembali ke Riwayat Setoran</span>
        </a>
        <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-[#2D5A2A] sm:text-3xl">
          Detail Setoran
        </h1>
        <p class="mt-1 text-sm text-slate-500">
          Rincian transaksi setoran sampah nasabah.
        </p>
      </div>

      <div class="flex items-center gap-2.5">
        <a href="{{ route('petugas.setoran.edit', $setoran->id) }}"
          class="inline-flex items-center gap-1.5 rounded-xl border border-[#3E9468] bg-white px-4 py-2.5 text-xs font-semibold text-[#2D5A2A] transition hover:bg-[#D9EEE2]/40">
          <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
            <path d="m15 5 4 4" />
          </svg>
          <span>Edit Setoran</span>
        </a>
      </div>
    </div>

    <!-- Kartu Informasi Transaksi -->
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
      <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div>
          <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Kode Transaksi</p>
          <p class="mt-1 font-display text-sm font-bold text-[#2D5A2A]">{{ $setoran->kode_transaksi }}</p>
        </div>
        <div>
          <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tanggal Setoran</p>
          <p class="mt-1 text-sm font-semibold text-slate-700">
            {{ \Carbon\Carbon::parse($setoran->tanggal_setoran)->translatedFormat('d M Y, H:i') }}
          </p>
        </div>
        <div>
          <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nasabah</p>
          <p class="mt-1 text-sm font-semibold text-[#2D5A2A]">{{ $setoran->nasabah->name ?? '-' }}</p>
          <p class="text-xs text-slate-400">{{ $setoran->nasabah->email ?? '' }}</p>
        </div>
        <div>
          <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Petugas Penerima</p>
          <p class="mt-1 text-sm font-semibold text-slate-700">{{ $setoran->petugas->name ?? '-' }}</p>
        </div>
      </div>
    </section>

    <!-- Tabel Rincian Sampah -->
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
      <div class="border-b border-slate-100 px-6 py-4">
        <h2 class="font-display text-base font-bold text-[#2D5A2A]">Rincian Item Sampah</h2>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="bg-[#F3F2EC] text-[11px] font-semibold uppercase tracking-wider text-slate-500">
            <tr>
              <th class="px-6 py-3.5">No</th>
              <th class="px-6 py-3.5">Jenis Sampah</th>
              <th class="px-6 py-3.5 text-right">Berat / Jumlah</th>
              <th class="px-6 py-3.5 text-right">Harga Satuan</th>
              <th class="px-6 py-3.5 text-right">Subtotal</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse ($setoran->items as $index => $item)
              @php
                $satuan = $item->jenisSampah->satuan ?? 'kg';
              @endphp
              <tr class="hover:bg-slate-50/70">
                <td class="px-6 py-4 text-slate-500">{{ $index + 1 }}</td>
                <td class="px-6 py-4 font-semibold text-[#2D5A2A]">
                  {{ $item->jenisSampah->nama ?? '-' }}
                </td>
                <td class="px-6 py-4 text-right text-slate-700">
                  {{ rtrim(rtrim(number_format((float) $item->berat_kg, 2, ',', '.'), '0'), ',') }} {{ $satuan }}
                </td>
                <td class="px-6 py-4 text-right text-slate-700">
                  Rp {{ number_format((int) $item->harga_satuan, 0, ',', '.') }} / {{ $satuan }}
                </td>
                <td class="px-6 py-4 text-right font-semibold text-[#2D5A2A]">
                  Rp {{ number_format((int) $item->subtotal, 0, ',', '.') }}
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-400">
                  Tidak ada rincian item sampah.
                </td>
              </tr>
            @endforelse
          </tbody>
          <tfoot class="border-t border-slate-200 bg-[#F9F8F4]">
            <tr>
              <td colspan="4" class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                Total Setoran
              </td>
              <td class="px-6 py-4 text-right font-display text-base font-bold text-[#2D5A2A]">
                Rp {{ number_format((int) $setoran->total_harga, 0, ',', '.') }}
              </td>
            </tr>
          </tfoot>
        </table>
      </div>
    </section>
  </div>
@endsection