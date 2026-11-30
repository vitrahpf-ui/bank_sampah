@extends('layouts.app')

@section('title', 'Buku Tabungan - sampahPay')
@section('breadcrumb', 'SampahPay / Tabungan')
@section('page_title', 'Buku Tabungan')

@section('content')
    <div class="space-y-6">
        <div>
            <a href="{{ url()->previous() }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-forest transition hover:text-pine">
                <span>< Kembali</span>
            </a>
        </div>

        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-pine sm:text-3xl">Buku Tabungan</h1>
            <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                Semua transaksi dan perjalanan sampahmu tersimpan rapi di sini.
            </p>
        </div>

        <!-- Kartu Total Saldo -->
        <div class="w-full max-w-xs rounded-2xl bg-[#E9F5A8] p-5 text-pine shadow-xs">
            <p class="text-xs font-medium text-pine/80">Total saldo</p>
            <p class="mt-1.5 text-2xl font-extrabold tracking-tight text-pine sm:text-3xl">
                Rp {{ number_format($totalSaldo, 0, ',', '.') }}
            </p>
            <p class="mt-1.5 text-[11px] text-pine/75">
                Saldo tersedia Rp {{ number_format($saldoTersedia, 0, ',', '.') }}
            </p>
        </div>

        <!-- Tab Setoran Sampah & Penarikan Saldo -->
        <div class="flex items-center gap-6 border-b border-slate-200 text-xs font-bold">
            <a href="{{ route('nasabah.buku_tabungan', ['tab' => 'setoran']) }}"
                class="-mb-px border-b-2 px-1 pb-3 transition {{ $tab === 'setoran' ? 'border-forest text-forest' : 'border-transparent text-slate-500 hover:text-pine' }}">
                Setoran Sampah
            </a>
            <a href="{{ route('nasabah.buku_tabungan', ['tab' => 'penarikan']) }}"
                class="-mb-px border-b-2 px-1 pb-3 transition {{ $tab === 'penarikan' ? 'border-forest text-forest' : 'border-transparent text-slate-500 hover:text-pine' }}">
                Penarikan Saldo
            </a>
        </div>

        <!-- Search, Filter Tanggal & Urutan -->
        <form action="{{ route('nasabah.buku_tabungan') }}" method="GET"
            class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="hidden" name="sort" value="{{ $sort }}">

            <div class="flex flex-wrap items-center gap-3">
                <div class="relative w-full sm:w-80">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </span>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari transaksi..."
                        class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pr-4 pl-10 text-xs text-slate-700 placeholder-slate-400 transition focus:border-forest focus:outline-none">
                </div>

                <div class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs text-slate-700 transition hover:border-slate-300">
                    <svg class="h-3.5 w-3.5 shrink-0 text-forest" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                    </svg>
                    <span class="whitespace-nowrap font-semibold text-slate-700">Filter tanggal</span>
                    <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()"
                        class="border-0 bg-transparent p-0 text-xs text-slate-600 focus:ring-0 focus:outline-none">
                </div>
            </div>

            <a href="{{ route('nasabah.buku_tabungan', array_merge(request()->query(), ['sort' => $sort === 'desc' ? 'asc' : 'desc'])) }}"
                class="self-end px-2 py-2 text-xs font-bold text-pine transition hover:text-forest sm:self-center">
                {{ $sort === 'desc' ? 'Urutkan terbaru' : 'Urutkan terlama' }}
            </a>
        </form>

        <!-- Tabel Riwayat -->
        <div class="overflow-x-auto rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            @if ($tab === 'penarikan')
                <table class="w-full border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/90 text-[10px] font-bold tracking-wider text-slate-500 uppercase">
                            <th class="px-6 py-3.5">TANGGAL</th>
                            <th class="px-6 py-3.5">RINCIAN</th>
                            <th class="px-6 py-3.5">STATUS</th>
                            <th class="px-6 py-3.5">BUKTI TRANSFER</th>
                            <th class="px-6 py-3.5 text-right">NOMINAL</th>
                            <th class="px-6 py-3.5 text-center">DETAIL</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($penarikans as $item)
                            @php
                                [$badgeClass, $badgeLabel] = match ($item->status) {
                                    'menunggu' => ['bg-[#E9F5A8] text-pine', 'Pending'],
                                    'disetujui' => ['bg-emerald-100/80 text-emerald-800', 'Disetujui'],
                                    'ditolak' => ['bg-rose-100/80 text-rose-700', 'Ditolak'],
                                    default => ['bg-slate-100 text-slate-700', ucfirst((string) $item->status)],
                                };
                            @endphp
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                                    {{ $item->created_at->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-800">
                                        Penarikan Saldo{{ $item->metodePencairan ? ' · ' . $item->metodePencairan->nama : '' }}
                                    </p>
                                    <p class="mt-0.5 font-mono text-[11px] text-slate-400">
                                        TR-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}
                                    </p>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $badgeClass }}">
                                        {{ $badgeLabel }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-[11px]">
                                    @if (!empty($item->bukti_transfer))
                                        <a href="{{ asset('storage/' . $item->bukti_transfer) }}" target="_blank"
                                            class="font-semibold text-forest underline decoration-forest/40 underline-offset-2 transition hover:text-pine">
                                            Lihat bukti
                                        </a>
                                    @elseif ($item->status === 'disetujui')
                                        <span class="text-slate-400">Menunggu bukti</span>
                                    @else
                                        <span class="text-slate-400">Belum tersedia</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right font-bold text-rose-600">
                                    -Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-center">
                                    <a href="{{ route('nasabah.buku_tabungan.penarikan.show', $item->id) }}" title="Lihat detail penarikan"
                                        class="inline-flex items-center justify-center rounded-lg p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-pine">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-xs text-slate-400">
                                    Belum ada riwayat penarikan saldo.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @else
                <table class="w-full border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/90 text-[10px] font-bold tracking-wider text-slate-500 uppercase">
                            <th class="px-6 py-3.5">TANGGAL</th>
                            <th class="px-6 py-3.5">RINCIAN</th>
                            <th class="px-6 py-3.5">STATUS</th>
                            <th class="px-6 py-3.5 text-right">NOMINAL</th>
                            <th class="px-6 py-3.5 text-center">DETAIL</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($setorans as $setoran)
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                                    {{ $setoran->created_at->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-800">{{ $setoran->jenis_sampah ?? 'Setoran Sampah' }}</p>
                                    <p class="mt-0.5 font-mono text-[11px] text-slate-400">
                                        ST-{{ str_pad($setoran->id, 4, '0', STR_PAD_LEFT) }}
                                    </p>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 font-semibold text-forest">
                                    Tercatat
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right font-bold text-forest">
                                    +Rp {{ number_format($setoran->nominal ?? ($setoran->total_harga ?? 0), 0, ',', '.') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-center">
                                    <a href="{{ route('nasabah.buku_tabungan.show', $setoran->id) }}" title="Lihat detail setoran"
                                        class="inline-flex items-center justify-center rounded-lg p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-pine">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-xs text-slate-400">
                                    Belum ada riwayat setoran sampah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection