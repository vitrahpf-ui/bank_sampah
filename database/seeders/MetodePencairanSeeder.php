<?php

namespace Database\Seeders;

use App\Models\MetodePencairan;
use Illuminate\Database\Seeder;

class MetodePencairanSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            'OVO',
            'GoPay',
            'DANA',
            'BCA',
            'BRI',
            'BNI',
            'Mandiri',
        ];

        foreach ($items as $nama) {
            MetodePencairan::firstOrCreate(
                ['nama' => $nama],
                ['aktif' => true]
            );
        }
    }
}