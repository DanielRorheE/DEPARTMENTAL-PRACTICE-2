<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the administrator and the eight demonstration equipment records.
     * Running this again updates the same rows instead of duplicating them.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            EquipmentSeeder::class,
        ]);
    }
}
