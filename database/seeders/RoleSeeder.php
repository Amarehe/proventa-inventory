<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create([
            'role' => 'Administrator',
        ]);
        Role::create([
            'role' => 'Admin Support',
        ]);
        Role::create([
            'role' => 'Kepala Gudang',
        ]);
    }
}
