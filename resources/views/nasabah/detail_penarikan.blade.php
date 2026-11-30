@extends('layouts.app')

@section('title', 'Detail Penarikan Saldo · sampahPay')
@section('breadcrumb', 'SampahPay / Tabungan / Detail Penarikan')
@section('header_title', 'Detail Penarikan Saldo')

@section('content')
  @php
    [$badgeClass, $badgeLabel] = match ($penarikan->status) {
        'menunggu' => ['bg-[#E9F5A8] text-[#2D5A2A]', 'Pending'],
        'disetujui' => ['bg-emerald-100/80 text-emerald-800', 'Disetujui'],
        'ditolak' => ['bg-rose-100/80 text-rose-700', 'Ditolak'],
        default => ['bg-slate-100 text-slate-700', ucfirst((string) $penarikan->status)],
    };
  @endphp

  <div class="mx-auto max-w-4xl space-y-6">
    <!-- Header -->
    <div class="flex flex-wrap items-center justify-between gap-4">
      <div>
        <a href="{{ route('nasabah.buku_tabungan', ['tab' => 'penarikan']) }}"
          class="inline-flex items-center gap-1 text-xs font-semibold text-[#3E9468] hover:underline">
          <span>‹ Kembali ke Buku Tabungan</span>
        </a>
        <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-[#2D5A2A] sm:text-3xl">
          Detail Penarikan Saldo
        </h1>
        <p class="mt-1 text-sm text-slate-500">
          Rincian pengajuan penarikan saldo tabunganmu.
        </p>
      </div>

      <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $badgeClass }}">
        {{ $badgeLabel }}
      </span>
    </div>

    <!-- Kartu Informasi Penarikan -->
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
      <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div>
          <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Kode Transaksi</p>
          <p class="mt-1 font-display text-sm font-bold text-[#2D5A2A]">
            TR-{{ str_pad($penarikan->id, 3, '0', STR_PAD_LEFT) }}
          </p>
        </div>
        <div>
          <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tanggal Pengajuan</p>
          <p class="mt-1 text-sm font-semibold text-slate-700">
            {{ $penarikan->created_at->translatedFormat('d M Y, H:i') }}
          </p>
        </div>
        <div>
          <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Metode Pencairan</p>
          <p class="mt-1 text-sm font-semibold text-[#2D5A2A]">
            {{ $penarikan->metodePencairan->nama ?? '-' }}
          </p>
        </div>
        <div>
          <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nomor Akun / Rekening</p>
          <p class="mt-1 font-mono text-sm font-semibold text-slate-700">
            {{ $penarikan->nomor_akun ?? '-' }}
          </p>
        </div>
      </div>
    </section>

    <!-- Rincian Nominal & Bukti Transfer -->
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
      <div class="border-b border-slate-100 px-6 py-4">
        <h2 class="font-display text-base font-bold text-[#2D5A2A]">Rincian Pencairan</h2>
      </div>

      <div class="space-y-4 p-6 text-sm">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
          <span class="text-slate-500">Nominal Penarikan</span>
          <span class="font-display text-base font-bold text-rose-600">
            -Rp {{ number_format((int) $penarikan->nominal, 0, ',', '.') }}
          </span>
        </div>

        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
          <span class="text-slate-500">Bukti Transfer</span>
          @if (!empty($penarikan->bukti_transfer))
            <a href="{{ asset('storage/' . $penarikan->bukti_transfer) }}" target="_blank"
              class="font-semibold text-[#3E9468] underline decoration-[#3E9468]/40 underline-offset-2 hover:text-[#2D5A2A]">
              Lihat Bukti Transfer
            </a>
          @else
            <span class="text-xs text-slate-400">
              {{ $penarikan->status === 'disetujui' ? 'Menunggu bukti' : 'Belum tersedia' }}
            </span>
          @endif
        </div>

        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Catatan</p>
          <p class="mt-1 text-slate-700">
            {{ $penarikan->catatan ?: '-' }}
          </p>
        </div>
      </div>
    </section>
  </div>
@endsection