<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $pegawaiList = [
            ['nama' => 'Alya Pratama', 'jabatan' => 'Sales Executive', 'divisi' => 'Penjualan'],
            ['nama' => 'Bima Santoso', 'jabatan' => 'Account Officer', 'divisi' => 'Kemitraan'],
            ['nama' => 'Chandra Wibowo', 'jabatan' => 'Customer Success', 'divisi' => 'Layanan'],
            ['nama' => 'Dewi Anggraini', 'jabatan' => 'Marketing Specialist', 'divisi' => 'Pemasaran'],
            ['nama' => 'Eka Lestari', 'jabatan' => 'Operations Analyst', 'divisi' => 'Operasional'],
        ];

        foreach ($pegawaiList as $index => $pegawai) {
            $email = \Illuminate\Support\Str::slug($pegawai['nama'], '.') . '@originalquzzy.test';
            
            // Buat akun user untuk setiap pegawai
            $user = \App\Models\User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $pegawai['nama'],
                    'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                    'role' => 'karyawan',
                ]
            );

            Pegawai::updateOrCreate(
                ['kode_pegawai' => 'PG-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT)],
                array_merge($pegawai, [
                    'user_id' => $user->id,
                    'tanggal_masuk' => now()->subYears(rand(1, 5))->startOfMonth(),
                    'email' => $email,
                    'no_hp' => '08' . rand(1111111111, 9999999999),
                    'status_kepegawaian' => 'aktif',
                ])
            );
        }
    }
}

