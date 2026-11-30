<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\JenisSampah;
use App\Models\Notifikasi;
use App\Models\Setoran;
use App\Models\SetoranItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SetoranController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $tanggal = $request->query('tanggal');

        $setorans = Setoran::with(['nasabah', 'items.jenisSampah'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('kode_transaksi', 'like', "%{$q}%")
                        ->orWhereHas('nasabah', function ($n) use ($q) {
                            $n->where('name', 'like', "%{$q}%");
                        });
                });
            })
            ->when($tanggal, function ($query) use ($tanggal) {
                $query->whereDate('tanggal_setoran', $tanggal);
            })
            ->latest('tanggal_setoran')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('petugas.setoran.riwayat_setoran', compact('setorans', 'q', 'tanggal'));
    }

    public function create()
    {
        $nasabahs = User::where('role', 'nasabah')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $jenisSampahs = JenisSampah::where('aktif', true)
            ->orderBy('nama')
            ->get();

        return view('petugas.setoran.input_setoran', compact('nasabahs', 'jenisSampahs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nasabah_id' => 'required|exists:users,id',
            'items' => 'required|array',
            'items.*.jenis_sampah_id' => 'nullable|exists:jenis_sampahs,id',
            'items.*.berat_kg' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $validItems = collect($request->items)->filter(function ($item) {
                return !empty($item['jenis_sampah_id']) && (float) ($item['berat_kg'] ?? 0) > 0;
            });

            if ($validItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'items' => 'Pilih minimal satu jenis sampah dengan jumlah lebih dari 0.',
                ]);
            }

            $kodeTransaksi = 'ST-' . ((Setoran::max('id') ?? 0) + 1001);

            $setoran = Setoran::create([
                'kode_transaksi' => $kodeTransaksi,
                'nasabah_id' => $request->nasabah_id,
                'petugas_id' => Auth::id(),
                'total_harga' => 0,
                'tanggal_setoran' => now(),
            ]);

            $totalSetoran = 0;
            $totalBerat = 0;

            foreach ($validItems as $item) {
                $sampah = JenisSampah::findOrFail($item['jenis_sampah_id']);
                $harga = (int) ($sampah->harga ?? 0);
                $berat = (float) $item['berat_kg'];
                $subtotal = (int) round($berat * $harga);

                SetoranItem::create([
                    'setoran_id' => $setoran->id,
                    'jenis_sampah_id' => $sampah->id,
                    'berat_kg' => $berat,
                    'harga_satuan' => $harga,
                    'subtotal' => $subtotal,
                ]);

                $totalSetoran += $subtotal;
                $totalBerat += $berat;
            }

            $setoran->update(['total_harga' => $totalSetoran]);

            $nasabah = User::findOrFail($request->nasabah_id);
            $nasabah->increment('saldo', $totalSetoran);

            Notifikasi::create([
                'user_id' => $nasabah->id,
                'role' => 'nasabah',
                'judul' => 'Setoran ' . ($totalBerat + 0) . ' kg selesai ditimbang. Saldo bertambah Rp ' . number_format($totalSetoran, 0, ',', '.') . '.',
                'url' => route('nasabah.buku_tabungan', ['tab' => 'setoran']),
                'is_read' => false,
            ]);
        });

        return redirect()
            ->route('petugas.setoran.index')
            ->with('status', 'Setoran berhasil disimpan!');
    }

    public function edit(Setoran $setoran)
    {
        $setoran->load('items');

        $nasabahs = User::where('role', 'nasabah')
            ->where(function ($q) use ($setoran) {
                $q->where('is_active', true)
                    ->orWhere('id', $setoran->nasabah_id);
            })
            ->orderBy('name')
            ->get();

        $jenisSampahs = JenisSampah::where('aktif', true)
            ->orderBy('nama')
            ->get();

        return view('petugas.setoran.edit_setoran', compact('setoran', 'nasabahs', 'jenisSampahs'));
    }

    public function update(Request $request, Setoran $setoran)
    {
        $request->validate([
            'nasabah_id' => 'required|exists:users,id',
            'items' => 'required|array',
            'items.*.jenis_sampah_id' => 'nullable|exists:jenis_sampahs,id',
            'items.*.berat_kg' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $setoran) {
            $setoran->load('nasabah');

            $validItems = collect($request->items)->filter(function ($item) {
                return !empty($item['jenis_sampah_id']) && (float) ($item['berat_kg'] ?? 0) > 0;
            });

            if ($validItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'items' => 'Pilih minimal satu jenis sampah dengan jumlah lebih dari 0.',
                ]);
            }

            $nasabahLama = $setoran->nasabah;
            $totalLama = (int) $setoran->total_harga;
            if ($nasabahLama && $totalLama > 0) {
                $potongan = min((int) $nasabahLama->saldo, $totalLama);
                if ($potongan > 0) {
                    $nasabahLama->decrement('saldo', $potongan);
                }
            }

            $setoran->items()->delete();
            $totalBaru = 0;

            foreach ($validItems as $item) {
                $sampah = JenisSampah::findOrFail($item['jenis_sampah_id']);
                $harga = (int) ($sampah->harga ?? 0);
                $berat = (float) $item['berat_kg'];
                $subtotal = (int) round($berat * $harga);

                SetoranItem::create([
                    'setoran_id' => $setoran->id,
                    'jenis_sampah_id' => $sampah->id,
                    'berat_kg' => $berat,
                    'harga_satuan' => $harga,
                    'subtotal' => $subtotal,
                ]);

                $totalBaru += $subtotal;
            }

            $setoran->update([
                'nasabah_id' => $request->nasabah_id,
                'petugas_id' => Auth::id(),
                'total_harga' => $totalBaru,
            ]);

            $nasabahBaru = User::findOrFail($request->nasabah_id);
            if ($totalBaru > 0) {
                $nasabahBaru->increment('saldo', $totalBaru);
            }
        });

        return redirect()
            ->route('petugas.setoran.index')
            ->with('status', 'Data setoran berhasil diperbarui.');
    }

    public function destroy(Setoran $setoran)
    {
        DB::transaction(function () use ($setoran) {
            $nasabah = $setoran->nasabah;

            if ($nasabah && $setoran->total_harga > 0) {
                $potongan = min((int) $nasabah->saldo, (int) $setoran->total_harga);
                if ($potongan > 0) {
                    $nasabah->decrement('saldo', $potongan);
                }
            }

            $setoran->items()->delete();
            $setoran->delete();
        });

        return redirect()
            ->route('petugas.setoran.index')
            ->with('status', 'Data setoran berhasil dihapus.');
    }

    public function show(Setoran $setoran)
    {
        $setoran->load(['nasabah', 'petugas', 'items.jenisSampah']);

        return view('petugas.setoran.detail_setoran', compact('setoran'));
    }
}