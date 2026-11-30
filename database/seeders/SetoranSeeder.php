<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $nasabah = User::where('role', 'nasabah')->first();
        $petugas = User::where('role', 'petugas')->first();

        if (! $nasabah) {
            return;
        }

        // Ambil jenis sampah yang sudah ada (pastikan ada kg, liter, pcs)
        $jenisKg    = DB::table('jenis_sampahs')->where('satuan', 'kg')->value('id');
        $jenisLiter = DB::table('jenis_sampahs')->where('satuan', 'liter')->value('id');
        $jenisPcs   = DB::table('jenis_sampahs')->where('satuan', 'pcs')->value('id');

        $transaksiDummy = [
            [
                'tanggal' => now()->subMonth(),
                'total'   => 15000,
                'jenis'   => $jenisKg,
                'qty'     => 5,
            ],
            [
                'tanggal' => now(),
                'total'   => 10500,
                'jenis'   => $jenisKg,
                'qty'     => 3,
            ],
            [
                'tanggal' => now(),
                'total'   => 12000,
                'jenis'   => $jenisLiter,
                'qty'     => 2,
            ],
            [
                'tanggal' => now(),
                'total'   => 9000,
                'jenis'   => $jenisPcs,
                'qty'     => 6,
            ],
        ];

        foreach ($transaksiDummy as $t) {
            $setoranId = DB::table('setorans')->insertGetId([
                'nasabah_id'      => $nasabah->id,
                'petugas_id'      => $petugas?->id,
                'tanggal_setoran' => $t['tanggal'],
                'total_harga'     => $t['total'],
                'created_at'      => $t['tanggal'],
                'updated_at'      => $t['tanggal'],
            ]);

            if ($t['jenis']) {
                DB::table('setoran_items')->insert([
                    'setoran_id'      => $setoranId,
                    'jenis_sampah_id' => $t['jenis'],
                    'berat_kg'        => $t['qty'],
                    'subtotal'        => $t['total'],
                    'created_at'      => $t['tanggal'],
                    'updated_at'      => $t['tanggal'],
                ]);
            }
        }
    }
}