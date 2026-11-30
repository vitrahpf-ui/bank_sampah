<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Models\PenarikanSaldo;
use App\Models\Setoran;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalSaldo = (int) ($user->saldo ?? 0);

        $penarikanMenunggu = PenarikanSaldo::where('nasabah_id', $user->id)
            ->where('status', 'menunggu')
            ->latest()
            ->first();

        // Total kg disetor diambil dari kolom berat_kg di tabel setoran_items
        $totalKgDisetor = (float) DB::table('setoran_items')
            ->join('setoran', 'setoran_items.setoran_id', '=', 'setoran.id')
            ->where('setoran.nasabah_id', $user->id)
            ->sum('setoran_items.berat_kg');

        // Ambil 5 setoran terbaru beserta total subtotal dari setoran_items
        $setoranTerbaru = Setoran::withSum('items', 'subtotal')
            ->where('nasabah_id', $user->id)
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'tanggal' => $item->created_at,
                    'judul' => 'Setoran Sampah',
                    'kode' => 'ST-' . str_pad($item->id, 4, '0', STR_PAD_LEFT),
                    'tipe' => 'setoran',
                    'status' => 'tercatat',
                    'nominal' => (int) ($item->items_sum_subtotal ?? ($item->total_harga ?? 0)),
                ];
            });

        $penarikanTerbaru = PenarikanSaldo::where('nasabah_id', $user->id)
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'tanggal' => $item->created_at,
                    'judul' => 'Penarikan Saldo',
                    'kode' => 'TR-' . str_pad($item->id, 3, '0', STR_PAD_LEFT),
                    'tipe' => 'penarikan',
                    'status' => $item->status,
                    'nominal' => (int) $item->nominal,
                ];
            });

        $aktivitasTerbaru = $setoranTerbaru
            ->concat($penarikanTerbaru)
            ->sortByDesc('tanggal')
            ->take(5)
            ->values();

        $namaDepan = explode(' ', trim((string) ($user->name ?? 'Nasabah')))[0];

        return view('nasabah.dashboard', compact(
            'namaDepan',
            'totalSaldo',
            'penarikanMenunggu',
            'totalKgDisetor',
            'aktivitasTerbaru'
        ));
    }
}