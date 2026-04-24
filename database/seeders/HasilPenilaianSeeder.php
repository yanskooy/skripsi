<?php

namespace Database\Seeders;

use App\Models\HasilPenilaian;
use App\Models\Kriteria;
use App\Models\Pegawai;
use App\Models\Penilaian;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class HasilPenilaianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $kriteriaList = Kriteria::where('is_active', true)->orderBy('urutan')->get();
        $totalBobot = $kriteriaList->sum('bobot');

        if ($kriteriaList->isEmpty() || $totalBobot <= 0) {
            if ($this->command) {
                $this->command->warn('HasilPenilaianSeeder: Kriteria belum tersedia atau bobot 0.');
            }
            return;
        }

        $periodeList = Penilaian::select('periode')->distinct()->pluck('periode');
        if ($periodeList->isEmpty()) {
            $periodeList = collect([Carbon::now()->startOfMonth()->format('Y-m-d')]);
        }

        foreach ($periodeList as $periode) {
            $results = $this->calculatePeriode($periode, $kriteriaList, $totalBobot);

            $ranking = 1;
            foreach ($results as $result) {
                HasilPenilaian::updateOrCreate(
                    [
                        'pegawai_id' => $result['pegawai']->id_pegawai,
                        'periode' => $periode,
                    ],
                    [
                        'nilai_akhir' => $result['nilai_akhir'],
                        'ranking' => $ranking,
                        'status_bonus' => $result['nilai_akhir'] >= 0.7 ? 'layak' : 'tidak_layak',
                        'rekomendasi' => $result['nilai_akhir'] >= 0.7
                            ? 'Direkomendasikan menerima bonus'
                            : 'Perlu peningkatan performa',
                        'detail_perhitungan' => $result['detail'],
                        'diproses_pada' => now(),
                    ]
                );

                $ranking++;
            }
        }
    }

    private function calculatePeriode(string $periode, $kriteriaList, float $totalBobot): array
    {
        $periodeDate = Carbon::parse($periode)->format('Y-m-d');
        $pegawaiList = Pegawai::all();
        $results = [];

        foreach ($pegawaiList as $pegawai) {
            $penilaian = Penilaian::with('kriteria')
                ->where('pegawai_id', $pegawai->id_pegawai)
                ->where('periode', $periodeDate)
                ->get();

            if ($penilaian->isEmpty()) {
                continue;
            }

            $detail = [];
            $nilaiAkhir = 0;

            foreach ($penilaian as $nilai) {
                $kriteria = $nilai->kriteria;
                if (!$kriteria) {
                    continue;
                }

                $bobotNormalized = $kriteria->bobot / $totalBobot;
                $nilaiNormalized = $this->normalizeNilai($nilai->nilai, $kriteria);
                $kontribusi = $bobotNormalized * $nilaiNormalized;
                $nilaiAkhir += $kontribusi;

                $detail[] = [
                    'kriteria' => $kriteria->nama_kriteria,
                    'bobot' => $kriteria->bobot,
                    'bobot_normalized' => round($bobotNormalized, 4),
                    'nilai' => $nilai->nilai,
                    'nilai_normalized' => round($nilaiNormalized, 4),
                    'kontribusi' => round($kontribusi, 4),
                ];
            }

            $results[] = [
                'pegawai' => $pegawai,
                'nilai_akhir' => round($nilaiAkhir, 4),
                'detail' => $detail,
            ];
        }

        usort($results, function ($a, $b) {
            return $b['nilai_akhir'] <=> $a['nilai_akhir'];
        });

        return $results;
    }

    private function normalizeNilai(float $nilai, Kriteria $kriteria): float
    {
        $max = max($kriteria->skala_max, 1);
        $min = $kriteria->skala_min;
        $range = max($kriteria->skala_max - $kriteria->skala_min, 1);

        if ($kriteria->sifat === 'benefit') {
            return max(0, min(1, $nilai / $max));
        }

        // cost
        $normalized = 1 - (($nilai - $min) / $range);
        return max(0, min(1, $normalized));
    }
}

