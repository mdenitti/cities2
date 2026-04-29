<?php

namespace Database\Seeders;

use App\Models\City;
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
        User::query()->updateOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Test User',
            'password' => 'password',
        ]);

        collect([
            'Antwerp',
            'Barcelona',
            'Berlin',
            'Brussels',
            'Copenhagen',
            'Ghent',
            'Lisbon',
            'London',
            'Paris',
            'Prague',
            'Rome',
            'Vienna',
        ])->each(function (string $name): void {
            City::query()->firstOrCreate(['name' => $name]);
        });
    }
}
