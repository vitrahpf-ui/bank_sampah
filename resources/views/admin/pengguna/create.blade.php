@extends('layouts.app')

@section('content')
<main class="mx-auto max-w-[960px] p-5 md:p-8">
  <h2 class="font-head text-3xl font-semibold text-forest">Tambah Petugas</h2>
  <p class="mt-2 text-xs text-slate-500">Buat akun baru untuk petugas bank sampah.</p>

  <div class="mx-auto mt-6 max-w-[520px] rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
    <form method="POST" action="{{ route('admin.petugas.store') }}" class="space-y-5">
      @csrf

      @if ($errors->any())
        <div class="rounded-lg bg-red-100 p-3 text-xs text-red-700">
          <ul class="list-disc pl-4">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div>
        <label for="nama" class="mb-1.5 block text-xs font-semibold text-forest">Nama lengkap</label>
        <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required
               class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-forest outline-none placeholder:text-slate-400 focus:border-leaf focus:ring-2 focus:ring-leaf/30"
               autocomplete="name">
      </div>

      <div>
        <label for="email" class="mb-1.5 block text-xs font-semibold text-forest">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required
               class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-forest outline-none placeholder:text-slate-400 focus:border-leaf focus:ring-2 focus:ring-leaf/30"
               autocomplete="email">
      </div>

      <div>
        <label for="hp" class="mb-1.5 block text-xs font-semibold text-forest">Nomor HP</label>
        <input id="hp" name="hp" type="tel" value="{{ old('hp') }}" required
               class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-forest outline-none placeholder:text-slate-400 focus:border-leaf focus:ring-2 focus:ring-leaf/30"
               inputmode="tel" autocomplete="tel">
      </div>

      <div>
        <label for="password" class="mb-1.5 block text-xs font-semibold text-forest">Password sementara</label>
        <input id="password" name="password" type="password" required
               class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-forest outline-none placeholder:text-slate-400 focus:border-leaf focus:ring-2 focus:ring-leaf/30"
               minlength="8" autocomplete="new-password">
      </div>

      <div class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ route('admin.pengguna', ['tab' => 'petugas']) }}"
           class="px-3 py-2.5 text-xs font-semibold text-forest hover:underline">Batal</a>
        <button type="submit"
                class="rounded-lg bg-forest px-5 py-3 text-xs font-semibold text-white transition hover:bg-forest-dark disabled:cursor-not-allowed disabled:opacity-50">
          Simpan Petugas
        </button>
      </div>
    </form>
  </div>
</main>
@endsection