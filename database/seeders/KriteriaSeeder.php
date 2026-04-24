<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $kriteria = [
            [
                'kode_kriteria' => 'K1',
                'nama_kriteria' => 'Produktivitas',
                'deskripsi' => 'Persentase pemenuhan target penjualan / output kerja.',
                'bobot' => 0.35,
                'sifat' => 'benefit',
                'skala_min' => 0,
                'skala_max' => 100,
                'urutan' => 1,
            ],
            [
                'kode_kriteria' => 'K2',
                'nama_kriteria' => 'Kedisiplinan',
                'deskripsi' => 'Kehadiran dan ketepatan waktu.',
                'bobot' => 0.25,
                'sifat' => 'benefit',
                'skala_min' => 0,
                'skala_max' => 100,
                'urutan' => 2,
            ],
            [
                'kode_kriteria' => 'K3',
                'nama_kriteria' => 'Kualitas Kerja',
                'deskripsi' => 'Penilaian kualitas deliverable dan minim error.',
                'bobot' => 0.25,
                'sifat' => 'benefit',
                'skala_min' => 0,
                'skala_max' => 100,
                'urutan' => 3,
            ],
            [
                'kode_kriteria' => 'K4',
                'nama_kriteria' => 'Biaya Pelatihan',
                'deskripsi' => 'Besaran biaya pembinaan yang dibutuhkan pegawai.',
                'bobot' => 0.15,
                'sifat' => 'cost',
                'skala_min' => 0,
                'skala_max' => 50,
                'urutan' => 4,
            ],
        ];

        foreach ($kriteria as $item) {
            Kriteria::updateOrCreate(
                ['kode_kriteria' => $item['kode_kriteria']],
                $item
            );
        }
    }
}

