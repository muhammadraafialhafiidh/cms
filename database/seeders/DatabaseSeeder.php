<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SuperAdminSeeder::class,
            BidangSeeder::class,
            LayananSeeder::class,
            ContactSeeder::class,
            PageContentSeeder::class,
        ]);
    }
}
