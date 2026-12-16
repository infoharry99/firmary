<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'azeem@firmery.co.uk'],
            [
                'name' => 'Firmery Admin',
                'password' => Hash::make('FirmeryAdmin2026!'),
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            InsightSeeder::class,
        ]);
    }
}
