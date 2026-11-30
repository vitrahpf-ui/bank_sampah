@extends('layouts.app')

@section('title', 'Tarik Saldo - sampahPay')
@section('breadcrumb', 'SampahPay / Tarik-Saldo')
@section('page_title', 'Tarik Saldo')

@section('content')
    <div class="space-y-5">
        <div>
            <a href="{{ route('nasabah.dashboard') }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-pine transition hover:text-forest">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                <span>Kembali</span>
            </a>
        </div>

        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-pine sm:text-3xl">Tarik Saldo</h1>
            <p class="mt-1 text-xs text-slate-500 sm:text-sm">Ajukan penarikan saldo tabunganmu dengan mudah.</p>
        </div>

        @if (session('success'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                <p class="font-semibold">Periksa kembali data pengajuan kamu:</p>
                <ul class="mt-1 list-disc space-y-0.5 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[1fr_290px]">
            {{-- Form Tarik Saldo --}}
            <form action="{{ route('nasabah.tarik_saldo.store') }}" method="POST"
                class="space-y-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6">
                @csrf

                <div>
                    <label for="nominal" class="mb-1.5 block text-xs font-semibold text-slate-800">
                        Nominal penarikan
                    </label>
                    <input id="nominal" name="nominal" type="number" min="1" max="{{ $saldoTersedia }}" step="1"
                        value="{{ old('nominal') }}" placeholder="0" required
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-800 outline-none transition focus:border-leaf" />

                    <div class="mt-2.5 flex flex-wrap items-center gap-2">
                        <button type="button" data-nominal="25000"
                            class="btn-nominal rounded-full border border-slate-200 bg-white px-3.5 py-1 text-xs font-medium text-slate-700 transition hover:border-leaf hover:bg-lime-soft/40">
                            25rb
                        </button>
                        <button type="button" data-nominal="50000"
                            class="btn-nominal rounded-full border border-slate-200 bg-white px-3.5 py-1 text-xs font-medium text-slate-700 transition hover:border-leaf hover:bg-lime-soft/40">
                            50rb
                        </button>
                        <button type="button" data-nominal="100000"
                            class="btn-nominal rounded-full border border-slate-200 bg-white px-3.5 py-1 text-xs font-medium text-slate-700 transition hover:border-leaf hover:bg-lime-soft/40">
                            100rb
                        </button>
                        <button type="button" id="btn-tarik-semua"
                            class="rounded-full border border-slate-200 bg-white px-3.5 py-1 text-xs font-medium text-slate-700 transition hover:border-leaf hover:bg-lime-soft/40">
                            Tarik semua saldo
                        </button>
                    </div>
                </div>

                <div>
                    <label for="metode_pencairan_id" class="mb-1.5 block text-xs font-semibold text-slate-800">
                        Pilih bank atau e-wallet
                    </label>
                    <select id="metode_pencairan_id" name="metode_pencairan_id" required
                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-medium text-slate-800 outline-none transition focus:border-leaf">
                        <option value="">Pilih bank atau e-wallet</option>
                        @foreach ($metodePencairans as $metode)
                            <option value="{{ $metode->id }}"
                                {{ (string) old('metode_pencairan_id') === (string) $metode->id ? 'selected' : '' }}>
                                {{ $metode->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="nomor_akun" class="mb-1.5 block text-xs font-semibold text-slate-800">
                        Nomor rekening / akun e-wallet
                    </label>
                    <input id="nomor_akun" name="nomor_akun" type="text" maxlength="50"
                        value="{{ old('nomor_akun') }}" placeholder="Contoh: 081234567890 atau nomor rekening" required
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-medium text-slate-800 outline-none transition focus:border-leaf" />
                </div>

                <div>
                    <label for="catatan" class="mb-1.5 block text-xs font-semibold text-slate-800">
                        Catatan (opsional)
                    </label>
                    <textarea id="catatan" name="catatan" rows="4"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs text-slate-800 outline-none transition focus:border-leaf">{{ old('catatan') }}</textarea>
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-forest px-5 py-3 text-xs font-bold text-white transition hover:bg-pine">
                    Kirim Permintaan
                </button>
            </form>

            {{-- Kartu Ringkasan Saldo --}}
            <aside class="rounded-2xl bg-[#E9F5A8] p-5 text-pine shadow-xs">
                <p class="text-[10px] font-bold tracking-wider text-pine/70 uppercase">SALDO TERSEDIA</p>
                <p class="mt-1.5 text-2xl font-extrabold tracking-tight text-pine">
                    Rp {{ number_format($saldoTersedia, 0, ',', '.') }}
                </p>

                <div class="mt-5 space-y-2.5 border-t border-pine/10 pt-3.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-pine/80">Total saldo</span>
                        <span class="font-bold text-pine">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-pine/80">Saldo ditahan</span>
                        <span class="font-bold text-pine">Rp {{ number_format($saldoDitahan, 0, ',', '.') }}</span>
                    </div>
                </div>

                <p class="mt-4 text-[11px] leading-relaxed text-pine/75">
                    Saldo ditahan adalah permintaan yang masih menunggu persetujuan petugas.
                </p>
            </aside>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const inputNominal = document.getElementById('nominal');
            const btnTarikSemua = document.getElementById('btn-tarik-semua');
            const saldoTersedia = {{ (int) $saldoTersedia }};

            document.querySelectorAll('.btn-nominal').forEach((btn) => {
                btn.addEventListener('click', function () {
                    inputNominal.value = Number(btn.dataset.nominal || 0);
                    inputNominal.focus();
                });
            });

            btnTarikSemua.addEventListener('click', function () {
                inputNominal.value = saldoTersedia;
                inputNominal.focus();
            });
        });
    </script>
@endsection