<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            'Asgabat',
            'Ahal',
            'Mary',
            'Lebap',
            'Balkan',
            'Dasoguz',
        ];

        foreach ($locations as $location) {
            Location::create([
                'name'=> $location
                ]);
        }
    }
}
