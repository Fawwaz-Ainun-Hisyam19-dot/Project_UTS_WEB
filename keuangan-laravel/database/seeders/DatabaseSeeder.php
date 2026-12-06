<?php

namespace Database\Seeders;

use App\Models\Dompet;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@keuangan.test'],
            [
                'name' => 'Admin Keuangan',
                'password' => Hash::make('password123'),
            ]
        );

        $daftarKategori = [
            ['nama' => 'Uang saku', 'tipe' => 'pemasukan'],
            ['nama' => 'Gaji', 'tipe' => 'pemasukan'],
            ['nama' => 'Lainnya', 'tipe' => 'pemasukan'],
            ['nama' => 'Makan', 'tipe' => 'pengeluaran'],
            ['nama' => 'Transport', 'tipe' => 'pengeluaran'],
            ['nama' => 'Pendidikan', 'tipe' => 'pengeluaran'],
            ['nama' => 'Hiburan', 'tipe' => 'pengeluaran'],
            ['nama' => 'Tagihan', 'tipe' => 'pengeluaran'],
        ];

        foreach ($daftarKategori as $item) {
            Kategori::firstOrCreate($item);
        }

        $daftarDompet = [
            ['nama' => 'Tunai', 'saldo_awal' => 0],
            ['nama' => 'Rekening bank', 'saldo_awal' => 0],
        ];

        foreach ($daftarDompet as $dompet) {
            Dompet::firstOrCreate(
                ['nama' => $dompet['nama']],
                ['saldo_awal' => $dompet['saldo_awal']]
            );
        }
    }
}
