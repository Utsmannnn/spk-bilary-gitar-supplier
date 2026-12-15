<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BilaryGitarSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Akun Admin & Akun Karyawan Bawaan
        DB::table('users')->insert([
            [
                'name'       => 'Admin Bilary Gitar',
                'email'      => 'admin@bilarygitar.com',
                'password'   => Hash::make('password123'),
                'role'       => 'admin',
                'jabatan'    => 'Manajer Pengadaan & Produksi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Rizky Pratama',
                'email'      => 'karyawan@bilarygitar.com',
                'password'   => Hash::make('password123'),
                'role'       => 'karyawan',
                'jabatan'    => 'Staff Pengadaan & Gudang',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 1. Data 5 Kriteria
        DB::table('kriterias')->insert([
            ['id' => 1, 'kode' => 'C1', 'nama' => 'Waktu Pengiriman (Hari)', 'tipe' => 'Cost', 'bobot_awal' => 100],
            ['id' => 2, 'kode' => 'C2', 'nama' => 'Kualitas Material Gitar', 'tipe' => 'Benefit', 'bobot_awal' => 90],
            ['id' => 3, 'kode' => 'C3', 'nama' => 'Harga Komponen (Rp)', 'tipe' => 'Cost', 'bobot_awal' => 80],
            ['id' => 4, 'kode' => 'C4', 'nama' => 'Garansi & Penanganan Retur', 'tipe' => 'Benefit', 'bobot_awal' => 70],
            ['id' => 5, 'kode' => 'C5', 'nama' => 'Kapasitas Pasokan', 'tipe' => 'Benefit', 'bobot_awal' => 60],
        ]);

        // 2. Data 5 Alternatif Supplier Riil
        DB::table('alternatifs')->insert([
            ['id' => 1, 'kode' => 'A1', 'nama_supplier' => 'Pusat Gitar Solo Mesem'],
            ['id' => 2, 'kode' => 'A2', 'nama_supplier' => 'Gitar Cak Bi'],
            ['id' => 3, 'kode' => 'A3', 'nama_supplier' => 'Hasan Pulo Gitar'],
            ['id' => 4, 'kode' => 'A4', 'nama_supplier' => 'Sluit Eko Gitar'],
            ['id' => 5, 'kode' => 'A5', 'nama_supplier' => 'Gitar Ganden'],
        ]);

        // 3. Matriks Nilai Riil (Sesuai Excel)
        $matriks = [
            1 => [12, 4, 280000, 4, 1],
            2 => [5,  3, 255000, 5, 5],
            3 => [7,  2, 270000, 3, 3],
            4 => [6,  3, 260000, 2, 3],
            5 => [10, 2, 275000, 3, 2],
        ];

        $penilaians = [];
        foreach ($matriks as $altId => $nilaiKriteria) {
            foreach ($nilaiKriteria as $index => $nilai) {
                $penilaians[] = [
                    'alternatif_id' => $altId,
                    'kriteria_id'   => $index + 1,
                    'nilai'         => $nilai,
                ];
            }
        }
        DB::table('penilaians')->insert($penilaians);
    }
}