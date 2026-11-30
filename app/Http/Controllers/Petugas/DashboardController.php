<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Setoran;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $awalHari = now()->startOfDay();
        $akhirHari = now()->endOfDay();

        // 1. Ambil setoran hari ini
        $setoranHariIni = Setoran::with(['items.jenisSampah', 'nasabah'])
            ->whereBetween('tanggal_setoran', [$awalHari, $akhirHari])
            ->get();

        // Hitung jumlah transaksi & total rupiah hari ini
        $jumlahSetoranHariIni = $setoranHariIni->count();
        $totalNilaiHariIni = $setoranHariIni->sum('total_harga');

        // Hitung total berat khusus yang satuannya 'kg'
        $totalBeratKgHariIni = $setoranHariIni
            ->flatMap->items
            ->filter(fn ($item) => strtolower($item->jenisSampah->satuan ?? 'kg') === 'kg')
            ->sum('berat_kg');

        // 2. Hitung penarikan saldo yang masih pending
        $menungguPersetujuan = 0;
        if (Schema::hasTable('penarikan_saldos')) {
            $menungguPersetujuan = DB::table('penarikan_saldos')
                ->whereIn('status', ['pending', 'menunggu'])
                ->count();
        }

        // 3. Ambil 5 setoran terbaru untuk tabel
        $setoranTerbaru = Setoran::with(['items.jenisSampah', 'nasabah'])
            ->latest('tanggal_setoran')
            ->latest('id')
            ->take(5)
            ->get();

        return view('petugas.dashboard', compact(
            'jumlahSetoranHariIni',
            'totalBeratKgHariIni',
            'totalNilaiHariIni',
            'menungguPersetujuan',
            'setoranTerbaru'
        ));
    }
}