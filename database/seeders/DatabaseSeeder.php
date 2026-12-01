<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            CategorySeeder::class,
            CascadeDataSeeder::class,
            SparePartSeeder::class,
            UserAssetSeeder::class,
        ]);
    }
}
