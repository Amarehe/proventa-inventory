<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kategori::create([
            'nm_kategori' => 'Tial M80',
        ]);
        Kategori::create([
            'nm_kategori' => 'Tial NNB',
        ]);
        Kategori::create([
            'nm_kategori' => 'EPOXY PRIMER',
        ]);
        Kategori::create([
            'nm_kategori' => 'Closure Patch',
        ]);
        Kategori::create([
            'nm_kategori' => 'Repair Coating',
        ]);
        Kategori::create([
            'nm_kategori' => 'Application Tools',
        ]);
        
    }
}
