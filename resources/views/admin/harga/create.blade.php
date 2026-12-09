@extends('layouts.app')


@section('content')
<main class="mx-auto max-w-[960px] p-5 md:p-8">
    <h2 class="font-head text-3xl font-semibold text-forest">Tambah Jenis Sampah</h2>
    <p class="mt-2 text-xs text-slate-500">Masukkan jenis, satuan, dan harga beli sampah baru.</p>

    <div class="mx-auto mt-6 max-w-[520px] rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
        <!-- Laravel: action="{{ route('admin.harga.store') }}" lalu tambahkan @csrf -->
        <form method="POST" action="{{ route('admin.harga.store') }}" class="space-y-5">
            @csrf
            <div><label for="nama" class="mb-1.5 block text-xs font-semibold text-forest">Nama jenis</label><input
                    id="nama" name="nama" type="text" required
                    class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-forest outline-none placeholder:text-slate-400 focus:border-leaf focus:ring-2 focus:ring-leaf/30"
                    autocomplete="off"></div>
            <div>
                <label for="satuan" class="mb-1.5 block text-xs font-semibold text-forest">Satuan</label>
                <select id="satuan" name="satuan"
                    class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-forest outline-none placeholder:text-slate-400 focus:border-leaf focus:ring-2 focus:ring-leaf/30">
                    <option value="kg">kg</option>
                    <option value="pcs">pcs</option>
                    <option value="liter">liter</option>
                </select>
            </div>
            <div><label for="harga" class="mb-1.5 block text-xs font-semibold text-forest">Harga per
                    satuan</label><input id="harga" name="harga" type="number" required
                    class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-forest outline-none placeholder:text-slate-400 focus:border-leaf focus:ring-2 focus:ring-leaf/30"
                    min="0" step="1" inputmode="numeric"></div>
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.harga.index') }}" class="px-3 py-2.5 text-xs font-semibold text-forest hover:underline">Batal</a>
                <button type="submit"
                    class="rounded-lg bg-forest px-5 py-3 text-xs font-semibold text-white transition hover:bg-forest-dark disabled:cursor-not-allowed disabled:opacity-50">Simpan
                    Jenis Sampah</button>
            </div>
        </form>
    </div>
</main>
@endsection
