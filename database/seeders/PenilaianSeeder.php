<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use App\Models\Pegawai;
use App\Models\Penilaian;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PenilaianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $pegawaiList = Pegawai::all();
        $kriteriaList = Kriteria::where('is_active', true)->orderBy('urutan')->get();

        if ($pegawaiList->isEmpty() || $kriteriaList->isEmpty()) {
            if ($this->command) {
                $this->command->warn('PenilaianSeeder: Pastikan pegawai dan kriteria sudah tersedia.');
            }
            return;
        }

        $periods = [
            Carbon::now()->subMonths(1)->startOfMonth(),
            Carbon::now()->startOfMonth(),
        ];

        foreach ($periods as $periode) {
            foreach ($pegawaiList as $pegawai) {
                foreach ($kriteriaList as $kriteria) {
                    $nilai = $this->generateNilai($kriteria->skala_min, $kriteria->skala_max);

                    Penilaian::updateOrCreate(
                        [
                            'pegawai_id' => $pegawai->id_pegawai,
                            'kriteria_id' => $kriteria->id_kriteria,
                            'periode' => $periode->format('Y-m-d'),
                        ],
                        [
                            'nilai' => $nilai,
                            'catatan' => 'Nilai otomatis periode ' . $periode->format('F Y'),
                        ]
                    );
                }
            }
        }
    }

    private function generateNilai(int $min, int $max): float
    {
        if ($min === $max) {
            return (float) $min;
        }

        return round(mt_rand($min * 100, $max * 100) / 100, 2);
    }
}

