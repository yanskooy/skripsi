<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = [
            [
                'name' => 'Administrator',
                'email' => 'admin@originalquzzy.test',
                'role' => 'admin',
                'password' => Hash::make('admin123'),
            ],
            [
                'name' => 'Manager HR',
                'email' => 'manager@originalquzzy.test',
                'role' => 'manager',
                'password' => Hash::make('manager123'),
            ],
            [
                'name' => 'Karyawan / Pegawai',
                'email' => 'karyawan@originalquzzy.test',
                'role' => 'karyawan',
                'password' => Hash::make('karyawan123'),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}

