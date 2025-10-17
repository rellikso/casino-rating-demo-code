<?php

namespace Database\Seeders;

use App\Models\Platform;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlatformSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Platform::create(['title' => 'Desktop']);
        Platform::create(['title' => 'Mobile']);
        Platform::create(['title' => 'Tablet']);
    }
}
