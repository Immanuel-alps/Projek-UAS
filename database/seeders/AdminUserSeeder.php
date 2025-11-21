<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan tidak ada duplikasi username
        if (DB::table('users')->where('username', 'admin')->doesntExist()) {
            DB::table('users')->insert([
                'username' => 'admin',
                'name' => 'Admin Utama',
                // Password 'admin123'
                'password' => Hash::make('admin123'), 
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}