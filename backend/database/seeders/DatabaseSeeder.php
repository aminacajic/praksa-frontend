<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@sport.ba'],
            [
                'name' => 'Glavni admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'user@sport.ba'],
            [
                'name' => 'Obični korisnik',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );

        $this->call([
            PocetniPodaciSeeder::class,
        ]);
    }
}
