<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisSampah;
use App\Models\Setoran;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $bulanSingkat = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // 1. Siapkan daftar 6 bulan terakhir (dari 5 bulan lalu sampai bulan ini)
        $months = [];
        $periodKeys = [];
        for ($i = 5; $i >= 0; $i--) {
            $tgl = $now->copy()->subMonthsNoOverflow($i);
            $months[] = $bulanSingkat[$tgl->month];
            $periodKeys[] = $tgl->format('Y-m');
        }

        // 2. Ambil semua jenis sampah & siapkan array kosong isi 6 nol per jenis
        $jenisList = JenisSampah::orderBy('nama')->get();
        $byJenis = [];
        foreach ($jenisList as $jenis) {
            $byJenis[$jenis->nama] = [
                'unit' => $jenis->satuan ?: 'kg',
                'v' => [0, 0, 0, 0, 0, 0],
            ];
        }

        // 3. Ambil setoran dari awal bulan ke-1 (6 bulan lalu) sampai akhir bulan ini
        $awalPeriode = Carbon::createFromFormat('Y-m', $periodKeys[0])->startOfMonth();
        $akhirPeriode = $now->copy()->endOfMonth();

        $setorans = Setoran::with('items.jenisSampah')
            ->whereBetween('tanggal_setoran', [$awalPeriode, $akhirPeriode])
            ->get();

        $nilaiBulanIni = 0;
        $jumlahTrxBulanIni = 0;
        $bulanIniKey = $now->format('Y-m');

        foreach ($setorans as $setoran) {
            $tglSetoran = Carbon::parse($setoran->tanggal_setoran ?? $setoran->created_at);
            $key = $tglSetoran->format('Y-m');
            $indexBulan = array_search($key, $periodKeys, true);

            // Hitung transaksi & nilai setoran khusus bulan ini
            if ($key === $bulanIniKey) {
                $jumlahTrxBulanIni++;
                $nilaiBulanIni += (int) ($setoran->total_harga ?? 0);
            }

            // Masukkan berat/jumlah tiap item ke bulan yang sesuai
            if ($indexBulan !== false) {
                foreach ($setoran->items as $item) {
                    $namaJenis = $item->jenisSampah->nama ?? null;
                    if (!$namaJenis) {
                        continue;
                    }

                    if (!isset($byJenis[$namaJenis])) {
                        $byJenis[$namaJenis] = [
                            'unit' => $item->jenisSampah->satuan ?: 'kg',
                            'v' => [0, 0, 0, 0, 0, 0],
                        ];
                    }

                    $byJenis[$namaJenis]['v'][$indexBulan] += (float) $item->berat_kg;
                }
            }
        }

        // 4. Hitung total berat (kg) per bulan untuk grafik batang "Semua Jenis"
        $allKg = [0, 0, 0, 0, 0, 0];
        foreach ($byJenis as $info) {
            if (strtolower($info['unit']) === 'kg') {
                foreach ($info['v'] as $i => $berat) {
                    $allKg[$i] = round($allKg[$i] + $berat, 2);
                }
            }
        }

        // 5. Data kartu ringkasan nasabah & penarikan pending
        $totalSaldoNasabah = (int) User::where('role', 'nasabah')->sum('saldo');

        $nasabahQuery = User::where('role', 'nasabah');
        if (Schema::hasColumn('users', 'is_active')) {
            $nasabahQuery->where('is_active', true);
        }
        $nasabahAktif = (int) $nasabahQuery->count();

        $petugasQuery = User::where('role', 'petugas');
        if (Schema::hasColumn('users', 'is_active')) {
            $petugasQuery->where('is_active', true);
        }
        $petugasAktif = (int) $petugasQuery->count();

        $penarikanPending = 0;
        if (Schema::hasTable('penarikan_saldos')) {
            $penarikanPending = (int) DB::table('penarikan_saldos')
                ->whereIn('status', ['pending', 'menunggu'])
                ->count();
        }
        $chartData = [
            'months' => $months,
            'allKg' => $allKg,
            'byJenis' => $byJenis,
            'stats' => [
                'sampahBulanIniKg' => $allKg[5] ?? 0,
                'sampahBulanLaluKg' => $allKg[4] ?? 0,
                'nilaiBulanIni' => $nilaiBulanIni,
                'jumlahTrxBulanIni' => $jumlahTrxBulanIni,
                'totalSaldoNasabah' => $totalSaldoNasabah,
                'nasabahAktif' => $nasabahAktif,
                'petugasAktif' => $petugasAktif,
                'penarikanPending' => $penarikanPending,
            ],
        ];

        return view('admin.dashboard', compact('chartData'));
    }
}