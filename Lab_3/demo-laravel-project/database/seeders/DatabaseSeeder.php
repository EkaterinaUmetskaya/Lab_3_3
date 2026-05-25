<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use EkaterinaUmetskaya\FlowerSuite\Database\Seeders\FlowerSuiteSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(FlowerSuiteSeeder::class);
    }
}
