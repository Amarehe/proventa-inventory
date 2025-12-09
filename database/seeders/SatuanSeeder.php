<?php

namespace Database\Seeders;

use App\Models\Satuan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SatuanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Satuan::create([
            'nm_satuan' => 'Roll',
        ]);
        Satuan::create([
            'nm_satuan' => 'Set',
        ]);
        Satuan::create([
            'nm_satuan' => 'Pieces',
        ]);
    }
}
