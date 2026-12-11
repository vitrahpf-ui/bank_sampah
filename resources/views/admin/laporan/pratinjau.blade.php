@extends('layouts.app')

@section('title', 'Pratinjau Laporan')
@section('breadcrumb', 'sampahPay / Pratinjau')
@section('header_title', 'Laporan Bulanan')

@section('content')
  <style>
    @media print {
      aside,
      header,
      nav,
      .no-print {
        display: none !important;
      }

      body,
      main,
      #content {
        background: #ffffff !important;
        padding: 0 !important;
        margin: 0 !important;
        max-width: none !important;
      }

      .print-wrapper {
        max-width: none !important;
        padding: 0 !important;
        margin: 0 !important;
      }

      .sheet {
        box-shadow: none !important;
        border: none !important;
        border-radius: 0 !important;
        margin: 0 auto !important;
        max-width: 100% !important;
        padding: 16px 20px !important;
      }

      .tint {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
    }
  </style>

  <div class="print-wrapper mx-auto max-w-[640px]">
    <!-- Bar Aksi di Atas Lembar Pratinjau -->
    <div class="no-print flex flex-wrap items-center justify-between gap-3">
      <a href="{{ route('admin.laporan.index', $filterParams) }}"
        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold text-forest shadow-2xs transition hover:bg-lime/40">
        <span>←</span>
        <span>Kembali ke Laporan</span>
      </a>

      <button type="button" id="pdf"
        class="inline-flex items-center gap-2 rounded-lg bg-forest px-4 py-2.5 text-xs font-semibold text-white shadow-2xs transition hover:bg-forest-dark">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
          stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3" />
        </svg>
        <span>Unduh PDF</span>
      </button>
    </div>

    <!-- Lembar Dokumen Laporan -->
    <article class="sheet mt-5 rounded-xl border border-slate-200/80 bg-white px-7 py-8 shadow-md sm:px-10 sm:py-10">
      <!-- Kop Dokumen -->
      <div class="flex items-start justify-between gap-4 border-b-2 border-forest pb-4">
        <div>
          <p class="font-head text-xl font-bold tracking-tight text-forest">sampahPay</p>
          <p class="mt-0.5 text-[9px] font-semibold uppercase tracking-[0.16em] text-slate-500">
            Bank Sampah Digital
          </p>
        </div>
        <div class="text-right">
          <p class="text-[11px] font-medium text-slate-600">
            Dicetak {{ now()->translatedFormat('j F Y') }}
          </p>
          <p class="mt-0.5 text-[10px] text-slate-400">
            {{ now()->format('H:i') }} WIB
          </p>
        </div>
      </div>

      <!-- Judul & Metadata Periode -->
      <div class="mt-6 text-center">
        <h2 class="font-head text-sm font-semibold tracking-wide text-forest">
          Rekapitulasi Setoran Sampah
        </h2>
        <p class="mt-1 text-[11px] text-slate-500">
          Periode: <span class="font-semibold text-slate-700">{{ $periodeLabel }}</span>
          · Dicetak oleh <span class="font-semibold text-slate-700">{{ auth()->user()->name ?? 'Administrator' }}</span>
        </p>
      </div>

      <!-- Ringkasan Utama -->
      <div class="tint mt-6 grid grid-cols-2 divide-x divide-forest/15 rounded-lg bg-lime px-5 py-4 text-forest">
        <div class="pr-4">
          <p class="text-[11px] font-medium text-forest/80">Total transaksi</p>
          <p class="mt-1 font-head text-lg font-bold leading-snug">{{ $jumlahTransaksi }}</p>
        </div>
        <div class="pl-5 text-right sm:text-left">
          <p class="text-[11px] font-medium text-forest/80">Total nilai</p>
          <p class="mt-1 font-head text-lg font-bold leading-snug">
            Rp {{ number_format((int) $totalNilai, 0, ',', '.') }}
          </p>
        </div>
      </div>

      <!-- Rekap per Jenis Sampah -->
      <div class="mt-7">
        <h3 class="text-xs font-semibold text-forest">Rekap per jenis sampah</h3>
        <ul class="mt-2 divide-y divide-slate-100 rounded-lg border border-slate-100 bg-paper/50 px-3 text-xs text-forest">
          @forelse ($rekapJenisDetail as $itemJenis)
            @php
              $jumlahFormat = rtrim(rtrim(number_format((float) $itemJenis['jumlah'], 2, ',', '.'), '0'), ',');
            @endphp
            <li class="flex items-center justify-between gap-4 py-2.5">
              <div>
                <span class="font-medium text-slate-700">{{ $itemJenis['nama'] }}</span>
                <span class="ml-1.5 text-[11px] text-slate-400">
                  ({{ $jumlahFormat }} {{ $itemJenis['satuan'] }})
                </span>
              </div>
              <span class="font-semibold text-forest">
                Rp {{ number_format((int) $itemJenis['subtotal'], 0, ',', '.') }}
              </span>
            </li>
          @empty
            <li class="py-3 text-center text-[11px] text-slate-500">
              Belum ada setoran pada periode ini.
            </li>
          @endforelse
        </ul>
      </div>

      <!-- Detail Transaksi -->
      <div class="mt-7">
        <h3 class="text-xs font-semibold text-forest">Detail transaksi</h3>
        <div class="mt-2 overflow-x-auto">
          <table class="w-full border-collapse text-left text-[11px] text-forest">
            <thead>
              <tr class="border-b border-slate-200 bg-[#EEF0E3]/70 text-[10px] font-semibold uppercase tracking-wider text-forest">
                <th class="px-2.5 py-2">Tanggal</th>
                <th class="px-2.5 py-2">Nasabah</th>
                <th class="px-2.5 py-2">Nomor</th>
                <th class="px-2.5 py-2 text-right">Total</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              @forelse ($transaksiRows as $trx)
                <tr class="hover:bg-slate-50/70">
                  <td class="whitespace-nowrap px-2.5 py-2.5 text-slate-600">
                    {{ $trx['tanggal'] ? $trx['tanggal']->translatedFormat('j M Y') : '-' }}
                  </td>
                  <td class="px-2.5 py-2.5 font-medium text-slate-800">
                    {{ $trx['nasabah'] }}
                  </td>
                  <td class="whitespace-nowrap px-2.5 py-2.5 font-mono text-[10px] text-slate-600">
                    {{ $trx['kode_transaksi'] }}
                  </td>
                  <td class="whitespace-nowrap px-2.5 py-2.5 text-right font-semibold text-forest">
                    Rp {{ number_format((int) $trx['total'], 0, ',', '.') }}
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="py-4 text-center text-[11px] text-slate-500">
                    Tidak ada transaksi pada periode ini.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <!-- Footer Dokumen -->
      <p class="mt-8 border-t border-slate-100 pt-4 text-center text-[10px] text-slate-400">
        Halaman 1 dari 1 · sampahPay
      </p>
    </article>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const btnPdf = document.getElementById('pdf');
      if (!btnPdf) return;

      btnPdf.addEventListener('click', function () {
        const judulAsli = document.title;
        document.title = @json($namaBerkas);
        window.print();
        document.title = judulAsli;
      });
    });
  </script>
@endsection