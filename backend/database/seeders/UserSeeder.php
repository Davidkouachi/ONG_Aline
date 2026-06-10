<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {   
        DB::table('users')->insert([
            'name' => 'Administrateur',
            'login' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => password_hash('password', PASSWORD_BCRYPT),
            'role_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

    }
}