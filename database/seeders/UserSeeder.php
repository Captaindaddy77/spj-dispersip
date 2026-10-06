<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrator SPJ',
                'email' => 'admin@dispersip.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
            ],
            [
                'name' => 'Petugas Verifikator',
                'email' => 'verifikator@dispersip.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_VERIFIKATOR,
            ],
            [
                'name' => 'Bendahara Pengeluaran',
                'email' => 'bendahara@dispersip.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_BENDAHARA,
            ],
            [
                'name' => 'Bidang Sekretariat',
                'email' => 'sekretariat@dispersip.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_SEKRETARIAT,
            ],
            [
                'name' => 'Bidang BINWAS',
                'email' => 'binwas@dispersip.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_BINWAS,
            ],
            [
                'name' => 'Bidang Pengelolaan Kearsipan',
                'email' => 'pengelolaan@dispersip.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_PENGELOLAAN_KEARSIPAN,
            ],
            [
                'name' => 'Bidang PPKM',
                'email' => 'ppkm@dispersip.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_PPKM,
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}
