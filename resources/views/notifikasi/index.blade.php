@extends('layouts.app')

@section('title', 'Notifikasi - sampahPay')
@section('breadcrumb', 'SampahPay / Notifikasi')
@section('page_title', 'Notifikasi')

@section('content')
    @php
        $isPetugas = auth()->user()->role === 'petugas';
        $routeBuka = $isPetugas ? 'petugas.notifikasi.buka' : 'nasabah.notifikasi.buka';
        $routeBacaSemua = $isPetugas ? 'petugas.notifikasi.baca-semua' : 'nasabah.notifikasi.baca-semua';
    @endphp

    <div class="space-y-5">
        @if (! $isPetugas)
            <!-- Link Kembali -->
            <div>
                <a href="{{ url()->previous() }}"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-forest transition hover:text-pine">
                    <span>< Kembali</span>
                </a>
            </div>
        @endif

        <!-- Header Halaman -->
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-pine sm:text-3xl">Notifikasi</h1>
            <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                {{ $isPetugas ? 'Permintaan dan pembaruan yang perlu ditindaklanjuti.' : 'Kabar terbaru tentang transaksi dan akunmu.' }}
            </p>
        </div>

        <!-- Counter & Tandai Semua Dibaca -->
        <div class="flex items-center justify-between gap-4 text-xs">
            <span class="font-medium text-slate-500">
                {{ $belumDibacaCount }} belum dibaca
            </span>

            @if ($belumDibacaCount > 0)
                <form action="{{ route($routeBacaSemua) }}" method="POST">
                    @csrf
                    <button type="submit" class="font-bold text-pine transition hover:text-forest">
                        Tandai semua dibaca
                    </button>
                </form>
            @endif
        </div>

        <!-- Daftar Notifikasi -->
        <div class="space-y-3">
            @forelse ($notifikasis as $notif)
                <a href="{{ route($routeBuka, $notif->id) }}"
                    class="flex items-center justify-between gap-4 rounded-2xl px-5 py-4 transition {{ $notif->is_read ? 'border border-slate-200/80 bg-white text-slate-700 hover:bg-slate-50/70' : 'bg-[#F4F8DF] text-pine hover:bg-[#EDF5CE]' }}">
                    <div class="flex items-start gap-3">
                        @if (! $notif->is_read)
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-forest"></span>
                        @endif
                        <div>
                            <p class="text-xs sm:text-sm {{ $notif->is_read ? 'font-semibold text-slate-700' : 'font-bold text-pine' }}">
                                {{ $notif->judul }}
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-400">
                                {{ $notif->created_at->translatedFormat('d M Y · H.i') }}
                            </p>
                        </div>
                    </div>

                    <span class="text-sm {{ $notif->is_read ? 'text-slate-400' : 'text-pine' }}" aria-hidden="true">
                        →
                    </span>
                </a>
            @empty
                <div class="rounded-2xl border border-slate-200/80 bg-white p-10 text-center text-xs text-slate-400">
                    Belum ada notifikasi.
                </div>
            @endforelse
        </div>
    </div>
@endsection