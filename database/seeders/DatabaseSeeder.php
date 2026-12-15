<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator FasTrack',
                'email' => 'admin@fastrack.local',
                'password' => Hash::make('FasTrack2026!'),
            ]
        );
    }
}

