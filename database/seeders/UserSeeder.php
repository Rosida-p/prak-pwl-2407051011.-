<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\UserModel;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // DOSEN
        $dosen = UserModel::firstOrCreate(
            ['email' => 'dosen@gmail.com'],
            [
                'name' => 'DosenIlkomp',
                'npm' => '1234567890',
                'kelas_id' => Kelas::where('nama_kelas', 'B')->first()->id,
                'password' => Hash::make('123456'),
            ]
        );

        $dosen->assignRole('dosen');


        // MAHASISWA
        $mahasiswa = UserModel::firstOrCreate(
            ['email' => 'mahasiswa@gmail.com'],
            [
                'name' => 'MahasiswaIlkomp',
                'npm' => '1234567891',
                'kelas_id' => Kelas::where('nama_kelas', 'A')->first()->id,
                'password' => Hash::make('123456'),
            ]
        );

        $mahasiswa->assignRole('mahasiswa');


        // DATA TAMBAHAN
        $users = [
            [
                'name' => 'Rosida Purnala Sari',
                'email' => 'rosida@gmail.com',
                'password' => Hash::make('123456'),
                'npm' => '2407051011',
                'kelas_id' => Kelas::where('nama_kelas', 'A')->first()->id
            ]
        ];

        foreach ($users as $user) {
            UserModel::create($user);
        }
    }
}