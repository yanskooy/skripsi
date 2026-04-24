<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Karyawan;

class UpdateKaryawanCredentials extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'karyawan:update-credentials';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update username dan password karyawan agar sinkron dengan nama';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Memperbarui username dan password karyawan...');

        // Lokasi kantor default (Jakarta)
        $lokasiKantorLat = -6.2088;
        $lokasiKantorLong = 106.8456;

        // Data lengkap semua karyawan
        $allKaryawanData = [
            // Admin
            [
                'nama' => 'Admin Sistem',
                'jabatan' => 'Administrator',
                'gaji_pokok' => 0,
                'username' => 'adminsistem',
                'password' => 'adminsistem',
                'role' => 'admin',
            ],
            [
                'nama' => 'Randy Nagara',
                'jabatan' => 'Owner',
                'gaji_pokok' => 0,
                'username' => 'randynagara',
                'password' => 'randynagara',
                'role' => 'admin',
            ],
            
            // Karyawan Sales
            [
                'nama' => 'Ali Akong',
                'jabatan' => 'Sales',
                'gaji_pokok' => 5000000,
                'username' => 'aliakong',
                'password' => 'aliakong',
                'role' => 'karyawan',
            ],
            [
                'nama' => 'Sari Indah',
                'jabatan' => 'Sales',
                'gaji_pokok' => 5000000,
                'username' => 'sariindah',
                'password' => 'sariindah',
                'role' => 'karyawan',
            ],
            [
                'nama' => 'Dhemo Anugrah Putra',
                'jabatan' => 'Sales',
                'gaji_pokok' => 5000000,
                'username' => 'dhemoanugrahputra',
                'password' => 'dhemoanugrahputra',
                'role' => 'karyawan',
            ],
            [
                'nama' => 'Dimas Pramuda Putra',
                'jabatan' => 'Sales',
                'gaji_pokok' => 5000000,
                'username' => 'dimaspramudaputra',
                'password' => 'dimaspramudaputra',
                'role' => 'karyawan',
            ],
            [
                'nama' => 'Dewi Lestari',
                'jabatan' => 'Sales',
                'gaji_pokok' => 5000000,
                'username' => 'dewilestari',
                'password' => 'dewilestari',
                'role' => 'karyawan',
            ],
            [
                'nama' => 'Rudi Hartono',
                'jabatan' => 'Sales',
                'gaji_pokok' => 5000000,
                'username' => 'rudihartono',
                'password' => 'rudihartono',
                'role' => 'karyawan',
            ],
            [
                'nama' => 'Maya Sari',
                'jabatan' => 'Sales',
                'gaji_pokok' => 5000000,
                'username' => 'mayasari',
                'password' => 'mayasari',
                'role' => 'karyawan',
            ],
            [
                'nama' => 'Indra Darmawan',
                'jabatan' => 'Sales',
                'gaji_pokok' => 5000000,
                'username' => 'indradarmawan',
                'password' => 'indradarmawan',
                'role' => 'karyawan',
            ],
            [
                'nama' => 'Linda Subandi',
                'jabatan' => 'Sales',
                'gaji_pokok' => 5000000,
                'username' => 'lindasubandi',
                'password' => 'lindasubandi',
                'role' => 'karyawan',
            ],
            
            // Senior Sales
            [
                'nama' => 'Praditiawan',
                'jabatan' => 'Senior Sales',
                'gaji_pokok' => 7000000,
                'username' => 'praditiawan',
                'password' => 'praditiawan',
                'role' => 'karyawan',
            ],
            [
                'nama' => 'Ratna Dewi',
                'jabatan' => 'Senior Sales',
                'gaji_pokok' => 7000000,
                'username' => 'ratnadewi',
                'password' => 'ratnadewi',
                'role' => 'karyawan',
            ],
            
            // Sales Executive
            [
                'nama' => 'Fani Fansuri',
                'jabatan' => 'Sales Executive',
                'gaji_pokok' => 6000000,
                'username' => 'fanifansuri',
                'password' => 'fanifansuri',
                'role' => 'karyawan',
            ],
            [
                'nama' => 'Amira Nuraini',
                'jabatan' => 'Sales Executive',
                'gaji_pokok' => 6000000,
                'username' => 'amiranuraini',
                'password' => 'amiranuraini',
                'role' => 'karyawan',
            ],
        ];

        $updated = 0;
        $created = 0;

        foreach ($allKaryawanData as $data) {
            $karyawan = Karyawan::where('nama', $data['nama'])->first();
            
            if ($karyawan) {
                // Update existing
                $karyawan->username = $data['username'];
                $karyawan->password = $data['password']; // Akan di-hash otomatis oleh mutator
                $karyawan->save();
                
                $this->info("✓ Updated: {$data['nama']} -> username: {$data['username']}");
                $updated++;
            } else {
                // Create new
                $karyawan = new Karyawan();
                $karyawan->nama = $data['nama'];
                $karyawan->jabatan = $data['jabatan'];
                $karyawan->gaji_pokok = $data['gaji_pokok'];
                $karyawan->username = $data['username'];
                $karyawan->password = $data['password']; // Akan di-hash otomatis oleh mutator
                $karyawan->lokasi_kantor_lat = $lokasiKantorLat;
                $karyawan->lokasi_kantor_long = $lokasiKantorLong;
                $karyawan->role = $data['role'];
                $karyawan->save();
                
                $this->info("✓ Created: {$data['nama']} -> username: {$data['username']}");
                $created++;
            }
        }

        $this->info("\nSelesai! Total {$updated} karyawan diperbarui, {$created} karyawan baru ditambahkan.");
        
        return 0;
    }
}
