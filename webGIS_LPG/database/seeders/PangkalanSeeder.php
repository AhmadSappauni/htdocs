<?php

namespace Database\Seeders;

use App\Models\Pangkalan;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PangkalanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pangkalan::insert([
            [
                'nama_pangkalan' => 'Pangkalan LPG 1',
                'alamat' => 'Banjarmasin',
                'kecamatan' => '—',
                'latitude' => -3.3025921416436934,
                'longitude'=> 114.58563371177942,
                'stok_lpg' => 40,
            ],
            [
                'nama_pangkalan' => 'Pangkalan LPG 2',
                'alamat' => 'Banjarmasin',
                'kecamatan' => '—',
                'latitude' => -3.303620398793288,
                'longitude'=> 114.58593411917946,
                'stok_lpg' => 55,
            ],
            [
                'nama_pangkalan' => 'Pangkalan LPG 3',
                'alamat' => 'Banjarmasin',
                'kecamatan' => '—',
                'latitude' => -3.3001500266461976,
                'longitude'=> 114.58267255312208,
                'stok_lpg' => 30,
            ],
        ]);
    }
}
