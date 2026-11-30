@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran - sampahPay')
@section('breadcrumb', 'SampahPay / Konfirmasi-Pembayaran')
@section('page_title', 'Tarik Saldo')

@section('content')
    <div class="space-y-5">
        <div>
            <a href="{{ route('petugas.penarikan.index') }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-pine transition hover:text-forest">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m19 12-14 0" />
                    <path d="m12 19-7-7 7-7" />
                </svg>
                <span>Kembali ke Penarikan</span>
            </a>
        </div>

        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-pine sm:text-3xl">Konfirmasi Pembayaran</h1>
            <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                Pastikan dana telah ditransfer sebelum mengirim bukti ke nasabah.
            </p>
        </div>

        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                <p class="font-semibold">Periksa kembali unggahan bukti transfer:</p>
                <ul class="mt-1 list-disc space-y-0.5 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[440px_1fr]">
            {{-- Kartu Ringkasan Transfer --}}
            <aside class="rounded-2xl bg-[#E9F5A8] p-6 text-pine shadow-xs">
                <p class="text-[11px] font-bold tracking-wider text-pine/75 uppercase">RINGKASAN TRANSFER</p>
                <p class="mt-1.5 text-3xl font-extrabold tracking-tight text-pine">
                    Rp {{ number_format($penarikan->nominal, 0, ',', '.') }}
                </p>

                <div class="mt-5 space-y-3.5 border-t border-pine/15 pt-4">
                    <div>
                        <span class="block text-xs text-pine/75">Nasabah</span>
                        <span class="mt-0.5 block text-sm font-bold text-pine">{{ $penarikan->nasabah->name ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-pine/75">Tujuan</span>
                        <span class="mt-0.5 block text-sm font-bold text-pine">{{ $penarikan->metodePencairan->nama ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-pine/75">Nomor rekening / akun</span>
                        <span class="mt-0.5 block font-mono text-sm font-bold tracking-wide text-pine">
                            {{ $penarikan->nomor_akun }}
                        </span>
                    </div>
                    <div>
                        <span class="block text-xs text-pine/75">ID transaksi</span>
                        <span class="mt-0.5 block font-mono text-sm font-bold text-pine">
                            SP-{{ str_pad($penarikan->id, 4, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>
                </div>
            </aside>

            {{-- Form Unggah Bukti Pembayaran --}}
            <form action="{{ route('petugas.penarikan.setujui', $penarikan->id) }}" method="POST"
                enctype="multipart/form-data"
                class="w-full space-y-4 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                @csrf

                <div>
                    <h2 class="text-base font-bold text-pine">Unggah bukti pembayaran</h2>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Format JPG, PNG, atau WEBP dengan ukuran maksimal 5 MB.
                    </p>
                </div>

                <label for="bukti_transfer"
                    class="flex min-h-56 w-full cursor-pointer flex-col items-center justify-center rounded-2xl border border-dashed border-emerald-600/40 bg-[#FBFDF7] p-6 text-center transition hover:border-forest hover:bg-emerald-50/40">
                    <div id="upload-placeholder" class="flex flex-col items-center">
                        <svg class="h-9 w-9 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                            <circle cx="9" cy="9" r="2" />
                            <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                            <path d="M12 11v6" />
                            <path d="m9.5 13.5 2.5-2.5 2.5 2.5" />
                        </svg>
                        <p class="mt-3 text-sm font-bold text-pine">Pilih foto bukti transfer</p>
                        <p class="mt-1 text-xs text-slate-400">Klik untuk memilih gambar dari perangkat</p>
                    </div>

                    <img id="preview-bukti" src="" alt="Preview bukti transfer"
                        class="hidden max-h-64 rounded-xl object-contain" />

                    <input id="bukti_transfer" name="bukti_transfer" type="file"
                        accept="image/jpeg,image/png,image/webp" required class="sr-only" />
                </label>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('petugas.penarikan.index') }}"
                        class="rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100">
                        Simpan Nanti
                    </a>
                    <button type="submit"
                        class="rounded-xl bg-forest px-5 py-2.5 text-xs font-bold text-white transition hover:bg-pine">
                        Kirim Konfirmasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const inputFile = document.getElementById('bukti_transfer');
            const imgPreview = document.getElementById('preview-bukti');
            const placeholder = document.getElementById('upload-placeholder');

            inputFile.addEventListener('change', function () {
                const file = inputFile.files && inputFile.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = function (e) {
                    imgPreview.src = e.target.result;
                    imgPreview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            });
        });
    </script>
@endsection