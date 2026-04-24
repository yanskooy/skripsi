<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Karyawan;
use Illuminate\Support\Facades\DB;

class CleanDuplicateKaryawan extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'karyawan:clean-duplicates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membersihkan data karyawan duplikat berdasarkan username';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Memeriksa data karyawan duplikat...');
        
        // Ambil semua karyawan dengan role karyawan
        $karyawanList = Karyawan::where('role', 'karyawan')->get();
        
        // Kelompokkan berdasarkan username
        $grouped = $karyawanList->groupBy('username');
        
        $duplikatCount = 0;
        $deletedCount = 0;
        
        foreach ($grouped as $username => $karyawanGroup) {
            if ($karyawanGroup->count() > 1) {
                $duplikatCount++;
                $this->warn("Username '{$username}' memiliki {$karyawanGroup->count()} data duplikat");
                
                // Ambil yang pertama (terlama) sebagai data utama
                $mainKaryawan = $karyawanGroup->sortBy('id_karyawan')->first();
                $this->info("  - Mempertahankan: ID {$mainKaryawan->id_karyawan} - {$mainKaryawan->nama}");
                
                // Hapus yang lainnya
                $duplikat = $karyawanGroup->where('id_karyawan', '!=', $mainKaryawan->id_karyawan);
                foreach ($duplikat as $dup) {
                    $this->line("  - Menghapus: ID {$dup->id_karyawan} - {$dup->nama}");
                    $dup->delete();
                    $deletedCount++;
                }
            }
        }
        
        if ($duplikatCount == 0) {
            $this->info('Tidak ada data duplikat ditemukan.');
        } else {
            $this->info("\nSelesai! {$duplikatCount} username duplikat ditemukan, {$deletedCount} data duplikat dihapus.");
        }
        
        // Tampilkan total karyawan setelah pembersihan
        $totalKaryawan = Karyawan::where('role', 'karyawan')->count();
        $this->info("Total karyawan aktif: {$totalKaryawan}");
        
        return 0;
    }
}
