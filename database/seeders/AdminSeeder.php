<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Admin kullanıcı oluştur
        User::create([
            'name' => 'admin',
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@eticaret.com',
            'phone' => '05551234567',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Test müşteri kullanıcı oluştur
        User::create([
            'name' => 'musteri',
            'first_name' => 'Test',
            'last_name' => 'Müşteri',
            'email' => 'musteri@test.com',
            'phone' => '05559876543',
            'password' => Hash::make('musteri123'),
            'role' => 'customer',
        ]);
    }
}
