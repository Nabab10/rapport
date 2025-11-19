<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'nom' => 'Delcom Group',
            'email' => 'infos@delcomgroup-tech.com',
            'password' => Hash::make(value: 'password123@'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
