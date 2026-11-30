@extends('layouts.app')

@section('title', 'Beranda Nasabah - sampahPay')
@section('breadcrumb', 'SampahPay / Nasabah')
@section('page_title', 'Beranda Nasabah')

@section('content')
<div class="space-y-6">
    <!-- Header Sapaan -->
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                {{ strtoupper(now()->translatedFormat('l, d F Y')) }}
            </p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-pine sm:text-3xl">
                Halo, {{ $namaDepan }}.
            </h1>
            <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                Terima kasih sudah ikut menjaga bumi hari ini.
            </p>
        </div>

        <div class="hidden shrink-0 text-forest sm:block">
            <svg class="h-11 w-11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
            </svg>
        </div>
    </div>

    <!-- Grid Saldo Tabungan & Pintasan -->
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
        <!-- Kartu Saldo Tabungan -->
        <div class="flex flex-col justify-between rounded-2xl bg-[#E9F5A8] p-6 text-pine shadow-xs lg:col-span-7">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-pine/80">Saldo Tabungan</span>
                <svg class="h-4 w-4 text-pine/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect width="20" height="14" x="2" y="5" rx="2" />
                    <line x1="2" x2="22" y1="10" y2="10" />
                </svg>
            </div>

            <div class="mt-5">
                <p class="text-3xl font-extrabold tracking-tight text-pine sm:text-4xl">
                    Rp {{ number_format($totalSaldo, 0, ',', '.') }}
                </p>
            </div>

            <div class="mt-6">
                <a href="{{ route('nasabah.tarik_saldo') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-forest px-4 py-2.5 text-xs font-bold text-white transition hover:bg-pine">
                    <span>Tarik Saldo</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>

        <!-- Kartu Pintasan Kanan -->
        <div class="flex flex-col justify-between gap-4 lg:col-span-5">
            <a href="{{ route('nasabah.kalkulator') }}"
                class="group flex flex-1 items-center justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:border-forest/40">
                <div class="flex items-center gap-3.5">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#F4F8E8] text-forest">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="16" height="20" x="4" y="2" rx="2" />
                            <line x1="8" x2="16" y1="6" y2="6" />
                            <line x1="16" x2="16" y1="14" y2="18" />
                            <path d="M16 10h.01" />
                            <path d="M12 10h.01" />
                            <path d="M8 10h.01" />
                            <path d="M12 14h.01" />
                            <path d="M8 14h.01" />
                            <path d="M12 18h.01" />
                            <path d="M8 18h.01" />
                        </svg>
                    </div>
                    <div>
                        <span
                            class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase">PINTASAN</span>
                        <span class="mt-0.5 block text-sm font-bold text-pine">Kalkulator Estimasi</span>
                    </div>
                </div>
                <span class="text-sm text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-pine"
                    aria-hidden="true">→</span>
            </a>

            <a href="{{ route('nasabah.buku_tabungan', ['tab' => 'setoran']) }}"
                class="group flex flex-1 items-center justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:border-forest/40">
                <div class="flex items-center gap-3.5">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#F4F8E8] text-forest">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path
                                d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                        </svg>
                    </div>
                    <div>
                        <span
                            class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase">DAMPAKMU</span>
                        <span class="mt-0.5 block text-sm font-bold text-pine">
                            {{ number_format($totalKgDisetor, 2, ',', '.') }} kg disetor
                        </span>
                    </div>
                </div>
                <span class="text-sm text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-pine"
                    aria-hidden="true">→</span>
            </a>
        </div>
    </div>

    <!-- Banner Permintaan Tarik Saldo Menunggu -->
    @if ($penarikanMenunggu)
    <a href="{{ route('nasabah.buku_tabungan', ['tab' => 'penarikan']) }}"
        class="flex items-center justify-between gap-4 rounded-2xl bg-[#F4F8DF] px-5 py-4 text-pine transition hover:bg-[#EDF5CE]">
        <div class="flex items-center gap-3.5">
            <span
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-pine/20 bg-white/70 text-xs font-bold text-pine">
                $
            </span>
            <div>
                <p class="text-xs font-bold text-pine sm:text-sm">
                    Permintaan tarik saldo Rp {{ number_format($penarikanMenunggu->nominal, 0, ',', '.') }} menunggu
                    persetujuan
                </p>
                <p class="mt-0.5 text-[11px] text-pine/70">Lihat status permintaanmu</p>
            </div>
        </div>
        <span class="text-sm text-pine" aria-hidden="true">→</span>
    </a>
    @endif

    <!-- Aktivitas Terbaru -->
    <div class="space-y-3 pt-1">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">AKTIVITAS TERBARU</p>
                <h2 class="mt-0.5 text-base font-extrabold text-pine">Transaksi terakhir</h2>
            </div>
            <a href="{{ route('nasabah.buku_tabungan') }}"
                class="text-xs font-bold text-pine transition hover:text-forest">
                Lihat semua →
            </a>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <table class="w-full border-collapse text-left text-xs">
                <thead>
                    <tr
                        class="border-b border-slate-100 bg-slate-50/90 text-[10px] font-bold tracking-wider text-slate-500 uppercase">
                        <th class="px-6 py-3.5">TANGGAL</th>
                        <th class="px-6 py-3.5">RINCIAN</th>
                        <th class="px-6 py-3.5">STATUS</th>
                        <th class="px-6 py-3.5 text-right">NOMINAL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($aktivitasTerbaru as $trx)
                    <tr class="transition hover:bg-slate-50/60">
                        <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                            {{ $trx->tanggal->translatedFormat('d M Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-bold text-slate-800">{{ $trx->judul }}</p>
                            <p class="mt-0.5 font-mono text-[11px] text-slate-400">{{ $trx->kode }}</p>
                        </td>
                        <td class="whitespace-nowrap px-6 py-4">
                            @if ($trx->tipe === 'setoran')
                            <span class="font-semibold text-forest">Tercatat</span>
                            @elseif ($trx->status === 'menunggu')
                            <span
                                class="inline-flex items-center rounded-full bg-[#E9F5A8] px-2.5 py-1 text-[11px] font-semibold text-pine">
                                Pending
                            </span>
                            @elseif ($trx->status === 'disetujui')
                            <span
                                class="inline-flex items-center rounded-full bg-emerald-100/80 px-2.5 py-1 text-[11px] font-semibold text-emerald-800">
                                Disetujui
                            </span>
                            @else
                            <span
                                class="inline-flex items-center rounded-full bg-rose-100/80 px-2.5 py-1 text-[11px] font-semibold text-rose-700">
                                Ditolak
                            </span>
                            @endif
                        </td>
                        <td
                            class="whitespace-nowrap px-6 py-4 text-right font-bold {{ $trx->tipe === 'setoran' ? 'text-forest' : 'text-rose-600' }}">
                            {{ $trx->tipe === 'setoran' ? '+' : '-' }}Rp {{ number_format($trx->nominal, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-xs text-slate-400">
                            Belum ada transaksi terbaru.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
