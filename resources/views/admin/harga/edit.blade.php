@extends('layouts.app')


@section('content')
<main class="mx-auto max-w-[960px] p-5 md:p-8">
    <h2 class="font-head text-3xl font-semibold text-forest">Ubah Harga Plastik PET</h2>
    <p class="mt-2 text-xs text-slate-500">Perbarui harga beli untuk setoran berikutnya.</p>

    <div class="mx-auto mt-6 max-w-[520px] rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
        <!-- Laravel: action="{{ route('admin.harga.update', $jenis) }}" lalu tambahkan @csrf dan @method('PUT') -->
        <form method="POST" action="{{ route('admin.harga.update', $jenis) }}" class="space-y-5">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="rounded-lg bg-red-100 p-3 text-xs text-red-700">
                    <ul class="list-disc pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="flex items-center justify-between rounded-lg bg-lime px-4 py-4">
                <span class="text-xs font-medium text-forest">Harga saat ini</span>
                <span class="font-head text-xl font-semibold text-forest"
                    >Rp {{ number_format($jenis->harga, 0, ',', '.') }}</span>
            </div>
            <div><label for="jenis" class="mb-1.5 block text-xs font-semibold text-forest">Jenis</label>
                <input id="jenis" name="jenis" type="text" min="0" step="1" inputmode="numeric"
                    value="{{ old('nama', $jenis->nama) }}" required data-awal="3500"
                    class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-forest outline-none placeholder:text-slate-400 focus:border-leaf focus:ring-2 focus:ring-leaf/30 font-semibold">
            </div>
            <div>
                <label for="satuan" class="mb-1.5 block text-xs font-semibold text-forest">Satuan</label>
                <select
                    id="satuan"
                    name="satuan"
                    class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-forest outline-none placeholder:text-slate-400 focus:border-leaf focus:ring-2 focus:ring-leaf/30"
                >
                    <option value="kg" @selected(old('satuan', $jenis->satuan) == 'kg')>kg</option>
                    <option value="pcs" @selected(old('satuan', $jenis->satuan) == 'pcs')>pcs</option>
                    <option value="liter" @selected(old('satuan', $jenis->satuan) == 'liter')>liter</option>
                </select>
            </div>
            <div><label for="harga" class="mb-1.5 block text-xs font-semibold text-forest">Harga baru</label>
                <input id="harga" name="harga" type="number" min="0" step="1" inputmode="numeric"
                    value="{{ old('nama', $jenis->harga) }}" required data-awal="3500"
                    class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-forest outline-none placeholder:text-slate-400 focus:border-leaf focus:ring-2 focus:ring-leaf/30 font-semibold">
            </div>
            <p class="rounded-lg bg-[#EEF0E6] px-4 py-3 text-xs text-forest">Harga baru tidak mengubah nilai setoran
                yang sudah tercatat.</p>
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{route('admin.harga.index')}}" class="px-3 py-2.5 text-xs font-semibold text-forest hover:underline">Batal</a>
                <button type="submit" id="simpan"
                    class="rounded-lg bg-forest px-5 py-3 text-xs font-semibold text-white transition hover:bg-forest-dark disabled:cursor-not-allowed disabled:opacity-50">Simpan
                    Harga</button>
            </div>
        </form>
    </div>
</main>
@endsection
