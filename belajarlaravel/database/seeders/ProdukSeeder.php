<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::insert([
        [
            'name' => 'Gula pasir 1KG',
            'price' => 65000
        ],
        [
            'name' => 'Minyak goreng 2L',
            'price' => 32000
        ],
        [
            'name' => 'Mie instan',
            'price' => 3000
        ],
        [
            'name' => 'Telur ayam 1 kg',
            'price' => 28000
        ],
        ]);
    }
}