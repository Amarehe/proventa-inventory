<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Supplier::create([
            'nama' => 'ANTICOR TECHNOLOGIES LLC',
            'email' => 'chalov@tial.ru',
            'alamat' => 'NEO-GEO, Office 119, Block C, 17, Butlerova Str., Moscow, 117342, Rusia',
            'no_telp' => '74959747008',
            'contact_person' => 'Andrew G. Chalov',
        ]);
        
    }
}
