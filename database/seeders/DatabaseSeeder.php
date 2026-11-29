<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // --- ADMIN (hanya admin yang bisa masuk ke dashboard) ---
        if (! User::where('email', 'admin@seralyn.com')->exists()) {
            User::create([
                'nama'     => 'Administrator SERALYN',
                'email'    => 'admin@seralyn.com',
                'no_telepon' => '081234567890',
                'password' => Hash::make('AdminSeralyn123!'),
                'role'     => 'admin',
            ]);
        }

        // Test / demo customer
        if (! User::where('email', 'test@example.com')->exists()) {
            User::create([
                'nama'       => 'Test User',
                'email'      => 'test@example.com',
                'no_telepon' => '081234567890',
                'password'   => Hash::make('password'),
                'role'       => 'customer',
            ]);
        }
    }
}
