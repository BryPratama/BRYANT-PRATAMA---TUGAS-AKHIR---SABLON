<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
 
        DB::table('users')->insert([
            'id_pengguna' => '001', 
            'name' => 'Staf Administrasi',
            'username' => 'admin_ak',
            'email' => 'ak@sablon.com',
            'password' => Hash::make('123'),
            'role' => 'ak',
            'created_at' => now(), 'updated_at' => now(),
        ]);


        DB::table('users')->insert([
            'id_pengguna' => 'OWN-001', 
            'name' => 'Bryant Verstappen',
            'username' => 'RB16B',
            'email' => 'bryant@sablon.com',
            'password' => Hash::make('333'),
            'role' => 'pemilik',
            'created_at' => now(), 'updated_at' => now(),
        ]);


        DB::table('users')->insert([
            'id_pengguna' => '002', 
            'name' => 'Staf Produksi',
            'username' => 'produksi',
            'email' => 'pq@sablon.com',
            'password' => Hash::make('123'),
            'role' => 'pq',
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}