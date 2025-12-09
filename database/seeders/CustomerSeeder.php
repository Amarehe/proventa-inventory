<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'nama' => 'PT. Panca Indah Jayamahe',
            'email' => 'panca@jayamahe.com',
            'alamat' => 'Jakarta',
            'no_telepon' => '08581624823',
            'contact_person' => 'Teguh Suprianto',
        ]);
        Customer::create([
            'nama' => 'PT. Megah Karya Tika Pratama',
            'email' => 'megah@mktp.com',
            'alamat' => 'Bogor',
            'no_telepon' => '08576543312',
            'contact_person' => 'Jayadi Pratama',
        ]);
        Customer::create([
            'nama' => 'PT. Bumi Krakatau Persada',
            'email' => 'bumipersada@krakatau.com',
            'alamat' => 'Cikarang',
            'no_telepon' => '08123476394',
            'contact_person' => 'Yudistira',
        ]);
        Customer::create([
            'nama' => 'PT. Technobend Indonesia',
            'email' => 'techno@technobend.com',
            'alamat' => 'Bekasi',
            'no_telepon' => '08581745674',
            'contact_person' => 'ALif Chandra',
        ]);
        Customer::create([
            'nama' => 'PT. Bejo Jaya Mandiri',
            'email' => 'bejo@bjm.com',
            'alamat' => 'Semarang',
            'no_telepon' => '08598371245',
            'contact_person' => 'Eko Budiarto',
        ]);
    }
}
