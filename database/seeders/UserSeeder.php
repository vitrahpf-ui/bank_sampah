<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');
        $hasIsActive = Schema::hasColumn('users', 'is_active');
        $hasSaldo = Schema::hasColumn('users', 'saldo');

        $users = [
            // Admin utama
            [
                'name' => 'Administrator',
                'email' => 'admin@gmail.com',
                'role' => 'admin',
                'no_hp' => '081234567890',
                'alamat' => 'Bogor',
                'saldo' => 0,
            ],

            // Petugas utama + tambahan dummy
            [
                'name' => 'Petugas',
                'email' => 'petugas@gmail.com',
                'role' => 'petugas',
                'no_hp' => '081234567891',
                'alamat' => 'Bogor',
                'saldo' => 0,
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.petugas@sampahpay.test',
                'role' => 'petugas',
                'no_hp' => '081234567893',
                'alamat' => 'Bogor',
                'saldo' => 0,
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti.petugas@sampahpay.test',
                'role' => 'petugas',
                'no_hp' => '081234567894',
                'alamat' => 'Bogor',
                'saldo' => 0,
            ],

            // Nasabah utama + tambahan dummy
            [
                'name' => 'Nasabah',
                'email' => 'nasabah@gmail.com',
                'role' => 'nasabah',
                'no_hp' => '081234567892',
                'alamat' => 'Bogor',
                'saldo' => 50000,
            ],
            [
                'name' => 'Siti Rahma',
                'email' => 'siti.rahma@sampahpay.test',
                'role' => 'nasabah',
                'no_hp' => '081234567895',
                'alamat' => 'Bogor',
                'saldo' => 45500,
            ],
            [
                'name' => 'Andi Pratama',
                'email' => 'andi.pratama@sampahpay.test',
                'role' => 'nasabah',
                'no_hp' => '081234567896',
                'alamat' => 'Bogor',
                'saldo' => 32000,
            ],
            [
                'name' => 'Rina Lestari',
                'email' => 'rina.lestari@sampahpay.test',
                'role' => 'nasabah',
                'no_hp' => '081234567897',
                'alamat' => 'Bogor',
                'saldo' => 120000,
            ],
        ];

        foreach ($users as $data) {
            $payload = [
                'name' => $data['name'],
                'role' => $data['role'],
                'password' => $password,
                'no_hp' => $data['no_hp'],
                'alamat' => $data['alamat'],
            ];

            if ($hasIsActive) {
                $payload['is_active'] = 1;
            }

            if ($hasSaldo) {
                $payload['saldo'] = $data['saldo'];
            }

            User::updateOrCreate(
                ['email' => $data['email']],
                $payload
            );
        }
    }
}