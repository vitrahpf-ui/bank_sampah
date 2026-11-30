@extends('layouts.app')

@section('title', 'Laporan Bulanan')
@section('breadcrumb', 'sampahPay / Laporan')
@section('header_title', 'Laporan Bulanan')

@section('content')
  @php
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
  @endphp

  <h2 class="font-head text-3xl font-semibold text-forest">Laporan Bulanan</h2>
  <p class="mt-2 text-xs text-slate-500">Analisis seluruh setoran berdasarkan periode dan kategori.</p>

  <!-- Filter -->
  <form id="filters" method="GET" action="{{ route('admin.laporan.index') }}"
    class="mt-6 grid gap-x-4 gap-y-4 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm sm:grid-cols-2 lg:grid-cols-3">
    <label>
      <span class="mb-1.5 block text-xs font-semibold text-forest">Bulan</span>
      <select name="bulan" id="bulan" class="sel">
        @foreach ($namaBulan as $num => $labelBulan)
          <option value="{{ $num }}" {{ (int) $bulan === $num ? 'selected' : '' }}>
            {{ $labelBulan }}
          </option>
        @endforeach
      </select>
    </label>

    <label>
      <span class="mb-1.5 block text-xs font-semibold text-forest">Tahun</span>
      <select name="tahun" id="tahun" class="sel">
        @foreach ($tahuns as $thn)
          <option value="{{ $thn }}" {{ (int) $tahun === (int) $thn ? 'selected' : '' }}>
            {{ $thn }}
          </option>
        @endforeach
      </select>
    </label>

    <label>
      <span class="mb-1.5 block text-xs font-semibold text-forest">Jenis Sampah</span>
      <select name="jenis_sampah_id" id="jenis" class="sel">
        <option value="">Semua Jenis</option>
        @foreach ($jenisSampahs as $s)
          <option value="{{ $s->id }}" {{ (string) $jenisSampahId === (string) $s->id ? 'selected' : '' }}>
            {{ $s->nama }}
          </option>
        @endforeach
      </select>
    </label>

    <label>
      <span class="mb-1.5 block text-xs font-semibold text-forest">Petugas</span>
      <select name="petugas_id" id="petugas" class="sel">
        <option value="">Semua Petugas</option>
        @foreach ($petugasList as $p)
          <option value="{{ $p->id }}" {{ (string) $petugasId === (string) $p->id ? 'selected' : '' }}>
            {{ $p->name }}
          </option>
        @endforeach
      </select>
    </label>

    <label>
      <span class="mb-1.5 block text-xs font-semibold text-forest">Nasabah</span>
      <select name="nasabah_id" id="nasabah" class="sel">
        <option value="">Semua Nasabah</option>
        @foreach ($nasabahList as $n)
          <option value="{{ $n->id }}" {{ (string) $nasabahId === (string) $n->id ? 'selected' : '' }}>
            {{ $n->name }}
          </option>
        @endforeach
      </select>
    </label>

    <div class="flex items-end justify-center sm:justify-start lg:justify-center">
      <a href="{{ route('admin.laporan.index') }}"
        class="inline-flex h-10 items-center px-4 text-xs font-semibold text-forest hover:underline">
        Reset
      </a>
    </div>
  </form>

  <!-- Ringkasan -->
  <div class="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
      <p class="text-xs text-forest">Total berat</p>
      <p id="sBerat" class="mt-3 font-head text-xl font-semibold text-forest">
        {{ rtrim(rtrim(number_format((float) $totalBeratKg, 2, '.', ''), '0'), '.') ?: '0' }} kg
      </p>
    </div>
    <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
      <p class="text-xs text-forest">Total nilai</p>
      <p id="sNilai" class="mt-3 font-head text-xl font-semibold text-forest">
        Rp {{ number_format((int) $totalNilai, 0, ',', '.') }}
      </p>
    </div>
    <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
      <p class="text-xs text-forest">Jumlah transaksi</p>
      <p id="sTrx" class="mt-3 font-head text-xl font-semibold text-forest">
        {{ $jumlahTransaksi }}
      </p>
    </div>
    <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
      <p class="text-xs text-forest">Nasabah aktif</p>
      <p id="sNas" class="mt-3 font-head text-xl font-semibold text-forest">
        {{ $nasabahAktif }}
      </p>
    </div>
  </div>

  <!-- Detail -->
  <div class="mt-6 flex items-center justify-between">
    <h3 class="text-xs font-semibold text-forest">Detail transaksi</h3>
    <a id="export" href="{{ route('admin.laporan.pratinjau', $filterParams) }}"
      class="rounded-lg bg-forest px-5 py-3 text-xs font-semibold text-white hover:bg-forest-dark">
      Export PDF
    </a>
  </div>

  <div class="mt-3 overflow-hidden rounded-xl border border-slate-200 bg-white">
    <div class="overflow-x-auto">
      <table class="w-full min-w-[720px] text-left text-xs">
        <thead class="bg-[#EEF0E3] text-[10px] font-semibold uppercase tracking-wider text-forest">
          <tr>
            <th class="px-4 py-3">Tanggal</th>
            <th class="px-4 py-3">Nasabah</th>
            <th class="px-4 py-3">Petugas</th>
            <th class="px-4 py-3">Jenis sampah</th>
            <th class="px-4 py-3">Jumlah</th>
            <th class="px-4 py-3">Harga</th>
            <th class="px-4 py-3">Subtotal</th>
          </tr>
        </thead>
        <tbody id="rows" class="divide-y divide-slate-100 text-forest">
          @forelse ($detailRows as $row)
            @php
              $tgl = $row['tanggal'];
              $satuan = $row['satuan'] ?: 'kg';
              $qtyFormatted = rtrim(rtrim(number_format((float) $row['jumlah'], 2, '.', ''), '0'), '.') ?: '0';
            @endphp
            <tr>
              <td class="px-4 py-3.5">{{ $tgl ? $tgl->translatedFormat('j M Y') : '-' }}</td>
              <td class="px-4 py-3.5">{{ $row['nasabah'] }}</td>
              <td class="px-4 py-3.5">{{ $row['petugas'] }}</td>
              <td class="px-4 py-3.5">{{ $row['jenis_sampah'] }}</td>
              <td class="px-4 py-3.5">{{ $qtyFormatted }} {{ $satuan }}</td>
              <td class="px-4 py-3.5">Rp {{ number_format((int) $row['harga'], 0, ',', '.') }}</td>
              <td class="px-4 py-3.5 font-bold">Rp {{ number_format((int) $row['subtotal'], 0, ',', '.') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-5 py-8 text-center text-xs text-slate-500">
                Belum ada setoran untuk filter ini. Ubah periode atau kategori.
              </td>
            </tr>
          @endforelse
        </tbody>
        @if (count($detailRows) > 0)
          <tfoot id="foot" class="bg-lime text-xs font-semibold text-forest">
            <tr>
              <td colspan="6" class="px-4 py-3.5">Total hasil filter</td>
              <td class="px-4 py-3.5">Rp {{ number_format((int) $totalNilai, 0, ',', '.') }}</td>
            </tr>
          </tfoot>
        @endif
      </table>
    </div>
    <p class="py-3 text-center text-[10px] text-slate-500">
      Menampilkan {{ count($detailRows) }} baris · {{ $periodeLabel }}
    </p>
  </div>

  <style>
    .sel {
      height: 2.5rem;
      width: 100%;
      border-radius: .5rem;
      border: 1px solid #e2e8f0;
      background: #fff;
      padding: 0 .6rem;
      font-size: .75rem;
      font-weight: 500;
      color: #2F5629;
    }

    .sel:focus {
      outline: none;
      border-color: #3B8A4F;
      box-shadow: 0 0 0 2px rgb(59 138 79 / .3);
    }
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const form = document.getElementById('filters');
      if (!form) return;

      form.querySelectorAll('select').forEach((select) => {
        select.addEventListener('change', function () {
          form.submit();
        });
      });
    });
  </script>
@endsection