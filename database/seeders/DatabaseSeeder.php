<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Services
        $services = [
            ['name' => 'Administrasi', 'is_active' => true],
            ['name' => 'BK (Bimbingan Konseling)', 'is_active' => true],
            ['name' => 'Kepala Sekolah', 'is_active' => true],
            ['name' => 'TU (Tata Usaha)', 'is_active' => true],
            ['name' => 'Lainnya', 'is_active' => true],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate($service);
        }

        // Seed Users
        $users = [
            [
                'name' => 'Admin Sekolah',
                'email' => 'admin@sekolah.sch.id',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
            ],
            [
                'name' => 'User Demo',
                'email' => 'user@sekolah.sch.id',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
