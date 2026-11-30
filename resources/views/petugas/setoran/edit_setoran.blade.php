@extends('layouts.app')

@section('title', 'Edit Setoran')
@section('breadcrumb', 'SampahPay / Edit Setoran')
@section('header_title', 'Edit Setoran')

@section('content')
  <h1 class="font-display text-[28px] font-semibold text-pine">Edit Setoran</h1>
  <p class="mt-1 text-sm text-gray-500">
    Perbarui data setoran <span class="font-semibold text-pine">{{ $setoran->kode_transaksi }}</span> dengan teliti.
  </p>

  @if (session('status'))
    <div class="mt-4 rounded-xl border border-emerald-200 bg-mint px-4 py-3 text-sm font-medium text-pine">
      {{ session('status') }}
    </div>
  @endif

  @if ($errors->any())
    <div class="mt-4 rounded-xl border border-red-200 bg-rose px-4 py-3 text-sm text-red-800">
      <ul class="list-disc pl-5 space-y-1">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('petugas.setoran.update', $setoran) }}" method="POST">
    @csrf
    @method('PUT')

    <!-- Langkah 1: Pilih Nasabah -->
    <section class="mt-8">
      <div class="flex gap-3">
        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-pine text-xs font-bold text-white">1</span>
        <div>
          <h3 class="text-sm font-semibold text-pine">Pilih Nasabah</h3>
          <p class="text-[13px] text-gray-500">Pilih nasabah dari daftar yang tersedia.</p>
        </div>
      </div>

      @php $selectedNasabahId = old('nasabah_id', $setoran->nasabah_id); @endphp

      <div class="mt-3 rounded-xl bg-white p-5 shadow-sm ring-1 ring-black/5">
        <select name="nasabah_id" required class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-leaf">
          <option value="">-- Pilih Nasabah --</option>
          @foreach ($nasabahs as $n)
            @php $kode = 'SP-' . str_pad($n->id, 4, '0', STR_PAD_LEFT); @endphp
            <option value="{{ $n->id }}" {{ (string) $selectedNasabahId === (string) $n->id ? 'selected' : '' }}>
              {{ $n->name }} ({{ $kode }}) — Saldo: Rp {{ number_format((int) ($n->saldo ?? 0), 0, ',', '.') }}
            </option>
          @endforeach
        </select>
      </div>
    </section>

    <!-- Langkah 2: Item Setoran -->
    <section class="mt-8">
      <div class="flex gap-3">
        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-pine text-xs font-bold text-white">2</span>
        <div>
          <h3 class="text-sm font-semibold text-pine">Item Setoran</h3>
          <p class="text-[13px] text-gray-500">Harga mengikuti daftar harga aktif saat ini.</p>
        </div>
      </div>

      <div class="mt-3 rounded-xl bg-white p-5 shadow-sm ring-1 ring-black/5">
        @php
          $defaultItems = $setoran->items->map(function ($item) {
              return [
                  'jenis_sampah_id' => $item->jenis_sampah_id,
                  'berat_kg' => (float) $item->berat_kg,
              ];
          })->values()->all();

          if (empty($defaultItems)) {
              $defaultItems = [['jenis_sampah_id' => '', 'berat_kg' => 0]];
          }

          $formItems = old('items', $defaultItems);
        @endphp

        <div id="daftar-item" class="space-y-4">
          @foreach ($formItems as $i => $formItem)
            @php
              $selectedSampahId = $formItem['jenis_sampah_id'] ?? '';
              $jumlahVal = $formItem['berat_kg'] ?? 0;
            @endphp
            <div class="item-row flex flex-wrap items-end justify-between gap-4 border-b border-black/5 pb-4">
              <div class="flex flex-wrap items-end gap-4">
                <div class="w-64">
                  <label class="mb-1.5 block text-[13px] font-semibold text-pine">Jenis sampah</label>
                  <select name="items[{{ $i }}][jenis_sampah_id]" class="input-jenis w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-leaf">
                    <option value="" data-harga="0" data-satuan="kg">-- Pilih Jenis Sampah --</option>
                    @foreach ($jenisSampahs as $s)
                      <option value="{{ $s->id }}"
                        data-harga="{{ (int) $s->harga }}"
                        data-satuan="{{ $s->satuan }}"
                        {{ (string) $selectedSampahId === (string) $s->id ? 'selected' : '' }}>
                        {{ $s->nama }} ({{ $s->satuan }})
                      </option>
                    @endforeach
                  </select>
                </div>

                <div class="w-40">
                  <label class="mb-1.5 block text-[13px] font-semibold text-pine">Jumlah</label>
                  <input type="number" name="items[{{ $i }}][berat_kg]" min="0" step="0.01"
                    value="{{ $jumlahVal }}"
                    class="input-jumlah w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm outline-none focus:border-leaf">
                </div>

                <div class="min-w-[125px] pb-1">
                  <p class="text-xs text-gray-400">Harga</p>
                  <p class="label-harga text-sm font-semibold text-gray-800">Rp 0</p>
                </div>

                <div class="min-w-[125px] pb-1">
                  <p class="text-xs text-gray-400">Subtotal</p>
                  <p class="label-subtotal text-sm font-semibold text-pine">Rp 0</p>
                </div>
              </div>

              <div class="pb-1">
                <button type="button" class="btn-hapus rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">
                  Hapus
                </button>
              </div>
            </div>
          @endforeach
        </div>

        <div class="mt-4">
          <button type="button" id="btn-tambah-item"
            class="inline-flex items-center gap-1.5 rounded-lg border border-leaf/40 bg-white px-4 py-2 text-xs font-semibold text-pine hover:bg-mint/40">
            + Tambah Item
          </button>
        </div>

        <div class="mt-5 flex items-center justify-between rounded-lg bg-lime px-5 py-4">
          <span class="text-sm font-medium text-gray-700">Subtotal keseluruhan item</span>
          <span id="subtotal-keseluruhan" class="font-display text-2xl font-bold text-pine">Rp 0</span>
        </div>
      </div>
    </section>

    <div class="mt-6 flex items-center justify-end gap-6">
      <a href="{{ route('petugas.setoran.index') }}" class="text-[13px] font-semibold text-pine">Batal</a>
      <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-pine px-5 py-3 text-sm font-semibold text-white">
        Simpan Perubahan
      </button>
    </div>
  </form>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const container = document.getElementById('daftar-item');
      const btnTambah = document.getElementById('btn-tambah-item');
      const totalEl = document.getElementById('subtotal-keseluruhan');
      let nextIndex = {{ count($formItems) }};

      const formatRupiah = (angka) => 'Rp ' + Math.round(angka || 0).toLocaleString('id-ID');

      const opsiSampah = `
        <option value="" data-harga="0" data-satuan="kg">-- Pilih Jenis Sampah --</option>
        @foreach ($jenisSampahs as $s)
          <option value="{{ $s->id }}" data-harga="{{ (int) $s->harga }}" data-satuan="{{ e($s->satuan) }}">{{ e($s->nama) }} ({{ e($s->satuan) }})</option>
        @endforeach
      `;

      function hitungSemua() {
        let totalKeseluruhan = 0;

        container.querySelectorAll('.item-row').forEach((row) => {
          const select = row.querySelector('.input-jenis');
          const inputJumlah = row.querySelector('.input-jumlah');
          const labelHarga = row.querySelector('.label-harga');
          const labelSubtotal = row.querySelector('.label-subtotal');

          const opt = select.options[select.selectedIndex];
          const harga = parseFloat(opt?.dataset?.harga || 0);
          const satuan = opt?.dataset?.satuan || 'kg';
          const jumlah = parseFloat(inputJumlah.value || 0);

          const subtotal = (select.value && jumlah > 0) ? Math.round(harga * jumlah) : 0;
          totalKeseluruhan += subtotal;

          labelHarga.textContent = select.value ? `${formatRupiah(harga)}/${satuan}` : 'Rp 0';
          labelSubtotal.textContent = formatRupiah(subtotal);
        });

        totalEl.textContent = formatRupiah(totalKeseluruhan);
      }

      container.addEventListener('change', hitungSemua);
      container.addEventListener('input', hitungSemua);

      container.addEventListener('click', function (e) {
        const btnHapus = e.target.closest('.btn-hapus');
        if (!btnHapus) return;

        const rows = container.querySelectorAll('.item-row');
        if (rows.length > 1) {
          btnHapus.closest('.item-row').remove();
        } else {
          rows[0].querySelector('.input-jenis').value = '';
          rows[0].querySelector('.input-jumlah').value = 0;
        }
        hitungSemua();
      });

      btnTambah.addEventListener('click', function () {
        const idx = nextIndex++;
        const row = document.createElement('div');
        row.className = 'item-row flex flex-wrap items-end justify-between gap-4 border-b border-black/5 pb-4';
        row.innerHTML = `
          <div class="flex flex-wrap items-end gap-4">
            <div class="w-64">
              <label class="mb-1.5 block text-[13px] font-semibold text-pine">Jenis sampah</label>
              <select name="items[${idx}][jenis_sampah_id]" class="input-jenis w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-leaf">
                ${opsiSampah}
              </select>
            </div>
            <div class="w-40">
              <label class="mb-1.5 block text-[13px] font-semibold text-pine">Jumlah</label>
              <input type="number" name="items[${idx}][berat_kg]" min="0" step="0.01" value="0" class="input-jumlah w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm outline-none focus:border-leaf">
            </div>
            <div class="min-w-[125px] pb-1">
              <p class="text-xs text-gray-400">Harga</p>
              <p class="label-harga text-sm font-semibold text-gray-800">Rp 0</p>
            </div>
            <div class="min-w-[125px] pb-1">
              <p class="text-xs text-gray-400">Subtotal</p>
              <p class="label-subtotal text-sm font-semibold text-pine">Rp 0</p>
            </div>
          </div>
          <div class="pb-1">
            <button type="button" class="btn-hapus rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">
              Hapus
            </button>
          </div>
        `;
        container.appendChild(row);
        hitungSemua();
      });

      hitungSemua();
    });
  </script>
@endsection