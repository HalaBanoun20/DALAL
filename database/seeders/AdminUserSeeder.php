<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@dalal23.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '+1 234 567 890',
            'address' => '123 Luxury Avenue, New York, NY 10001',
        ]);

        User::create([
            'name' => 'John Customer',
            'email' => 'customer@dalal23.com',
            'password' => Hash::make('customer123'),
            'role' => 'customer',
            'phone' => '+1 987 654 321',
            'address' => '456 Main Street, Los Angeles, CA 90001',
        ]);
    }
}
