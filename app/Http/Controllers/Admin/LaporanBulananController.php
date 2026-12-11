<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisSampah;
use App\Models\Setoran;
use App\Models\User;
use Illuminate\Http\Request;

class LaporanBulananController extends Controller
{
    private array $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function index(Request $request)
    {
        return view('admin.laporan.laporan_bulanan', $this->buildReportData($request));
    }

    public function pratinjau(Request $request)
    {
        return view('admin.laporan.pratinjau', $this->buildReportData($request));
    }

    private function buildReportData(Request $request): array
    {
        $bulan = (int) $request->query('bulan', now()->month);
        if ($bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }

        $tahun = (int) $request->query('tahun', now()->year);
        $jenisSampahId = $request->query('jenis_sampah_id');
        $petugasId = $request->query('petugas_id');
        $nasabahId = $request->query('nasabah_id');

        $setorans = Setoran::with(['nasabah', 'petugas', 'items.jenisSampah'])
            ->whereMonth('tanggal_setoran', $bulan)
            ->whereYear('tanggal_setoran', $tahun)
            ->when(!empty($petugasId), fn ($q) => $q->where('petugas_id', $petugasId))
            ->when(!empty($nasabahId), fn ($q) => $q->where('nasabah_id', $nasabahId))
            ->when(!empty($jenisSampahId), function ($q) use ($jenisSampahId) {
                $q->whereHas('items', fn ($sub) => $sub->where('jenis_sampah_id', $jenisSampahId));
            })
            ->orderByDesc('tanggal_setoran')
            ->orderByDesc('id')
            ->get();

        $detailRows = [];
        $rekapJenis = [];
        $rekapJenisDetail = [];
        $transaksiRows = [];
        $totalBeratKg = 0.0;
        $totalNilai = 0;
        $matchedSetoranIds = [];
        $matchedNasabahIds = [];

        foreach ($setorans as $setoran) {
            $tgl = $setoran->tanggal_setoran ?? $setoran->created_at;
            $namaNasabah = $setoran->nasabah->name ?? 'Nasabah';
            $namaPetugas = $setoran->petugas->name ?? '-';
            $subtotalPerSetoran = 0;

            foreach ($setoran->items as $item) {
                if (!empty($jenisSampahId) && (string) $item->jenis_sampah_id !== (string) $jenisSampahId) {
                    continue;
                }

                $namaJenis = $item->jenisSampah->nama ?? '-';
                $satuan = $item->jenisSampah->satuan ?? 'kg';
                $jumlah = (float) $item->berat_kg;
                $harga = (int) $item->harga_satuan;
                $subtotal = (int) $item->subtotal;

                $detailRows[] = [
                    'tanggal' => $tgl,
                    'nasabah' => $namaNasabah,
                    'petugas' => $namaPetugas,
                    'jenis_sampah' => $namaJenis,
                    'jumlah' => $jumlah,
                    'satuan' => $satuan,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                ];

                if (strtolower((string) $satuan) === 'kg') {
                    $totalBeratKg += $jumlah;
                }

                $rekapJenis[$namaJenis] = ($rekapJenis[$namaJenis] ?? 0) + $subtotal;

                if (!isset($rekapJenisDetail[$namaJenis])) {
                    $rekapJenisDetail[$namaJenis] = [
                        'nama' => $namaJenis,
                        'jumlah' => 0.0,
                        'satuan' => $satuan,
                        'subtotal' => 0,
                    ];
                }
                $rekapJenisDetail[$namaJenis]['jumlah'] += $jumlah;
                $rekapJenisDetail[$namaJenis]['subtotal'] += $subtotal;

                $subtotalPerSetoran += $subtotal;
                $totalNilai += $subtotal;
                $matchedSetoranIds[$setoran->id] = true;

                if ($setoran->nasabah_id) {
                    $matchedNasabahIds[$setoran->nasabah_id] = true;
                }
            }

            if ($subtotalPerSetoran > 0) {
                $transaksiRows[] = [
                    'tanggal' => $tgl,
                    'nasabah' => $namaNasabah,
                    'kode_transaksi' => $setoran->kode_transaksi,
                    'total' => $subtotalPerSetoran,
                ];
            }
        }

        $tahuns = Setoran::selectRaw('DISTINCT YEAR(tanggal_setoran) as thn')
            ->whereNotNull('tanggal_setoran')
            ->pluck('thn')
            ->filter()
            ->map(fn ($v) => (int) $v)
            ->push((int) now()->year)
            ->unique()
            ->sortDesc()
            ->values();

        $jenisSampahs = JenisSampah::orderBy('nama')->get();
        $petugasList = User::where('role', 'petugas')->orderBy('name')->get();
        $nasabahList = User::where('role', 'nasabah')->orderBy('name')->get();

        $periodeLabel = ($this->namaBulan[$bulan] ?? '') . ' ' . $tahun;
        $namaBerkas = sprintf('Laporan-sampahPay-%04d-%02d', $tahun, $bulan);

        $filterParams = array_filter([
            'bulan' => $bulan,
            'tahun' => $tahun,
            'jenis_sampah_id' => $jenisSampahId ?: null,
            'petugas_id' => $petugasId ?: null,
            'nasabah_id' => $nasabahId ?: null,
        ], fn ($v) => !is_null($v) && $v !== '');

        return [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'tahuns' => $tahuns,
            'jenisSampahId' => $jenisSampahId,
            'petugasId' => $petugasId,
            'nasabahId' => $nasabahId,
            'jenisSampahs' => $jenisSampahs,
            'petugasList' => $petugasList,
            'nasabahList' => $nasabahList,
            'detailRows' => $detailRows,
            'rekapJenis' => $rekapJenis,
            'rekapJenisDetail' => $rekapJenisDetail,
            'transaksiRows' => $transaksiRows,
            'totalBeratKg' => $totalBeratKg,
            'totalNilai' => $totalNilai,
            'jumlahTransaksi' => count($matchedSetoranIds),
            'nasabahAktif' => count($matchedNasabahIds),
            'periodeLabel' => $periodeLabel,
            'namaBerkas' => $namaBerkas,
            'filterParams' => $filterParams,
        ];
    }
}