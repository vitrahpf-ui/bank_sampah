<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\PenarikanSaldo;
use Illuminate\Http\Request;

class PenarikanSaldoController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'menunggu');

        $query = PenarikanSaldo::with(['nasabah', 'metodePencairan'])->latest();

        if (in_array($status, ['menunggu', 'disetujui', 'ditolak'], true)) {
            $query->where('status', $status);
        }

        $penarikans = $query->paginate(10)->withQueryString();

        $jumlahMenunggu = PenarikanSaldo::where('status', 'menunggu')->count();

        return view('petugas.penarikan.index', compact(
            'penarikans',
            'status',
            'jumlahMenunggu'
        ));
    }

    public function formSetujui(PenarikanSaldo $penarikan)
    {
        $penarikan->load(['nasabah', 'metodePencairan']);

        return view('petugas.penarikan.bukti_transfer', compact('penarikan'));
    }

    public function setujui(Request $request, PenarikanSaldo $penarikan)
    {
        $request->validate([
            'bukti_transfer' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'bukti_transfer.required' => 'Foto bukti transfer wajib diunggah.',
            'bukti_transfer.image' => 'File harus berupa gambar.',
            'bukti_transfer.mimes' => 'Format harus JPG, JPEG, PNG, atau WEBP.',
            'bukti_transfer.max' => 'Ukuran foto maksimal 5MB.',
        ]);

        if ($penarikan->status === 'menunggu') {
            $nasabah = $penarikan->nasabah;
            $nasabah->saldo = max(0, (int) $nasabah->saldo - (int) $penarikan->nominal);
            $nasabah->save();
        }

        $pathBukti = $request->file('bukti_transfer')->store('bukti-transfer', 'public');
        $penarikan->update([
            'status' => 'disetujui',
            'bukti_transfer' => $pathBukti,
        ]);

        $nominalFormatted = number_format((int) $penarikan->nominal, 0, ',', '.');

        Notifikasi::create([
            'user_id' => $penarikan->nasabah_id,
            'role' => 'nasabah',
            'judul' => "Permintaan tarik saldo Rp {$nominalFormatted} telah disetujui.",
            'url' => route('nasabah.buku_tabungan', ['tab' => 'penarikan']),
            'is_read' => false,
        ]);

        return redirect()
            ->route('petugas.penarikan.index', ['status' => 'disetujui'])
            ->with('success', 'Penarikan disetujui dan bukti transfer berhasil disimpan.');
    }

    public function tolak(PenarikanSaldo $penarikan)
    {
        if ($penarikan->status === 'menunggu') {
            $penarikan->update([
                'status' => 'ditolak',
            ]);

            $nominalFormatted = number_format((int) $penarikan->nominal, 0, ',', '.');

            Notifikasi::create([
                'user_id' => $penarikan->nasabah_id,
                'role' => 'nasabah',
                'judul' => "Permintaan tarik saldo Rp {$nominalFormatted} ditolak.",
                'url' => route('nasabah.buku_tabungan', ['tab' => 'penarikan']),
                'is_read' => false,
            ]);
        }

        return redirect()
            ->route('petugas.penarikan.index', ['status' => 'ditolak'])
            ->with('success', 'Permintaan penarikan ditolak.');
    }
}