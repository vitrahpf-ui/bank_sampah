<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Models\MetodePencairan;
use App\Models\Notifikasi;
use App\Models\PenarikanSaldo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TarikSaldoController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $metodePencairans = MetodePencairan::where('aktif', true)
            ->orderBy('nama')
            ->get();

        $totalSaldo = (int) ($user->saldo ?? 0);

        $saldoDitahan = (int) PenarikanSaldo::where('nasabah_id', $user->id)
            ->where('status', 'menunggu')
            ->sum('nominal');

        $saldoTersedia = max(0, $totalSaldo - $saldoDitahan);

        return view('nasabah.tarik_saldo', compact(
            'metodePencairans',
            'totalSaldo',
            'saldoDitahan',
            'saldoTersedia'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $totalSaldo = (int) ($user->saldo ?? 0);

        $saldoDitahan = (int) PenarikanSaldo::where('nasabah_id', $user->id)
            ->where('status', 'menunggu')
            ->sum('nominal');

        $saldoTersedia = max(0, $totalSaldo - $saldoDitahan);

        $validated = $request->validate([
            'nominal' => ['required', 'integer', 'min:1', 'max:' . $saldoTersedia],
            'metode_pencairan_id' => ['required', 'exists:metode_pencairans,id'],
            'nomor_akun' => ['required', 'string', 'max:50'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'nominal.required' => 'Nominal penarikan wajib diisi.',
            'nominal.min' => 'Nominal penarikan minimal Rp 1.',
            'nominal.max' => 'Nominal penarikan melebihi saldo tersedia.',
            'metode_pencairan_id.required' => 'Silakan pilih bank atau e-wallet.',
            'metode_pencairan_id.exists' => 'Pilihan bank atau e-wallet tidak valid.',
            'nomor_akun.required' => 'Nomor rekening atau akun e-wallet wajib diisi.',
        ]);

        PenarikanSaldo::create([
            'nasabah_id' => $user->id,
            'metode_pencairan_id' => $validated['metode_pencairan_id'],
            'nomor_akun' => trim($validated['nomor_akun']),
            'nominal' => $validated['nominal'],
            'status' => 'menunggu',
            'catatan' => $validated['catatan'] ?? null,
        ]);

        $nominalFormatted = number_format((int) $validated['nominal'], 0, ',', '.');

        Notifikasi::create([
            'user_id' => $user->id,
            'role' => 'petugas',
            'judul' => 'Permintaan tarik saldo baru dari ' . ($user->name ?? 'Nasabah') . ', Rp ' . $nominalFormatted . '.',
            'url' => route('petugas.penarikan.index', ['status' => 'menunggu']),
            'is_read' => false,
        ]);

        Notifikasi::create([
            'user_id' => $user->id,
            'role' => 'nasabah',
            'judul' => 'Permintaan tarik saldo Rp ' . $nominalFormatted . ' sedang menunggu persetujuan.',
            'url' => route('nasabah.buku_tabungan', ['tab' => 'penarikan']),
            'is_read' => false,
        ]);

        return redirect()
            ->route('nasabah.buku_tabungan')
            ->with('success', 'Permintaan tarik saldo berhasil dikirim dan sedang menunggu persetujuan petugas.');
    }
}