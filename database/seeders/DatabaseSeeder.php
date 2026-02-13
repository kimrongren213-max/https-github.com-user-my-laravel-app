<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. បង្កើត User (Admin)
        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin'
        ]);

        // 2. បង្កើត Categories
        DB::table('categories')->insert([
            ['name' => 'Drinks', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Snacks', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Beauty', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. បង្កើត Suppliers
        DB::table('suppliers')->insert([
            ['name' => 'Coca-Cola Company', 'phone' => '012345678', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Angkor Dairy', 'phone' => '098765432', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}