<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
        ]);

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ])->assignRole('Admin');

        User::factory()->create([
            'name' => 'Test UMKM',
            'email' => 'umkm@example.com',
        ])->assignRole('UMKM');

        User::factory()->create([
            'name' => 'Test Verifikator',
            'email' => 'verifikator@example.com',
        ])->assignRole('Verifikator');

        User::factory()->create([
            'name' => 'Test Analis',
            'email' => 'analis@example.com',
        ])->assignRole('Analis');

        User::factory()->create([
            'name' => 'Test Approver',
            'email' => 'approver@example.com',
        ])->assignRole('Approver');
    }
}
