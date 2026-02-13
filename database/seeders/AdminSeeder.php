<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // បង្កើត Admin មួយ
        User::create([
            'name' => 'Super Admin',
            'email' => 'navyshopadmin@gmail.com',
            'password' => Hash::make('12345678'), // លេខសម្ងាត់
            'role' => 'admin', // សំខាន់ណាស់! ត្រូវដាក់ admin
        ]);
        
        // បង្កើត User ធម្មតាមួយ (សម្រាប់តេស្ត)
        User::create([
            'name' => 'Normal User',
            'email' => 'navyshop@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'customer',
        ]);
    }
}