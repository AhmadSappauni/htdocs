<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Bos
        User::updateOrCreate(
            ['email' => 'bos@example.com'],
            [
                'name' => 'Bos',
                'password' => Hash::make('password'),
                'role' => 'bos',
            ]
        );

        //Karyawan
        User::updateOrCreate(
            ['email' => 'karyawan@example.com'],
            [
                'name' => 'Karyawan',
                'password' => Hash::make('password'),
                'role' => 'karyawan',
            ]
        );
    }
}
