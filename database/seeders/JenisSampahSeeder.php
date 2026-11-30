<?php

namespace Database\Seeders;

use App\Models\JenisSampah;
use Illuminate\Database\Seeder;

class JenisSampahSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama' => 'Plastik PET',
                'satuan' => 'kg',
                'harga' => 3000,
                'aktif' => true,
                'harga_diperbarui_at' => now(),
            ],
            [
                'nama' => 'Kardus / Karton',
                'satuan' => 'kg',
                'harga' => 2000,
                'aktif' => true,
                'harga_diperbarui_at' => now(),
            ],
            [
                'nama' => 'Kertas HVS / Arsip',
                'satuan' => 'kg',
                'harga' => 2500,
                'aktif' => true,
                'harga_diperbarui_at' => now(),
            ],
            [
                'nama' => 'Kaleng Aluminium',
                'satuan' => 'pcs',
                'harga' => 500,
                'aktif' => true,
                'harga_diperbarui_at' => now(),
            ],
            [
                'nama' => 'Botol Kaca',
                'satuan' => 'pcs',
                'harga' => 750,
                'aktif' => true,
                'harga_diperbarui_at' => now(),
            ],
            [
                'nama' => 'Minyak Jelantah',
                'satuan' => 'liter',
                'harga' => 5000,
                'aktif' => true,
                'harga_diperbarui_at' => now(),
            ],
            [
                'nama' => 'Besi / Logam Campuran',
                'satuan' => 'kg',
                'harga' => 4500,
                'aktif' => false, // contoh data nonaktif, tidak muncul di dropdown setoran aktif
                'harga_diperbarui_at' => now(),
            ],
        ];

        foreach ($items as $item) {
            JenisSampah::updateOrCreate(
                ['nama' => $item['nama']], // pakai 'nama' karena di migration bersifat unique
                $item
            );
        }
    }
}