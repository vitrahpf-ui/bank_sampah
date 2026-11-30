@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('breadcrumb', 'sampahPay / Admin')
@section('header_title', 'Dashboard')

@section('content')
  @php
    $stats = $chartData['stats'] ?? [];
    $curKg = (float) ($stats['sampahBulanIniKg'] ?? 0);

    $nilaiBulanIni = (int) ($stats['nilaiBulanIni'] ?? 0);
    $jumlahTrx = (int) ($stats['jumlahTrxBulanIni'] ?? 0);
    $nasabahAktif = (int) ($stats['nasabahAktif'] ?? 0);
    $petugasAktif = (int) ($stats['petugasAktif'] ?? 0);
    $penarikanPending = (int) ($stats['penarikanPending'] ?? 0);

    $byJenis = $chartData['byJenis'] ?? [];
    $topName = '-';
    $topTotal = 0.0;
    $curPcs = 0.0;
    $curLiter = 0.0;

    foreach ($byJenis as $namaJenis => $info) {
        $unitLower = strtolower(trim((string) ($info['unit'] ?? '')));
        $series = $info['v'] ?? [];
        $valBulanIni = (float) ($series[5] ?? 0);

        if ($unitLower === 'kg') {
            $totalJenis = array_sum(array_map('floatval', $series));
            if ($totalJenis > $topTotal) {
                $topTotal = $totalJenis;
                $topName = $namaJenis;
            }
        } elseif ($unitLower === 'pcs') {
            $curPcs += $valBulanIni;
        } elseif ($unitLower === 'liter') {
            $curLiter += $valBulanIni;
        }
    }

    $jam = (int) now()->format('H');
    $sapaanWaktu = $jam < 11 ? 'pagi' : ($jam < 15 ? 'siang' : ($jam < 18 ? 'sore' : 'malam'));
    $namaUser = auth()->user()->name ?? 'Pengguna';

    $fmtNum = fn ($v) => rtrim(rtrim(number_format((float) $v, 1, ',', '.'), '0'), ',') ?: '0';
    $fmtRp = fn ($v) => ((int) $v < 0 ? '-' : '') . 'Rp ' . number_format(abs((int) $v), 0, ',', '.');
  @endphp

  <style>
    .bar {
      transition: height .7s cubic-bezier(.2, .8, .2, 1);
    }

    @media (prefers-reduced-motion: reduce) {
      .bar {
        transition: none;
      }
    }

    @keyframes donutSpin {
      from {
        transform: rotate(-150deg);
        opacity: .75;
      }
      to {
        transform: rotate(-90deg);
        opacity: 1;
      }
    }

    .donut-spin {
      transform-origin: 21px 21px;
      animation: donutSpin .7s cubic-bezier(.2, .8, .2, 1) both;
    }

    @media (prefers-reduced-motion: reduce) {
      .donut-spin {
        animation: none;
        transform: rotate(-90deg);
      }
    }
  </style>

  <div class="mx-auto max-w-[1200px] space-y-6">
    <!-- Sapaan -->
    <section class="flex flex-wrap items-end justify-between gap-4">
      <div >
        <p class="text-sm text-slate-500">{{ now()->translatedFormat('l, j F Y') }}</p>
        <h2 class="mt-1 font-head text-2xl font-semibold text-[#2F5629] md:text-3xl">
          Selamat {{ $sapaanWaktu }}, {{ $namaUser }}
        </h2>
        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-600 bg-[#E9F29C] rounded-2xl p-2">
          @if ($topTotal > 0)
            Bulan ini terkumpul {{ $fmtNum($curKg) }} kg sampah. Jenis terbanyak sepanjang periode: {{ $topName }}, dengan {{ $fmtNum($topTotal) }} kg.
          @else
            Bulan ini terkumpul {{ $fmtNum($curKg) }} kg sampah. Belum ada catatan setoran pada periode ini.
          @endif
        </p>
      </div>
      <a href="{{ route('admin.laporan.index') }}"
        style="background-color: #2F5629;"
        class="inline-flex h-11 items-center gap-2 rounded-xl px-5 text-sm font-semibold text-white transition hover:opacity-95">
        <span>Buka Laporan Bulan Ini</span>
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M5 12h14m-7-7 7 7-7 7" />
        </svg>
      </a>
    </section>

    <!-- Ringkasan: 5 kolom -->
    <section class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
      <div class="grid divide-y divide-slate-100 sm:grid-cols-2 sm:divide-y-0 xl:grid-cols-5 xl:divide-x">
        <article class="p-5">
          <div class="flex items-center gap-2 text-sm text-slate-500">
            <span style="background-color: #F0F5BC; color: #2F5629;" class="grid h-8 w-8 place-items-center rounded-lg">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10Z" />
                <path d="M2 21c0-3 1.9-5.4 5.1-6C9.5 14.5 12 13 13 12" />
              </svg>
            </span>
            <span>Sampah bulan ini</span>
          </div>

          <div class="mt-3 grid grid-cols-3 gap-2">
            <div style="background-color: #EAF1A0; color: #2F5629;" class="grid place-items-center rounded-xl px-2 py-3.5 text-center">
              <p class="font-head text-base font-bold leading-none">{{ $fmtNum($curKg) }} kg</p>
            </div>
            <div style="background-color: #DBEAFE; color: #1E40AF;" class="grid place-items-center rounded-xl px-2 py-3.5 text-center">
              <p class="font-head text-base font-bold leading-none">{{ $fmtNum($curLiter) }} L</p>
            </div>
            <div style="background-color: #FEF3C7; color: #92400E;" class="grid place-items-center rounded-xl px-2 py-3.5 text-center">
              <p class="font-head text-base font-bold leading-none">{{ $fmtNum($curPcs) }} pcs</p>
            </div>
          </div>
        </article>

        <article class="p-5">
          <div class="flex items-center gap-2 text-sm text-slate-500">
            <span style="background-color: #F0F5BC; color: #2F5629;" class="grid h-8 w-8 place-items-center rounded-lg">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="8" cy="8" r="6" />
                <path d="M18.1 10.4A6 6 0 1 1 10.4 18.1M7 6h1v4" />
              </svg>
            </span>
            <span>Nilai setoran bulan ini</span>
          </div>
          <p class="mt-3 font-head text-2xl font-semibold text-[#2F5629]">{{ $fmtRp($nilaiBulanIni) }}</p>
          <p class="mt-1 text-xs text-slate-500">{{ $jumlahTrx }} transaksi</p>
        </article>

        <article class="p-5">
          <div class="flex items-center gap-2 text-sm text-slate-500">
            <span style="background-color: #F0F5BC; color: #2F5629;" class="grid h-8 w-8 place-items-center rounded-lg">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                <path d="m9 12 2 2 4-4" />
              </svg>
            </span>
            <span>Petugas aktif</span>
          </div>
          <p class="mt-3 font-head text-2xl font-semibold text-[#2F5629]">{{ $petugasAktif }}</p>
          <p class="mt-1 text-xs text-slate-500">petugas aktif</p>
        </article>

        <article class="p-5">
          <div class="flex items-center gap-2 text-sm text-slate-500">
            <span style="background-color: #F0F5BC; color: #2F5629;" class="grid h-8 w-8 place-items-center rounded-lg">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8" />
              </svg>
            </span>
            <span>Nasabah aktif</span>
          </div>
          <p class="mt-3 font-head text-2xl font-semibold text-[#2F5629]">{{ $nasabahAktif }}</p>
          <p class="mt-1 text-xs text-slate-500">akun aktif</p>
        </article>

        <article class="p-5">
          <div class="flex items-center gap-2 text-sm text-slate-500">
            <span style="background-color: #FEF3C7; color: #D97706;" class="grid h-8 w-8 place-items-center rounded-lg">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path d="M12 6v6l4 2" />
              </svg>
            </span>
            <span>Penarikan pending</span>
          </div>
          <p class="mt-3 font-head text-2xl font-semibold text-[#2F5629]">{{ $penarikanPending }}</p>
          <p class="mt-1 text-xs text-slate-500">menunggu petugas</p>
        </article>
      </div>
    </section>

    <!-- Grafik -->
    <div class="grid gap-6 lg:grid-cols-[1.6fr_1fr]">
      <!-- Grafik Batang -->
      <section class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-3">
          <div>
            <h2 class="font-head text-base font-semibold text-[#2F5629]">Tren volume sampah masuk</h2>
            <p id="barSub" class="mt-1 text-sm text-slate-500">Total per bulan dari data setoran.</p>
          </div>
          <div class="flex gap-2">
            <label>
              <span class="sr-only">Rentang waktu</span>
              <select id="range" class="h-10 rounded-lg border border-slate-200 bg-white px-3 text-sm font-medium text-[#2F5629]">
                <option value="3">3 bulan</option>
                <option value="6" selected>6 bulan</option>
              </select>
            </label>
            <label>
              <span class="sr-only">Jenis sampah</span>
              <select id="jenis" class="h-10 rounded-lg border border-slate-200 bg-white px-3 text-sm font-medium text-[#2F5629]"></select>
            </label>
          </div>
        </div>

        <div id="barLegend" class="mt-4 flex flex-wrap gap-4 text-xs font-medium text-slate-600"></div>

        <div class="mt-5 pl-12">
          <div class="relative h-[240px]" id="plot" role="img" aria-label="Grafik batang volume sampah per bulan"></div>
          <div id="months" class="mt-2 flex gap-3"></div>
        </div>

        <dl id="sum" class="mt-6 grid grid-cols-1 gap-4 border-t border-slate-100 pt-5 sm:grid-cols-3"></dl>
      </section>

      <!-- Grafik Donut -->
      <section class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-2">
          <div>
            <h2 class="font-head text-base font-semibold text-[#2F5629]">Jenis sampah terbanyak</h2>
            <p id="donutSub" class="mt-1 text-sm text-slate-500"></p>
          </div>
          <label>
            <span class="sr-only">Satuan donut</span>
            <select id="donutUnit" class="h-9 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-[#2F5629]">
              <option value="kg" selected>Satuan: kg</option>
              <option value="pcs">Satuan: pcs</option>
              <option value="liter">Satuan: liter</option>
            </select>
          </label>
        </div>

        <div class="mx-auto mt-5 w-[200px]" id="donut"></div>
        <ul id="legend" class="mt-5 space-y-3"></ul>
        <p id="other" style="background-color: #F0F5BC; color: #2F5629;" class="mt-5 rounded-xl px-4 py-3 text-xs leading-5"></p>
      </section>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const DASH = @json($chartData);
      const MONTHS = DASH.months || [];
      const DATA = DASH.byJenis || {};
      const COLORS = ['#2F5629', '#3F9468', '#90A955', '#E3B341'];

      const UNIT_COLORS = {
        kg: '#2F5629',
        pcs: '#2563EB',
        liter: '#D97706',
      };

      const $ = (id) => document.getElementById(id);
      const sum = (a) => a.reduce((x, y) => x + Number(y || 0), 0);
      const fmtNum = (n) => Number(n || 0).toLocaleString('id-ID', { maximumFractionDigits: 1 });

      function sumByUnitSeries(unitName) {
        const target = String(unitName || '').toLowerCase();
        const len = MONTHS.length;
        const arr = Array.from({ length: len }, () => 0);

        Object.values(DATA).forEach((info) => {
          if (String(info.unit || '').toLowerCase() === target) {
            (info.v || []).forEach((val, idx) => {
              if (idx < len) {
                arr[idx] = Math.round((arr[idx] + Number(val || 0)) * 100) / 100;
              }
            });
          }
        });

        return arr;
      }

      function renderBars() {
        const n = +$('range').value || 6;
        const key = $('jenis').value;
        const isAll = key === 'Semua Jenis';
        const labels = MONTHS.slice(-n);

        if (isAll) {
          const seriesList = [
            { label: 'Berat (kg)', unit: 'kg', v: sumByUnitSeries('kg').slice(-n), color: UNIT_COLORS.kg },
            { label: 'Jumlah (pcs)', unit: 'pcs', v: sumByUnitSeries('pcs').slice(-n), color: UNIT_COLORS.pcs },
            { label: 'Volume (liter)', unit: 'liter', v: sumByUnitSeries('liter').slice(-n), color: UNIT_COLORS.liter },
          ];

          $('barSub').textContent = 'Perbandingan total per bulan untuk satuan kg, pcs, dan liter.';
          $('barLegend').innerHTML = seriesList.map((s) =>
            `<span class="inline-flex items-center gap-1.5">
              <span class="h-2.5 w-2.5 rounded-full" style="background:${s.color}"></span>
              <span>${s.label}</span>
            </span>`
          ).join('');

          const allVals = seriesList.flatMap((s) => s.v);
          const max = Math.max(...allVals, 1);
          const mag = 10 ** Math.floor(Math.log10(max));
          const top = Math.ceil((max / mag) * 2) / 2 * mag;

          const grid = [0, 1, 2, 3, 4].map((i) =>
            `<div class="absolute inset-x-0 flex items-center" style="bottom:${i * 25}%">
              <span class="absolute -left-12 w-10 text-right text-xs text-slate-400">${fmtNum((top / 4) * i)}</span>
              <span class="h-px flex-1 ${i ? 'bg-slate-100' : 'bg-slate-300'}"></span>
            </div>`
          ).join('');

          const groupedBars = labels.map((m, idx) => {
            const cols = seriesList.map((s) => {
              const v = Number(s.v[idx] || 0);
              return `
                <div class="flex h-full flex-1 flex-col items-center justify-end" title="${m} (${s.unit}): ${fmtNum(v)} ${s.unit}">
                  <div class="bar relative w-full max-w-[16px] rounded-t" style="height:0; background-color:${s.color};" data-h="${Math.min(100, (v / top) * 100)}">
                    <span class="absolute -top-4 left-1/2 -translate-x-1/2 text-[10px] font-semibold text-slate-700">${v ? fmtNum(v) : ''}</span>
                  </div>
                </div>
              `;
            }).join('');

            return `<div class="flex h-full flex-1 items-end justify-center gap-1 px-0.5">${cols}</div>`;
          }).join('');

          $('plot').innerHTML = grid + `<div class="absolute inset-0 flex items-end gap-3">${groupedBars}</div>`;
          $('months').innerHTML = labels.map((m, i) =>
            `<span class="flex-1 text-center text-xs ${i === labels.length - 1 ? 'font-semibold text-[#2F5629]' : 'text-slate-500'}">${m}</span>`
          ).join('');

          requestAnimationFrame(() => requestAnimationFrame(() => {
            $('plot').querySelectorAll('.bar').forEach((b) => {
              b.style.height = b.dataset.h + '%';
            });
          }));

          const totKg = sum(seriesList[0].v);
          const totPcs = sum(seriesList[1].v);
          const totLiter = sum(seriesList[2].v);

          $('sum').innerHTML = [
            ['Total berat (kg)', `${fmtNum(totKg)} kg`],
            ['Total pcs', `${fmtNum(totPcs)} pcs`],
            ['Total liter', `${fmtNum(totLiter)} liter`],
          ].map(([k, v]) =>
            `<div><dt class="text-xs text-slate-500">${k}</dt><dd class="mt-1 font-head text-base font-semibold text-[#2F5629]">${v}</dd></div>`
          ).join('');

          return;
        }

        const src = DATA[key] || { unit: 'kg', v: [] };
        const unit = src.unit || 'kg';
        const vals = (src.v || []).slice(-n).map((v) => Number(v || 0));
        const max = Math.max(...vals, 1);
        const mag = 10 ** Math.floor(Math.log10(max));
        const top = Math.ceil((max / mag) * 2) / 2 * mag;

        $('barSub').textContent = `Volume ${key} (${unit}) per bulan dari data setoran.`;
        $('barLegend').innerHTML = `<span class="inline-flex items-center gap-1.5">
          <span class="h-2.5 w-2.5 rounded-full" style="background:#2F5629"></span>
          <span>${key} (${unit})</span>
        </span>`;

        const grid = [0, 1, 2, 3, 4].map((i) =>
          `<div class="absolute inset-x-0 flex items-center" style="bottom:${i * 25}%">
            <span class="absolute -left-12 w-10 text-right text-xs text-slate-400">${fmtNum((top / 4) * i)}</span>
            <span class="h-px flex-1 ${i ? 'bg-slate-100' : 'bg-slate-300'}"></span>
          </div>`
        ).join('');

        const bars = vals.map((v, i) => {
          const isLast = i === vals.length - 1;
          const barBg = isLast ? '#2F5629' : '#4FA378';
          return `
            <div class="flex h-full flex-1 flex-col items-center justify-end" title="${labels[i]}: ${fmtNum(v)} ${unit}">
              <div class="bar relative w-full max-w-[44px] rounded-t-md" style="height:0; background-color:${barBg};" data-h="${Math.min(100, (v / top) * 100)}">
                <span class="absolute -top-5 left-1/2 -translate-x-1/2 text-xs font-semibold text-[#2F5629]">${v ? fmtNum(v) : ''}</span>
              </div>
            </div>
          `;
        }).join('');

        $('plot').innerHTML = grid + `<div class="absolute inset-0 flex items-end gap-3">${bars}</div>`;
        $('months').innerHTML = labels.map((m, i) =>
          `<span class="flex-1 text-center text-xs ${i === labels.length - 1 ? 'font-semibold text-[#2F5629]' : 'text-slate-500'}">${m}</span>`
        ).join('');

        requestAnimationFrame(() => requestAnimationFrame(() => {
          $('plot').querySelectorAll('.bar').forEach((b) => {
            b.style.height = b.dataset.h + '%';
          });
        }));

       const total = sum(vals);
        const bestIdx = vals.indexOf(Math.max(...vals));
        $('sum').innerHTML = [
          ['Total periode', `${fmtNum(total)} ${unit}`],
          ['Rata-rata per bulan', `${fmtNum(total / Math.max(vals.length, 1))} ${unit}`],
          ['Bulan tertinggi', `${labels[bestIdx] || '-'} (${fmtNum(vals[bestIdx] || 0)} ${unit})`],
        ].map(([k, v]) =>
          `<div><dt class="text-xs text-slate-500">${k}</dt><dd class="mt-1 font-head text-base font-semibold text-[#2F5629]">${v}</dd></div>`
        ).join('');
      }

      function renderDonut() {
        const n = +$('range').value || 6;
        const activeUnit = ($('donutUnit').value || 'kg').toLowerCase();

        const rows = Object.entries(DATA)
          .filter(([, d]) => String(d.unit || '').toLowerCase() === activeUnit)
          .map(([k, d]) => [k, sum((d.v || []).slice(-n))])
          .filter(([, v]) => v > 0)
          .sort((a, b) => b[1] - a[1])
          .slice(0, 4);

        const tot = sum(rows.map((r) => r[1]));
        let off = 0;

        const segs = tot > 0 ? rows.map(([, v], i) => {
          const p = (v / tot) * 100;
          const len = Math.max(p - 1, 0);
          const c = `<circle cx="21" cy="21" r="15.9155" fill="none" stroke="${COLORS[i % COLORS.length]}" stroke-width="5.5" stroke-dasharray="${len} ${100 - len}" stroke-dashoffset="${-off}"/>`;
          off += p;
          return c;
        }).join('') : '';

        $('donut').innerHTML = `
          <svg viewBox="0 0 42 42" role="img" aria-label="Donut jenis sampah berdasarkan ${activeUnit}">
            <circle cx="21" cy="21" r="15.9155" fill="none" stroke="#F1F5F0" stroke-width="5.5"/>
            <g class="donut-spin" style="transform: rotate(-90deg);">${segs}</g>
            <text x="21" y="21.5" text-anchor="middle" class="font-head" font-size="5.5" font-weight="700" fill="#2F5629">${fmtNum(tot)}</text>
            <text x="21" y="26" text-anchor="middle" font-size="2.6" fill="#64748b">${activeUnit} total</text>
          </svg>
        `;

        const grp = $('donut').querySelector('.donut-spin');
        if (grp) {
          grp.classList.remove('donut-spin');
          grp.style.animation = 'none';
          requestAnimationFrame(() => requestAnimationFrame(() => {
            grp.style.animation = '';
            grp.classList.add('donut-spin');
          }));
        }

        $('legend').innerHTML = rows.length ? rows.map(([k, v], i) => `
          <li>
            <div class="flex items-center justify-between text-sm">
              <span class="flex items-center gap-2 text-[#2F5629]">
                <span class="h-3 w-3 rounded-full" style="background:${COLORS[i % COLORS.length]}"></span>
                <span>${k}</span>
                ${i === 0 ? '<span style="background-color:#EAF1A0; color:#2F5629;" class="rounded-full px-2 py-0.5 text-xs font-semibold">Terbanyak</span>' : ''}
              </span>
              <span class="font-semibold text-[#2F5629]">${fmtNum(v)} ${activeUnit} <span class="font-normal text-slate-500">· ${tot > 0 ? Math.round((v / tot) * 100) : 0}%</span></span>
            </div>
          </li>
        `).join('') : `<li class="text-xs text-slate-500">Belum ada data satuan ${activeUnit} pada rentang ini.</li>`;

        const otherUnits = ['kg', 'pcs', 'liter'].filter((u) => u !== activeUnit);
        const otherParts = otherUnits.map((u) => {
          const totalU = sum(sumByUnitSeries(u).slice(-n));
          return `${fmtNum(totalU)} ${u}`;
        });

        $('other').textContent = `Satuan lain di ${n} bulan terakhir: ${otherParts.join(' · ')}. Ganti dropdown satuan di atas untuk melihat donut masing-masing satuan.`;
        $('donutSub').textContent = `Berdasarkan satuan (${activeUnit}), ${n} bulan terakhir.`;
      }

      const jenisKeys = Object.keys(DATA);
      $('jenis').innerHTML = ['Semua Jenis', ...jenisKeys].map((k) => `<option>${k}</option>`).join('');
      $('range').addEventListener('change', () => {
        renderBars();
        renderDonut();
      });
      $('jenis').addEventListener('change', renderBars);
      $('donutUnit').addEventListener('change', renderDonut);

      renderBars();
      renderDonut();
    });
  </script>
@endsection