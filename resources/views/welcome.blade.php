<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>sampahPay – Bank Sampah Digital</title>

    <!-- Favicon (SVG daun hijau/lime) -->
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='16' fill='%23EAF1A0'/%3E%3Cpath d='M9.5 21.5c0-6.5 4.5-10.5 12-10.5 0 7.5-4 12-10.5 12-.6 0-1.1-.1-1.5-.2' fill='none' stroke='%232F5629' stroke-width='2' stroke-linecap='round'/%3E%3Cpath d='M9.5 22.5 16 16' stroke='%232F5629' stroke-width='2' stroke-linecap='round'/%3E%3C/svg%3E" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600&family=Outfit:wght@500;600;700&display=swap"
        rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: {
                            DEFAULT: '#2F5629',
                            dark: '#244420'
                        },
                        lime: {
                            DEFAULT: '#EAF1A0',
                            soft: '#EEF3A8'
                        },
                        leaf: '#3B8A4F',
                        paper: '#F7F6F0',
                        stone: '#EAE7DD',
                    },
                    fontFamily: {
                        display: ['"Bebas Neue"', 'Impact', 'sans-serif'],
                        head: ['Outfit', 'system-ui', 'sans-serif'],
                        body: ['Inter', 'system-ui', 'sans-serif'],
                    },
                },
            },
        }
    </script>

    <style>
        @keyframes pageFadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes heroUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes heroBgZoom {
            from {
                transform: scale(1.06);
            }
            to {
                transform: scale(1);
            }
        }

        .page-enter {
            animation: pageFadeIn 520ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .hero-stagger {
            opacity: 0;
            animation: heroUp 750ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
            animation-delay: var(--hero-delay, 0ms);
        }

        .hero-bg-anim {
            animation: heroBgZoom 1.4s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .about-panel {
            opacity: 0;
            transform: translateX(-22px);
            transition: opacity 750ms cubic-bezier(0.22, 1, 0.36, 1),
                        transform 750ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .about-panel.is-visible {
            opacity: 1;
            transform: translateX(0);
        }

        .about-photo-wrap img {
            opacity: 0;
            transform: scale(1.06) translateX(16px);
            transition: opacity 900ms cubic-bezier(0.22, 1, 0.36, 1),
                        transform 950ms cubic-bezier(0.22, 1, 0.36, 1);
            transition-delay: 140ms;
        }

        .about-photo-wrap.is-visible img {
            opacity: 1;
            transform: scale(1) translateX(0);
        }

        .about-photo-wrap.is-visible:hover img {
            transform: scale(1.03);
        }

        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 700ms cubic-bezier(0.22, 1, 0.36, 1),
                        transform 700ms cubic-bezier(0.22, 1, 0.36, 1);
            transition-delay: var(--delay, 0ms);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        #route-veil {
            opacity: 0;
            pointer-events: none;
            transition: opacity 220ms ease;
        }

        #route-veil.is-leaving {
            opacity: 1;
            pointer-events: auto;
        }

        @media (prefers-reduced-motion: reduce) {
            .page-enter,
            .hero-stagger,
            .hero-bg-anim,
            .about-panel,
            .about-photo-wrap img,
            .reveal,
            #route-veil {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body class="overflow-x-clip font-body text-slate-600 bg-paper antialiased selection:bg-lime selection:text-forest">

    <!-- Transisi halus saat pindah rute -->
    <div id="route-veil" class="fixed inset-0 z-[60] bg-forest-dark/40 backdrop-blur-[2px]"></div>

    <!-- Ikon SVG yang dipakai ulang -->
    <svg width="0" height="0" class="absolute" aria-hidden="true">
        <defs>
            <symbol id="i-recycle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                stroke-linecap="round" stroke-linejoin="round">
                <path
                    d="M7 19H4.8a1.8 1.8 0 0 1-1.6-2.6L5 13.5M11 19h6.2a1.8 1.8 0 0 0 1.6-2.6M14 16l-3 3 3 3M8.3 8.4 6.5 5.5a1.8 1.8 0 0 1 3.1-.1L11 7.5M10 7.5l1.2-3.2 3.2 1.2M17.5 10.2 20 14.5M18.6 10.2l-3.4.7.6-3.4" />
            </symbol>
            <symbol id="i-sprout" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                stroke-linecap="round" stroke-linejoin="round">
                <path
                    d="M7 20h10M10 20c5.5-2.5.8-6.4 3-10M9.5 9.4c1.1.9 1.8 2.2 1.9 3.6a6 6 0 0 0-.1-1.1c-.9-1.8-2.5-3-4.6-3.2a3 3 0 0 0 2.8.7ZM14.1 6a3.5 3.5 0 0 0-2.9 1.9M14.1 6a4.5 4.5 0 0 1 3.9 2.6M14.1 6c1.8.1 3.2 1.2 3.7 3" />
            </symbol>
            <symbol id="i-scale" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3v18M6 21h12M5 6l-3 7a3.5 3.5 0 0 0 6 0L5 6Zm14 0-3 7a3.5 3.5 0 0 0 6 0l-3-7ZM5 6h14" />
            </symbol>
            <symbol id="i-wallet" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="16" rx="2.5" />
                <path d="M3 9h18M8 13h8" />
            </symbol>
            <symbol id="i-pin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z" />
                <circle cx="12" cy="9.5" r="2.5" />
            </symbol>
            <symbol id="i-mail" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="14" rx="2.5" />
                <path d="m3.5 7 8.5 6 8.5-6" />
            </symbol>
            <symbol id="i-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14M13 6l6 6-6 6" />
            </symbol>
            <symbol id="i-logo" viewBox="0 0 32 32">
                <circle cx="16" cy="16" r="16" fill="#EAF1A0" />
                <path d="M9.5 21.5c0-6.5 4.5-10.5 12-10.5 0 7.5-4 12-10.5 12-.6 0-1.100-.1-1.500-.2" fill="none"
                    stroke="#2F5629" stroke-width="1.8" stroke-linecap="round" />
                <path d="M9.500 22.500 16 16" stroke="#2F5629" stroke-width="1.8" stroke-linecap="round" />
            </symbol>
        </defs>
    </svg>

    <!-- ===== NAVBAR ===== -->
    <header class="bg-forest sticky top-0 z-50 border-b border-white/10">
        <nav class="mx-auto flex h-[52px] max-w-[1440px] items-center justify-between px-4 sm:px-7">
            <a href="#beranda" class="flex items-center gap-2 font-head text-[20px] font-bold text-white sm:gap-2.5 sm:text-[22px]">
                <svg class="h-[24px] w-[24px] shrink-0 sm:h-[26px] sm:w-[26px]">
                    <use href="#i-logo" /></svg>
                sampahPay
            </a>
            <div class="flex items-center gap-3 text-sm font-semibold text-white sm:gap-5">
                <a href="#beranda" class="hidden transition-colors duration-200 hover:text-lime sm:inline">Beranda</a>
                <a href="#tentang" class="hidden transition-colors duration-200 hover:text-lime sm:inline">Tentang</a>
                <a href="#aluran" class="hidden transition-colors duration-200 hover:text-lime sm:inline">Alur</a>
                <a href="#kontak" class="hidden transition-colors duration-200 hover:text-lime sm:inline">Kontak</a>
                @guest
                <a href="{{ route('login') }}" data-route-link
                    class="rounded-full bg-lime px-4 py-1.5 text-xs text-forest transition-all duration-200 hover:-translate-y-0.5 hover:bg-white sm:px-5 sm:py-2 sm:text-sm">Login</a>
                @endguest

                @auth
                <a href="{{ match(auth()->user()->role) {
                'admin'   => route('admin.dashboard'),
                'petugas' => route('petugas.dashboard'),
                default   => route('nasabah.dashboard'),
            } }}" data-route-link class="rounded-full bg-lime px-4 py-1.5 text-xs text-forest transition-all duration-200 hover:-translate-y-0.5 hover:bg-white sm:px-5 sm:py-2 sm:text-sm">Beranda</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="page-enter">
        <!-- ===== HERO ===== -->
        <section id="beranda"
            class="relative isolate flex min-h-[400px] items-center justify-center overflow-hidden bg-forest-dark px-4 py-16 text-center sm:px-6 md:min-h-[560px] md:py-20">
            <img src="{{ asset('images/hero.png') }}" alt=""
                class="hero-bg-anim absolute inset-0 -z-20 h-full w-full object-cover"
                onerror="this.remove()" />
            <div class="absolute inset-0 -z-10 bg-forest-dark/75"></div>

            <div class="mx-auto max-w-[900px]">
                <p class="hero-stagger text-[10px] font-semibold uppercase tracking-[0.25em] text-white sm:text-[11px]"
                    style="--hero-delay: 80ms">Bank sampah digital</p>
                <h1 class="hero-stagger mt-4 font-display text-4xl uppercase leading-[1.05] tracking-wide text-white sm:mt-5 sm:text-5xl md:text-[64px]"
                    style="--hero-delay: 180ms">
                    Langkah kecil untuk bumi yang lebih bersih
                </h1>
                <div class="hero-stagger mx-auto mt-4 h-0.5 w-14 bg-lime sm:mt-5"
                    style="--hero-delay: 280ms"></div>
                <p class="hero-stagger mx-auto mt-5 max-w-[600px] text-xs leading-6 text-white/90 sm:mt-6 sm:text-sm sm:leading-7"
                    style="--hero-delay: 360ms">
                    Sampah yang terpilah dengan baik adalah awal dari ekosistem yang sehat. Melalui platform sampahPay,
                    setiap kilogram sampah yang Anda setorkan akan didaur ulang secara bertanggung jawab sekaligus
                    memberikan nilai ekonomi langsung ke dompet Anda.
                </p>
                <div class="hero-stagger mt-6 flex flex-wrap justify-center gap-3 sm:mt-7"
                    style="--hero-delay: 460ms">
                    <a href="#tentang"
                        class="group inline-flex items-center gap-2 rounded-full bg-lime px-5 py-2.5 text-xs font-semibold text-forest transition-all duration-200 hover:-translate-y-0.5 hover:bg-white sm:px-6 sm:text-sm">
                        Pelajari selengkapnya <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1">
                            <use href="#i-arrow" /></svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- ===== TENTANG KITA ===== -->
        <section id="tentang" class="grid overflow-hidden bg-forest md:grid-cols-2">
            <div class="about-panel reveal flex flex-col justify-center px-5 py-12 sm:px-7 sm:py-14 md:px-12 md:py-16">
                <p class="text-[10px] font-semibold uppercase tracking-[0.25em] text-lime">Mengenal kami</p>
                <h2 class="mt-2.5 font-display text-4xl uppercase tracking-wide text-white sm:mt-3 sm:text-5xl">Tentang kita</h2>
                <div class="mt-5 max-w-[560px] space-y-3.5 text-xs leading-[1.8] text-white/90 sm:mt-6 sm:space-y-4 sm:text-sm sm:leading-[1.85]">
                    <p>Sampah yang terpilah dengan baik adalah awal dari ekosistem yang sehat. Melalui platform
                        sampahPay, setiap kilogram sampah yang Anda setorkan akan didaur ulang secara bertanggung jawab
                        sekaligus memberikan nilai ekonomi langsung ke dompet Anda.</p>
                    <p>Kami menghubungkan warga, petugas, dan pengelola bank sampah dalam satu platform sehingga setiap
                        setoran tercatat rapi, saldo bertambah otomatis, dan penarikan menjadi lebih mudah.</p>
                </div>
            </div>
            <div class="about-photo-wrap reveal min-h-[240px] overflow-hidden bg-forest-dark sm:min-h-[280px]">
                <img src="{{ asset('images/about.png') }}" alt="Sampah plastik di dalam laut"
                    class="h-full w-full object-cover"
                    onerror="this.remove()" />
            </div>
        </section>

        <!-- ===== ALUR SINGKAT ===== -->
        <section id="aluran" class="mx-auto max-w-[1040px] px-4 pt-14 pb-6 sm:px-6 sm:pt-20 sm:pb-8">
            <div class="reveal max-w-xl">
                <p class="text-[10px] font-semibold uppercase tracking-[0.25em] text-leaf">Alur harian</p>
                <h2 class="mt-2 font-head text-2xl font-semibold tracking-tight text-forest sm:text-4xl">
                    Dari rumah sampai ke buku tabungan
                </h2>
                <p class="mt-2.5 text-xs leading-relaxed text-slate-500 sm:mt-3 sm:text-sm">
                    Tidak perlu proses yang berbelit—cukup pilah di rumah, bawa ke titik layanan, dan cek catatannya kapan saja.
                </p>
            </div>

            <div class="mt-8 divide-y divide-stone border-y border-stone sm:mt-10">
                <div class="reveal grid gap-1.5 py-5 sm:grid-cols-12 sm:items-baseline sm:gap-3 sm:py-6" style="--delay: 0ms">
                    <span class="font-mono text-[11px] font-semibold text-leaf sm:col-span-2 sm:text-xs">01 / PILAH</span>
                    <h3 class="font-head text-sm font-semibold text-forest sm:col-span-4 sm:text-base">Pisahkan jenis sampah</h3>
                    <p class="text-xs leading-relaxed text-slate-500 sm:col-span-6 sm:text-sm">
                        Kumpulkan plastik bersih, kardus, kertas, logam, atau jelantah dalam wadah terpisah agar mudah ditimbang.
                    </p>
                </div>

                <div class="reveal grid gap-1.5 py-5 sm:grid-cols-12 sm:items-baseline sm:gap-3 sm:py-6" style="--delay: 70ms">
                    <span class="font-mono text-[11px] font-semibold text-leaf sm:col-span-2 sm:text-xs">02 / SETOR</span>
                    <h3 class="font-head text-sm font-semibold text-forest sm:col-span-4 sm:text-base">Timbang bersama petugas</h3>
                    <p class="text-xs leading-relaxed text-slate-500 sm:col-span-6 sm:text-sm">
                        Petugas menimbang tiap jenis sampah dan langsung menginput rinciannya ke sistem bank sampah.
                    </p>
                </div>

                <div class="reveal grid gap-1.5 py-5 sm:grid-cols-12 sm:items-baseline sm:gap-3 sm:py-6" style="--delay: 140ms">
                    <span class="font-mono text-[11px] font-semibold text-leaf sm:col-span-2 sm:text-xs">03 / SALDO</span>
                    <h3 class="font-head text-sm font-semibold text-forest sm:col-span-4 sm:text-base">Masuk & muncul notifikasi</h3>
                    <p class="text-xs leading-relaxed text-slate-500 sm:col-span-6 sm:text-sm">
                        Saldo tabungan bertambah begitu setoran tersimpan, lengkap dengan pemberitahuan dan rincian itemnya.
                    </p>
                </div>

                <div class="reveal grid gap-1.5 py-5 sm:grid-cols-12 sm:items-baseline sm:gap-3 sm:py-6" style="--delay: 210ms">
                    <span class="font-mono text-[11px] font-semibold text-leaf sm:col-span-2 sm:text-xs">04 / CAIRKAN</span>
                    <h3 class="font-head text-sm font-semibold text-forest sm:col-span-4 sm:text-base">Ajukan penarikan saldo</h3>
                    <p class="text-xs leading-relaxed text-slate-500 sm:col-span-6 sm:text-sm">
                        Tentukan nominal dan rekening/metode pencairan, lalu pantau status persetujuannya hingga selesai.
                    </p>
                </div>
            </div>
        </section>

        <!-- ===== CATATAN LAYANAN ===== -->
        <section class="mx-auto mt-10 max-w-[1040px] px-4 sm:mt-12 sm:px-6">
            <div class="reveal grid gap-6 rounded-3xl bg-forest p-6 text-white sm:gap-8 sm:p-10 md:grid-cols-12 md:items-center">
                <div class="md:col-span-7">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.25em] text-lime">Catatan penggunaan</p>
                    <h2 class="mt-2 font-head text-xl font-semibold leading-snug sm:text-3xl">
                        Setiap timbangan punya jejak yang jelas untuk warga maupun petugas.
                    </h2>
                    <p class="mt-3 text-xs leading-relaxed text-white/80 sm:text-sm">
                        Nasabah bisa membuka kembali rincian tiap setoran dan penarikan di Buku Tabungan, sementara petugas mengelola input setoran dan verifikasi pencairan dari satu tempat.
                    </p>
                </div>

                <div class="space-y-4 border-t border-white/15 pt-5 text-xs text-white/85 md:col-span-5 md:border-t-0 md:border-l md:pt-0 md:pl-8">
                    <div>
                        <p class="font-semibold text-lime">Riwayat Transparan</p>
                        <p class="mt-0.5 text-white/75">Cek tanggal, berat/satuan, dan subtotal kapan pun diperlukan.</p>
                    </div>
                    <div>
                        <p class="font-semibold text-lime">Status Penarikan Terpantau</p>
                        <p class="mt-0.5 text-white/75">Tahu jelas mana yang masih menunggu, disetujui, atau ditolak.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== CTA ===== -->
        <section class="mx-auto mt-12 max-w-[1040px] px-4 sm:mt-14 sm:px-6">
            <div class="reveal flex flex-wrap items-center justify-between gap-5 rounded-3xl bg-lime px-6 py-8 sm:gap-6 sm:px-8 sm:py-9 md:px-12">
                <div class="max-w-lg">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.25em] text-leaf">Mulai sekarang</p>
                    <h2 class="mt-2 font-head text-2xl font-semibold text-forest sm:text-3xl md:text-4xl">Mulai langkah kecilmu hari
                        ini</h2>
                    <p class="mt-2 text-xs text-forest/80 sm:mt-2.5 sm:text-sm">Pilah sampahmu, setor, dan nikmati manfaatnya.</p>
                </div>
                <div class="flex w-full flex-col gap-2.5 sm:w-auto sm:flex-row sm:flex-wrap sm:gap-3">
                    <a href="{{ route('register') }}" data-route-link
                        class="w-full rounded-xl bg-forest px-5 py-3 text-center text-[13px] font-semibold text-white transition-all duration-200 hover:-translate-y-0.5 hover:bg-forest-dark sm:w-auto">Daftar
                        Sekarang</a>
                    <a href="{{ route('login') }}" data-route-link
                        class="w-full rounded-xl border border-forest/40 px-5 py-3 text-center text-[13px] font-semibold text-forest transition-colors duration-200 hover:bg-white/60 sm:w-auto">Login</a>
                </div>
            </div>
        </section>

        <!-- ===== KONTAK ===== -->
        <section id="kontak" class="mx-auto max-w-[1040px] px-4 py-14 sm:px-6 sm:py-20">
            <div class="reveal max-w-xl">
                <p class="text-[10px] font-semibold uppercase tracking-[0.25em] text-leaf">Hubungi kami</p>
                <h2 class="mt-2.5 font-head text-3xl font-semibold text-forest sm:mt-3 sm:text-4xl">Mari berbincang</h2>
                <p class="mt-3 text-xs leading-6 text-slate-500 sm:mt-4 sm:text-sm sm:leading-7">Punya pertanyaan tentang layanan sampahPay?
                    Tim kami siap membantu.</p>
                <ul class="mt-6 space-y-3.5 text-xs text-slate-600 sm:mt-8 sm:space-y-4 sm:text-sm">
                    <li class="flex items-center gap-3.5 sm:gap-4"><svg class="h-5 w-5 shrink-0 text-leaf">
                            <use href="#i-pin" /></svg><span>Jl. Melati No. 12</span></li>
                    <li class="flex items-center gap-3.5 sm:gap-4"><svg class="h-5 w-5 shrink-0 text-leaf">
                            <use href="#i-mail" /></svg><span>halo@sampahpay.id</span></li>
                    <li class="flex items-center gap-3.5 sm:gap-4"><svg class="h-5 w-5 shrink-0 text-leaf">
                            <use href="#i-wallet" /></svg><span>0812-3456-7890</span></li>
                    <li class="flex items-center gap-3.5 sm:gap-4"><svg class="h-5 w-5 shrink-0 text-leaf">
                            <use href="#i-scale" /></svg><span>Senin–Sabtu, 08.00–16.00</span></li>
                </ul>
            </div>
        </section>
    </main>

    <!-- ===== FOOTER ===== -->
    <footer class="bg-forest border-t border-white/10">
        <div class="mx-auto flex max-w-[1440px] flex-col items-start justify-between gap-5 px-4 py-8 text-white sm:flex-row sm:flex-wrap sm:items-center sm:gap-4 sm:px-7 sm:py-9">
            <div class="flex flex-col gap-4 sm:flex-row sm:flex-wrap sm:items-center sm:gap-x-10 sm:gap-y-3">
                <a href="#beranda" class="flex items-center gap-2.5 font-head text-[22px] font-bold">
                    <svg class="h-[26px] w-[26px]">
                        <use href="#i-logo" /></svg>
                    sampahPay
                </a>
                <nav class="flex flex-wrap gap-x-5 gap-y-2 text-xs sm:gap-6 sm:text-sm">
                    <a href="#beranda" class="transition-colors hover:text-lime">Beranda</a>
                    <a href="#tentang" class="transition-colors hover:text-lime">Tentang</a>
                    <a href="#aluran" class="transition-colors hover:text-lime">Alur</a>
                    <a href="#kontak" class="transition-colors hover:text-lime">Kontak</a>
                    <a href="{{ route('login') }}" data-route-link class="transition-colors hover:text-lime">Login</a>
                </nav>
            </div>
            <p class="text-[11px] text-white/80 sm:text-xs">© 2026 sampahPay. Untuk bumi yang lebih baik.</p>
        </div>
    </footer>

    <script>
        (function () {
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const elements = document.querySelectorAll('.reveal');

            if (prefersReduced || !('IntersectionObserver' in window)) {
                elements.forEach((el) => el.classList.add('is-visible'));
            } else {
                const observer = new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                observer.unobserve(entry.target);
                            }
                        });
                    },
                    { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
                );

                elements.forEach((el) => observer.observe(el));
            }

            const veil = document.getElementById('route-veil');
            if (veil && !prefersReduced) {
                document.querySelectorAll('a[data-route-link]').forEach((link) => {
                    link.addEventListener('click', (e) => {
                        const href = link.getAttribute('href');
                        if (!href || href.startsWith('#') || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
                            return;
                        }
                        veil.classList.add('is-leaving');
                    });
                });

                window.addEventListener('pageshow', () => {
                    veil.classList.remove('is-leaving');
                });
            }
        })();
    </script>

</body>

</html>