<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Creates the single administrator account used for the demonstration.
     * Safe to run repeatedly: the same email/username is updated in place.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@pickleball.local'],
            [
                'name' => 'Inventory Administrator',
                'username' => 'admin',
                'password' => Hash::make('Pickleball@123'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
