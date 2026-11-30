<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Akses Dibatasi — SampahPay</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            pine: '#14452F',
            leaf: '#2E7D32',
            mint: '#E8F5E9',
            lime: '#F4F9E9',
            sand: '#F7F8F5',
          }
        }
      }
    }
  </script>
</head>
<body class="min-h-screen bg-sand flex items-center justify-center p-4 antialiased">
  <div class="w-full max-w-md rounded-2xl bg-white p-7 shadow-sm ring-1 ring-black/10">
    <!-- Brand Header -->
    <div class="flex items-center justify-between border-b border-black/5 pb-4">
      <div class="flex items-center gap-2.5">
        <span class="grid h-9 w-9 place-items-center rounded-xl bg-pine text-sm font-bold text-white">
          SP
        </span>
        <div>
          <p class="text-sm font-bold text-pine leading-none">sampahPay</p>
          <p class="mt-1 text-[11px] text-gray-500">Sistem Bank Sampah</p>
        </div>
      </div>

      <span class="rounded-full bg-red-50 px-3 py-1 text-[11px] font-semibold text-red-700 ring-1 ring-red-200">
        Akun Nonaktif
      </span>
    </div>

    <!-- Icon + Message -->
    <div class="mt-6 text-center">
      <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-red-600 ring-1 ring-red-100">
        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
          stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10" />
          <line x1="4.93" y1="4.93" x2="19.07" y2="19.07" />
        </svg>
      </div>

      <h1 class="mt-4 text-xl font-bold text-pine">Akses Dibatasi</h1>
      <p class="mt-2 text-sm leading-relaxed text-gray-600">
        Akun Anda sedang dinonaktifkan oleh admin sehingga belum dapat digunakan untuk mengakses sistem saat ini.
      </p>

      <div class="mt-4 rounded-xl bg-lime p-3.5 text-left text-xs text-gray-700 ring-1 ring-black/5">
        <p class="font-semibold text-pine">Apa yang harus dilakukan?</p>
        <p class="mt-1 text-gray-600">
          Silakan hubungi admin bank sampah untuk memverifikasi dan mengaktifkan kembali akun Anda.
        </p>
      </div>

      <div class="mt-6 flex flex-col gap-2.5">
        <a href="{{ route('login') }}"
          class="inline-flex w-full items-center justify-center rounded-xl bg-pine px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-leaf">
          Kembali ke Halaman Login
        </a>
      </div>
    </div>
  </div>
</body>
</html>