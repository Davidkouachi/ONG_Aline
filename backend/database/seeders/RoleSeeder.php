<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {

        DB::table('roles')->insert([
            ['nom' => 'administrateur', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'secretaire', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'comptable', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'commercial', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'juriste', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}