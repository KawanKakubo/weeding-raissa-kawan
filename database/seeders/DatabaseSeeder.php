<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->isProduction()) {
            $this->call(RsvpDemoSeeder::class);
        }

        User::query()->firstOrCreate(
            ['email' => 'kawan@casamento.local'],
            ['name' => 'Kawan', 'password' => 'casamento123']
        );

        User::query()->firstOrCreate(
            ['email' => 'raissa@casamento.local'],
            ['name' => 'Raissa', 'password' => 'casamento123']
        );

        User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => 'password']
        );
    }
}
