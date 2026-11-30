@extends('layouts.app')

@section('title', 'Kalkulator Estimasi · sampahPay')
@section('breadcrumb', 'SampahPay / Kalkulator')
@section('header_title', 'Kalkulator')

@section('content')
<div class="mx-auto max-w-5xl">
    <a href="{{ route('nasabah.dashboard') }}"
        class="inline-flex items-center gap-1 text-xs font-semibold text-leaf hover:underline">
        <span>‹ Kembali</span>
    </a>

    <h1 class="mt-2 font-display text-[28px] font-bold tracking-tight text-pine sm:text-[32px]">
        Kalkulator Estimasi
    </h1>
    <p class="mt-1 text-sm text-slate-500">
        Hitung perkiraan nilai sampah sebelum kamu menyetorkannya.
    </p>

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-[1fr_290px]">
        <!-- KARTU KIRI: ITEM SAMPAH -->
        <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-sm font-bold text-pine">Item sampah</h2>
                <button type="button" id="btn-reset"
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 transition hover:text-pine">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                        <path d="M3 3v5h5" />
                    </svg>
                    <span>Reset</span>
                </button>
            </div>

            <div id="daftar-baris" class="mt-5 space-y-4"></div>

            <button type="button" id="btn-tambah-baris"
                class="mt-5 inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-pine transition hover:border-leaf hover:bg-paper">
                <span class="text-sm leading-none">+</span>
                <span>Tambah Baris</span>
            </button>
        </section>

        <!-- KARTU KANAN: ESTIMASI TOTAL -->
        <aside class="rounded-2xl bg-[#E6F08A] p-6 text-pine shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-pine/75">
                ESTIMASI TOTAL
            </p>

            <p id="estimasi-total" class="mt-3 font-display text-3xl font-bold tracking-tight text-pine">
                Rp 0
            </p>

            <p id="jumlah-jenis-info" class="mt-2 text-xs font-medium text-pine/80">
                0 jenis sampah dipilih
            </p>

            <p class="mt-1 text-[11px] leading-relaxed text-pine/70">
                Estimasi saja. Nilai akhir mengikuti hasil timbangan petugas dan harga saat setor.
            </p>

            <a href="{{ route('nasabah.kalkulator') }}#daftar-harga"
                class="mt-6 flex w-full items-center justify-center rounded-xl border border-pine/20 bg-[#EDF4A6] px-4 py-2.5 text-xs font-bold text-pine transition hover:bg-[#F3F8C4]">
                Lihat Daftar Harga
            </a>
        </aside>
    </div>

    <!-- DAFTAR HARGA AKTIF (OPSIONAL SAAT KLIK LIHAT DAFTAR HARGA) -->
    <section id="daftar-harga" class="mt-8 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
        <h2 class="font-display text-sm font-bold text-pine">Daftar Harga Sampah Aktif</h2>
        <p class="mt-1 text-xs text-slate-500">Referensi harga per satuan yang dipakai kalkulator.</p>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#EEF0E6] text-[10px] font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-2.5">Jenis Sampah</th>
                        <th class="px-4 py-2.5">Satuan</th>
                        <th class="px-4 py-2.5 text-right">Harga</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($jenisSampahs as $sampah)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-pine">{{ $sampah->nama }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $sampah->satuan ?? 'kg' }}</td>
                        <td class="px-4 py-3 text-right font-semibold text-pine">
                            Rp {{ number_format((int) ($sampah->harga ?? 0), 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-4 py-4 text-center text-slate-400">Belum ada data harga sampah.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

@php
$dataSampah = $jenisSampahs->map(fn ($s) => [
'id' => $s->id,
'nama' => $s->nama,
'harga' => (int) ($s->harga ?? 0),
'satuan' => $s->satuan ?? 'kg',
])->values();
@endphp

<script>
    // Tunggu sampai seluruh elemen HTML di halaman selesai dimuat
    document.addEventListener('DOMContentLoaded', function () {
        // Ambil data jenis sampah dari Laravel (PHP) ke bentuk array JavaScript
        const dataSampah = @json($dataSampah);

        // Ambil elemen-elemen utama di halaman berdasarkan ID
        const daftarBaris = document.getElementById('daftar-baris'); // Wadah semua baris sampah
        const btnTambah = document.getElementById('btn-tambah-baris'); // Tombol + Tambah Baris
        const btnReset = document.getElementById('btn-reset'); // Tombol Reset
        const totalEl = document.getElementById('estimasi-total'); // Teks estimasi total rupiah
        const infoJenisEl = document.getElementById('jumlah-jenis-info'); // Teks jumlah jenis sampah terpilih

        // Mengubah angka (misal: 3500) menjadi format rupiah Indonesia (misal: "Rp 3.500")
        function formatRupiah(angka) {
            return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
        }

        // Membuat 1 baris input (dropdown jenis sampah, input berat kg, subtotal, dan tombol hapus)
        function buatBaris(selectedId = '', berat = '') {
            const row = document.createElement('div');
            row.className = 'baris-item grid grid-cols-1 items-end gap-3 sm:grid-cols-[1fr_130px_auto_auto]';

            // Susun pilihan <option> dari dataSampah dan simpan harga di atribut data-harga
            const optionsHtml = ['<option value="">Pilih jenis sampah</option>'].concat(
                dataSampah.map((item) => {
                    const isSelected = String(item.id) === String(selectedId) ? 'selected' : '';
                    return `<option value="${item.id}" data-harga="${item.harga}" ${isSelected}>${item.nama}</option>`;
                })
            ).join('');

            // Isi struktur HTML untuk baris baru
            row.innerHTML = `
                <div>
                    <label class="mb-1.5 block text-[11px] font-medium text-slate-500">Jenis sampah</label>
                    <select class="pilih-sampah w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-medium text-slate-800 outline-none focus:border-leaf">
                        ${optionsHtml}
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-[11px] font-medium text-slate-500">Jumlah (kg)</label>
                    <input type="number" step="0.1" min="0" value="${berat}" placeholder="0"
                        class="input-berat w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs text-slate-800 outline-none focus:border-leaf" />
                </div>
                <div class="pb-1 text-right sm:min-w-[84px]">
                    <span class="block text-[10px] text-slate-400">Subtotal</span>
                    <span class="subtotal-item text-xs font-bold text-pine">Rp 0</span>
                </div>
                <div class="pb-1">
                    <button type="button" title="Hapus baris"
                        class="btn-hapus-baris rounded-lg p-2 text-red-500 transition hover:bg-red-50 hover:text-red-600">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6" />
                        </svg>
                    </button>
                </div>
            `;

            // Ambil elemen di dalam baris yang baru dibuat
            const selectEl = row.querySelector('.pilih-sampah');
            const inputEl = row.querySelector('.input-berat');
            const hapusEl = row.querySelector('.btn-hapus-baris');

            // Hitung ulang otomatis saat jenis sampah diganti atau jumlah kg diketik
            selectEl.addEventListener('change', hitungSemua);
            inputEl.addEventListener('input', hitungSemua);

            // Aksi saat tombol hapus di baris diklik
            hapusEl.addEventListener('click', function () {
                if (daftarBaris.querySelectorAll('.baris-item').length > 1) {
                    // Jika baris lebih dari 1, hapus baris ini
                    row.remove();
                } else {
                    // Jika tinggal 1 baris terakhir, cukup kosongkan isinya
                    selectEl.value = '';
                    inputEl.value = '';
                }
                hitungSemua();
            });

            // Masukkan baris ke dalam wadah #daftar-baris
            daftarBaris.appendChild(row);
        }

        // Menghitung subtotal tiap baris, total keseluruhan, dan jumlah jenis sampah aktif
        function hitungSemua() {
            let total = 0;
            const jenisTerpilih = new Set(); // Set mencegah duplikat jika jenis sampah yang sama dipilih

            daftarBaris.querySelectorAll('.baris-item').forEach((row) => {
                const selectEl = row.querySelector('.pilih-sampah');
                const inputEl = row.querySelector('.input-berat');
                const subtotalEl = row.querySelector('.subtotal-item');

                // Ambil harga dari option terpilih dan pastikan berat tidak negatif
                const opt = selectEl.options[selectEl.selectedIndex];
                const harga = Number(opt?.dataset?.harga || 0);
                const berat = Math.max(0, Number(inputEl.value || 0));

                // Hitung subtotal baris lalu tampilkan
                const subtotal = Math.round(harga * berat);
                subtotalEl.textContent = formatRupiah(subtotal);

                // Tambahkan ke estimasi total
                total += subtotal;

                // Hitung sebagai jenis sampah terpilih jika jenis dipilih dan berat > 0
                if (selectEl.value && berat > 0) {
                    jenisTerpilih.add(selectEl.value);
                }
            });

            // Update tampilan estimasi total dan jumlah jenis sampah di kartu kanan
            totalEl.textContent = formatRupiah(total);
            infoJenisEl.textContent = `${jenisTerpilih.size} jenis sampah dipilih`;
        }

        // Tambah baris kosong baru saat tombol "+ Tambah Baris" diklik
        btnTambah.addEventListener('click', function () {
            buatBaris('', '');
            hitungSemua();
        });

        // Kembalikan ke 1 baris awal (sampah pertama, jumlah 1 kg) saat tombol "Reset" diklik
       // Kembalikan ke 1 baris kosong (0) saat tombol "Reset" diklik
        btnReset.addEventListener('click', function () {
            daftarBaris.innerHTML = '';
            buatBaris('', '');
            hitungSemua();
        });

        // Tampilkan 1 baris kosong (0) saat halaman kalkulator pertama kali dibuka
        buatBaris('', '');
        hitungSemua();  
    });
</script>
@endsection
