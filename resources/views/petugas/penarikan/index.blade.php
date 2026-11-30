@extends('layouts.app')

@section('title', 'Tarik Saldo - sampahPay')
@section('breadcrumb', 'SampahPay / Penarikan')
@section('page_title', 'Tarik Saldo')

@section('content')
    <div class="space-y-5">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-pine sm:text-3xl">Permintaan Tarik Saldo</h1>
            <p class="mt-1 text-xs text-slate-500 sm:text-sm">Proses permintaan nasabah secara teliti.</p>
        </div>

        @if (session('success'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <!-- {{-- Tab Filter --}} -->
        <div class="flex items-center gap-6 border-b border-slate-200 text-xs font-semibold">
            <a href="{{ route('petugas.penarikan.index', ['status' => 'menunggu']) }}"
                class="-mb-px border-b-2 pb-2.5 transition {{ $status === 'menunggu' ? 'border-forest font-bold text-pine' : 'border-transparent text-slate-500 hover:text-pine' }}">
                Pending ({{ $jumlahMenunggu }})
            </a>
            <a href="{{ route('petugas.penarikan.index', ['status' => 'disetujui']) }}"
                class="-mb-px border-b-2 pb-2.5 transition {{ $status === 'disetujui' ? 'border-forest font-bold text-pine' : 'border-transparent text-slate-500 hover:text-pine' }}">
                Disetujui
            </a>
            <a href="{{ route('petugas.penarikan.index', ['status' => 'ditolak']) }}"
                class="-mb-px border-b-2 pb-2.5 transition {{ $status === 'ditolak' ? 'border-forest font-bold text-pine' : 'border-transparent text-slate-500 hover:text-pine' }}">
                Ditolak & Dibatalkan
            </a>
        </div>

        <!-- {{-- Grid Kartu Permintaan --}} -->
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($penarikans as $item)
                @php
                    $statusClass = match ($item->status) {
                        'menunggu' => 'bg-amber-50 text-amber-800 ring-amber-200',
                        'disetujui' => 'bg-green-50 text-green-700 ring-green-200',
                        'ditolak' => 'bg-rose-50 text-rose-700 ring-rose-200',
                        default => 'bg-slate-50 text-slate-700 ring-slate-200',
                    };

                    $statusLabel = match ($item->status) {
                        'menunggu' => 'Menunggu',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                        default => ucfirst((string) $item->status),
                    };
                @endphp

                <div class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
                    <div>
                        <!-- {{-- Header Kartu: Nama + Kode + Badge Status --}} -->
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h2 class="text-sm font-bold text-slate-800">{{ $item->nasabah->name ?? '-' }}</h2>
                                <p class="mt-0.5 font-mono text-[11px] text-slate-400">
                                    SP-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}
                                </p>
                            </div>

                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        <!-- {{-- Nominal Penarikan --}} -->
                        <p class="mt-4 text-2xl font-extrabold tracking-tight text-pine">
                            Rp {{ number_format($item->nominal, 0, ',', '.') }}
                        </p>

                        <!-- {{-- Metadata 2x2 --}} -->
                        <div class="mt-4 grid grid-cols-2 gap-x-4 gap-y-3 text-xs">
                            <div>
                                <span class="block text-[11px] text-slate-400">Saldo saat ini</span>
                                <span class="mt-0.5 block font-bold text-slate-800">
                                    Rp {{ number_format($item->nasabah->saldo ?? 0, 0, ',', '.') }}
                                </span>
                            </div>
                            <div>
                                <span class="block text-[11px] text-slate-400">Diajukan</span>
                                <span class="mt-0.5 block font-bold text-slate-800">
                                    {{ $item->created_at->translatedFormat('d M Y') }}
                                </span>
                            </div>
                            <div>
                                <span class="block text-[11px] text-slate-400">Tujuan</span>
                                <span class="mt-0.5 block font-bold text-slate-800">
                                    {{ $item->metodePencairan->nama ?? '-' }}
                                </span>
                            </div>
                            <div>
                                <span class="block text-[11px] text-slate-400">Nomor rekening / akun</span>
                                <span class="mt-0.5 block font-mono font-bold text-slate-800">
                                    {{ $item->nomor_akun }}
                                </span>
                            </div>
                        </div>

                        <!-- {{-- Catatan Nasabah (jika ada) --}} -->
                        @if ($item->catatan)
                            <div class="mt-3.5 rounded-xl bg-slate-100/90 px-3.5 py-2 text-xs italic text-slate-500">
                                "{{ $item->catatan }}"
                            </div>
                        @endif

                        <!-- {{-- Info Waktu Diproses untuk Status Disetujui / Ditolak --}} -->
                        @if ($item->status !== 'menunggu')
                            <p class="mt-3 text-[11px] text-slate-400">
                                Diproses · {{ $item->updated_at->translatedFormat('d M Y, H.i') }}
                            </p>
                        @endif
                    </div>

                    <!-- {{-- Aksi Kartu --}} -->
                    @if ($item->status === 'menunggu')
                        <div class="mt-5 grid grid-cols-2 gap-3">
                            <form action="{{ route('petugas.penarikan.tolak', $item->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menolak permintaan penarikan ini?')">
                                @csrf
                                <button type="submit"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-800 transition hover:bg-rose-50 hover:text-rose-600">
                                    Tolak
                                </button>
                            </form>

                            <a href="{{ route('petugas.penarikan.form_setujui', $item->id) }}"
                                class="flex items-center justify-center rounded-xl bg-forest px-4 py-2.5 text-xs font-bold text-white transition hover:bg-pine">
                                Setujui
                            </a>
                        </div>
                    @elseif ($item->status === 'disetujui')
                        <div class="mt-4 flex items-center gap-2">
                            @if (empty($item->bukti_transfer))
                                <a href="{{ route('petugas.penarikan.form_setujui', $item->id) }}"
                                    class="w-full rounded-xl border border-emerald-600/40 bg-white px-4 py-2.5 text-center text-xs font-bold text-pine transition hover:bg-emerald-50">
                                    Lengkapi Bukti Pembayaran
                                </a>
                            @else
                                <a href="{{ asset('storage/' . $item->bukti_transfer) }}" target="_blank"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-center text-xs font-semibold text-pine transition hover:border-leaf">
                                    Lihat Bukti Transfer
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-slate-200/80 bg-white p-10 text-center text-xs text-slate-400 shadow-xs">
                    Belum ada permintaan tarik saldo pada tab ini.
                </div>
            @endforelse
        </div>

        @if ($penarikans->hasPages())
            <div>
                {{ $penarikans->links() }}
            </div>
        @endif
    </div>
@endsection