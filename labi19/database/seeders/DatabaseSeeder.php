<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\Enclosure;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $enclosures = Enclosure::factory()->count(5)->create();

        Animal::factory()
            ->count(29)
            ->recycle($enclosures)
            ->create();
    }
}
