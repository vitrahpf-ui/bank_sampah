<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Models\PenarikanSaldo;
use App\Models\Setoran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BukuTabunganController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tab = $request->get('tab', 'setoran');
        $search = $request->get('q', '');
        $tanggal = $request->get('tanggal', '');
        $sort = $request->get('sort', 'desc');
        $arah = $sort === 'asc' ? 'asc' : 'desc';

        $totalSaldo = $user->saldo ?? 0;

        $saldoTertahan = PenarikanSaldo::where('nasabah_id', $user->id)
            ->where('status', 'menunggu')
            ->sum('nominal');

        $saldoTersedia = max(0, $totalSaldo - $saldoTertahan);

        $setorans = Setoran::where('nasabah_id', $user->id)
            ->when($search, function ($q) use ($search) {
                $q->where('jenis_sampah', 'like', "%{$search}%");
            })
            ->when($tanggal, function ($q) use ($tanggal) {
                $q->whereDate('created_at', $tanggal);
            })
            ->orderBy('created_at', $arah)
            ->get();

        $penarikans = PenarikanSaldo::with('metodePencairan')
            ->where('nasabah_id', $user->id)
            ->when($search, function ($q) use ($search) {
                $q->where('nomor_akun', 'like', "%{$search}%")
                    ->orWhereHas('metodePencairan', function ($mq) use ($search) {
                        $mq->where('nama', 'like', "%{$search}%");
                    });
            })
            ->when($tanggal, function ($q) use ($tanggal) {
                $q->whereDate('created_at', $tanggal);
            })
            ->orderBy('created_at', $arah)
            ->get();

        return view('nasabah.tabungan', compact(
            'tab',
            'search',
            'tanggal',
            'sort',
            'totalSaldo',
            'saldoTersedia',
            'setorans',
            'penarikans'
        ));
    }

     public function show(Setoran $setoran)
    {
        $setoran->load(['nasabah', 'petugas', 'items.jenisSampah']);

        return view('nasabah.detail', compact('setoran'));
    }

    public function showPenarikan(PenarikanSaldo $penarikan)
    {

    $penarikan->load('metodePencairan');

    return view('nasabah.detail_penarikan', compact('penarikan'));
}
}