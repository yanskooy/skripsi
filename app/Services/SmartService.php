<?php

namespace App\Services;

use App\Models\Pegawai;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\HasilPenilaian;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SmartService
{
    /**
     * Proses perhitungan SMART untuk periode tertentu
     */
    public static function processSmart($periode = null)
    {
        if (!$periode) {
            $periode = Carbon::now()->format('Y-m');
        }
        
        // Pastikan format periode konsisten (Y-m-01 untuk date)
        $periodeDate = Carbon::createFromFormat('Y-m', $periode)->format('Y-m-01');

        // Ambil semua kriteria aktif
        $kriteriaList = Kriteria::where('is_active', true)->get();
        
        if ($kriteriaList->isEmpty()) {
            throw new \Exception('Tidak ada kriteria aktif. Silakan tambahkan kriteria terlebih dahulu.');
        }

        // Normalisasi bobot
        $totalBobot = $kriteriaList->sum('bobot');
        $normalizedWeights = [];
        
        foreach ($kriteriaList as $kriteria) {
            $normalizedWeights[$kriteria->id_kriteria] = $totalBobot > 0 
                ? $kriteria->bobot / $totalBobot 
                : 0;
        }

        // Ambil semua pegawai aktif
        $pegawaiList = Pegawai::where('status_kepegawaian', 'aktif')
            ->orderBy('nama', 'asc')
            ->get();
        
        if ($pegawaiList->isEmpty()) {
            throw new \Exception('Tidak ada pegawai aktif. Silakan tambahkan pegawai terlebih dahulu.');
        }
        
        // Log untuk debugging
        \Log::info('SmartService: Processing SMART', [
            'periode' => $periode,
            'total_pegawai_aktif' => $pegawaiList->count(),
            'pegawai_ids' => $pegawaiList->pluck('id_pegawai')->toArray(),
            'pegawai_names' => $pegawaiList->pluck('nama')->toArray(),
        ]);

        $results = [];

        DB::beginTransaction();
        try {
            foreach ($pegawaiList as $pegawai) {
                // Ambil semua penilaian pegawai untuk periode ini
                // Periode di database disimpan sebagai date (Y-m-01), tapi kita query dengan Y-m
                $penilaianList = Penilaian::where('pegawai_id', $pegawai->id_pegawai)
                    ->whereYear('periode', Carbon::createFromFormat('Y-m', $periode)->year)
                    ->whereMonth('periode', Carbon::createFromFormat('Y-m', $periode)->month)
                    ->get()
                    ->keyBy('kriteria_id');

                // Hitung nilai akhir SMART
                $nilaiAkhir = 0;
                $detailPerhitungan = [];

                foreach ($kriteriaList as $kriteria) {
                    $penilaian = $penilaianList->get($kriteria->id_kriteria);
                    
                    if (!$penilaian) {
                        // Jika tidak ada penilaian, nilai = 0
                        $nilai = 0;
                    } else {
                        $nilai = $penilaian->nilai;
                    }

                    // Normalisasi nilai berdasarkan skala kriteria
                    $nilaiNormalized = self::normalizeNilai($nilai, $kriteria->skala_min, $kriteria->skala_max, $kriteria->sifat);

                    // Hitung kontribusi kriteria
                    $kontribusi = $normalizedWeights[$kriteria->id_kriteria] * $nilaiNormalized;
                    $nilaiAkhir += $kontribusi;

                    $detailPerhitungan[] = [
                        'kriteria' => $kriteria->nama_kriteria,
                        'bobot' => $kriteria->bobot,
                        'bobot_normalized' => $normalizedWeights[$kriteria->id_kriteria],
                        'nilai' => $nilai,
                        'nilai_normalized' => $nilaiNormalized,
                        'kontribusi' => $kontribusi,
                    ];
                }

                // Simpan atau update hasil
                // Gunakan periodeDate untuk match dengan format database (Y-m-01)
                // Cari dulu apakah sudah ada (gunakan whereYear dan whereMonth untuk memastikan match)
                $hasil = HasilPenilaian::where('pegawai_id', $pegawai->id_pegawai)
                    ->whereYear('periode', Carbon::createFromFormat('Y-m', $periode)->year)
                    ->whereMonth('periode', Carbon::createFromFormat('Y-m', $periode)->month)
                    ->first();
                
                if ($hasil) {
                    // Update jika sudah ada
                    $hasil->update([
                        'nilai_akhir' => round($nilaiAkhir, 4),
                        'detail_perhitungan' => json_encode($detailPerhitungan),
                        'diproses_pada' => Carbon::now(),
                    ]);
                } else {
                    // Create jika belum ada (gunakan periodeDate untuk insert)
                    $hasil = HasilPenilaian::create([
                        'pegawai_id' => $pegawai->id_pegawai,
                        'periode' => $periodeDate,
                        'nilai_akhir' => round($nilaiAkhir, 4),
                        'detail_perhitungan' => json_encode($detailPerhitungan),
                        'diproses_pada' => Carbon::now(),
                    ]);
                }

                $results[] = [
                    'pegawai' => $pegawai,
                    'nilai_akhir' => $nilaiAkhir,
                    'hasil' => $hasil,
                ];
            }

            // Update ranking (gunakan periodeDate untuk query)
            self::updateRanking($periodeDate);

            DB::commit();

            return [
                'success' => true,
                'periode' => $periode,
                'total_pegawai' => count($results),
                'results' => $results,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Normalisasi nilai berdasarkan skala dan sifat kriteria
     */
    private static function normalizeNilai($nilai, $skalaMin, $skalaMax, $sifat)
    {
        if ($skalaMax == $skalaMin) {
            return 1; // Jika skala sama, return 1
        }

        // Normalisasi ke range 0-1
        $normalized = ($nilai - $skalaMin) / ($skalaMax - $skalaMin);

        // Untuk kriteria cost, nilai lebih kecil lebih baik (inverse)
        if ($sifat === 'cost') {
            $normalized = 1 - $normalized;
        }

        // Pastikan dalam range 0-1
        return max(0, min(1, $normalized));
    }

    /**
     * Update ranking berdasarkan nilai akhir
     */
    private static function updateRanking($periode)
    {
        // Periode bisa berupa Y-m-01 (date) atau Y-m (string)
        // Handle kedua format
        if (strlen($periode) === 7) {
            // Format Y-m, convert ke Y-m-01
            $periode = Carbon::createFromFormat('Y-m', $periode)->format('Y-m-01');
        }
        
        $hasilList = HasilPenilaian::where('periode', $periode)
            ->orderBy('nilai_akhir', 'desc')
            ->get();

        $ranking = 1;
        foreach ($hasilList as $hasil) {
            // Tentukan status bonus (contoh: top 30% dapat bonus)
            $totalPegawai = $hasilList->count();
            $persentaseRanking = ($ranking / $totalPegawai) * 100;
            
            $statusBonus = $persentaseRanking <= 30 ? 'layak' : 'tidak_layak';

            $hasil->update([
                'ranking' => $ranking,
                'status_bonus' => $statusBonus,
            ]);

            $ranking++;
        }
    }

    /**
     * Get statistik perhitungan untuk periode tertentu
     */
    public static function getStatistik($periode = null)
    {
        if (!$periode) {
            $periode = Carbon::now()->format('Y-m');
        }
        
        // Convert periode ke format date jika perlu
        if (strlen($periode) === 7) {
            // Format Y-m, convert ke Y-m-01 untuk query
            $periodeDate = Carbon::createFromFormat('Y-m', $periode)->format('Y-m-01');
        } else {
            $periodeDate = $periode;
        }

        $hasilList = HasilPenilaian::where('periode', $periodeDate)
            ->with('pegawai')
            ->orderBy('ranking', 'asc')
            ->get();

        $totalPegawai = $hasilList->count();
        $layakBonus = $hasilList->where('status_bonus', 'layak')->count();
        $tidakLayakBonus = $hasilList->where('status_bonus', 'tidak_layak')->count();

        return [
            'periode' => $periode,
            'total_pegawai' => $totalPegawai,
            'layak_bonus' => $layakBonus,
            'tidak_layak_bonus' => $tidakLayakBonus,
            'nilai_tertinggi' => $hasilList->max('nilai_akhir'),
            'nilai_terendah' => $hasilList->min('nilai_akhir'),
            'nilai_rata_rata' => $hasilList->avg('nilai_akhir'),
        ];
    }
}

