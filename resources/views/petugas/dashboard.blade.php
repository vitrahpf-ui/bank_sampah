@extends('layouts.app')

@section('title', 'Beranda Petugas')
@section('breadcrumb', 'sampahPay / Petugas')
@section('header_title', 'Beranda Petugas')

@section('content')
  @php
    $user = auth()->user();
    $namaLengkap = $user->name ?? 'Petugas';
    $namaDepan = explode(' ', trim($namaLengkap))[0] ?: $namaLengkap;

    $fmtNum = fn ($v) => rtrim(rtrim(number_format((float) $v, 1, ',', '.'), '0'), ',') ?: '0';
    $fmtRp = fn ($v) => ((int) $v < 0 ? '-' : '') . 'Rp ' . number_format(abs((int) $v), 0, ',', '.');
  @endphp

  <div class="mx-auto max-w-[1200px] space-y-6">
    <!-- Banner sapaan -->
    <section style="background-color: #E9F29C;" class="flex flex-wrap items-center justify-between gap-4 rounded-2xl px-8 py-8">
      <div>
        <p class="text-[10px] font-bold uppercase tracking-widest text-[#2D5A2A]">
          {{ now()->translatedFormat('l, j F Y') }}
        </p>
        <h1 class="mt-3 font-head text-[28px] font-semibold text-[#2D5A2A]">
          Halo, {{ $namaDepan }}.
        </h1>
        <p class="mt-3 text-sm text-gray-600">
          Berikut ringkasan aktivitas bank sampah hari ini.
        </p>
      </div>
      <a href="{{ \Illuminate\Support\Facades\Route::has('petugas.setoran.create') ? route('petugas.setoran.create') : '#' }}"
        style="background-color: #2D5A2A;"
        class="rounded-lg px-5 py-3 text-sm font-semibold text-white transition hover:opacity-95">
        + Input Setoran
      </a>
    </section>

    <!-- Kartu statistik -->
    <section class="grid grid-cols-2 gap-4 xl:grid-cols-4">
      <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-black/5">
        <p class="text-[13px] text-gray-600">Setoran hari ini</p>
        <p class="mt-3 font-head text-2xl font-semibold text-[#2D5A2A]">{{ $jumlahSetoranHariIni }}</p>
        <p class="mt-3 text-[11px] text-gray-500">transaksi tercatat</p>
      </div>

      <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-black/5">
        <p class="text-[13px] text-gray-600">Total berat</p>
        <p class="mt-3 font-head text-2xl font-semibold text-[#2D5A2A]">{{ $fmtNum($totalBeratKgHariIni) }} kg</p>
        <p class="mt-3 text-[11px] text-gray-500">khusus sampah kilogram</p>
      </div>

      <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-black/5">
        <p class="text-[13px] text-gray-600">Total nilai</p>
        <p class="mt-3 font-head text-2xl font-semibold text-[#2D5A2A]">{{ $fmtRp($totalNilaiHariIni) }}</p>
        <p class="mt-3 text-[11px] text-gray-500">nilai setoran hari ini</p>
      </div>

      <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-black/5">
        <p class="text-[13px] text-gray-600">Menunggu persetujuan</p>
        <p class="mt-3 font-head text-2xl font-semibold text-[#2D5A2A]">{{ $menungguPersetujuan }}</p>
        <p class="mt-3 text-[11px] text-gray-500">
          <a href="{{ \Illuminate\Support\Facades\Route::has('petugas.tarik.index') ? route('petugas.tarik.index') : '#' }}" class="hover:underline">
            permintaan tarik saldo →
          </a>
        </p>
      </div>
    </section>

    <!-- Tombol aksi cepat -->
    <div class="flex flex-wrap gap-3">
      <a href="{{ \Illuminate\Support\Facades\Route::has('petugas.setoran.create') ? route('petugas.setoran.create') : '#' }}"
        style="background-color: #2D5A2A;"
        class="inline-flex items-center gap-2 rounded-lg px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-95">
        <span>Input Setoran Baru</span>
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M5 12h14M12 5l7 7-7 7"/>
        </svg>
      </a>
      <a href="{{ \Illuminate\Support\Facades\Route::has('petugas.setoran.index') ? route('petugas.setoran.index') : '#' }}"
        style="border-color: #3E9468; color: #2D5A2A;"
        class="rounded-lg border bg-white px-5 py-2.5 text-sm font-semibold transition hover:bg-slate-50">
        Riwayat Setoran
      </a>
    </div>

    <!-- Setoran terbaru -->
    <section class="pt-4">
      <div class="mb-3 flex items-center justify-between">
        <h3 class="text-sm font-semibold text-[#2D5A2A]">Setoran terbaru</h3>
        <a href="{{ \Illuminate\Support\Facades\Route::has('petugas.setoran.index') ? route('petugas.setoran.index') : '#' }}"
          style="color: #3E9468;"
          class="text-sm font-semibold hover:underline">
          Lihat semua
        </a>
      </div>
      <div class="overflow-hidden rounded-xl bg-white ring-1 ring-black/5">
        <table class="w-full text-left text-[13px]">
          <thead class="bg-[#EEF0E6] text-[10px] font-semibold uppercase tracking-wider text-gray-500">
            <tr>
              <th class="px-5 py-3">Tanggal</th>
              <th class="px-5 py-3">Nasabah</th>
              <th class="px-5 py-3">Rincian</th>
              <th class="px-5 py-3 text-right">Total</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($setoranTerbaru as $setoran)
              @php
                $tgl = $setoran->tanggal_setoran ? \Carbon\Carbon::parse($setoran->tanggal_setoran)->translatedFormat('j M Y') : '-';
                $nasabahNama = $setoran->nasabah->name ?? $setoran->nasabah->nama ?? 'Nasabah';
                $kodeNasabah = $setoran->nasabah->kode ?? $setoran->nasabah->kode_nasabah ?? ('SP-' . str_pad((string) ($setoran->nasabah_id ?? $setoran->id), 4, '0', STR_PAD_LEFT));
                $rincian = $setoran->items
                    ->map(fn ($it) => $it->jenisSampah->nama ?? null)
                    ->filter()
                    ->unique()
                    ->implode(', ');
              @endphp
              <tr class="border-t border-black/5">
                <td class="px-5 py-4">{{ $tgl }}</td>
                <td class="px-5 py-4">
                  <p class="font-semibold text-[#2D5A2A]">{{ $nasabahNama }}</p>
                  <p class="text-[11px] text-gray-500">{{ $kodeNasabah }}</p>
                </td>
                <td class="px-5 py-4">{{ $rincian ?: '-' }}</td>
                <td class="px-5 py-4 text-right font-semibold text-[#2D5A2A]">{{ $fmtRp($setoran->total_harga ?? 0) }}</td>
              </tr>
            @empty
              <tr class="border-t border-black/5">
                <td colspan="4" class="px-5 py-6 text-center text-gray-500">Belum ada data setoran terbaru.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>
@endsection