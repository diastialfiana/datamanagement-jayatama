<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Hapus data lama jika ada
        DB::table('users')->delete();

        // Super Admin (hanya dibuat melalui seeder/database)
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin'
        ]);

        // Contoh User Biasa 1
        User::create([
            'name' => 'User Demo',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user'
        ]);

        // Contoh User Biasa 2
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user'
        ]);

        // Contoh User Biasa 3
        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user'
        ]);

        // Buat beberapa user dummy tambahan
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name' => 'User ' . $i,
                'email' => 'user' . $i . '@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user'
            ]);
        }

        $this->command->info('Users seeded successfully!');
        $this->command->info('Super Admin: admin@example.com / password123');
        $this->command->info('Demo User: user@example.com / password123');
    }
}