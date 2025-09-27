<?php

namespace Database\Seeders;

use App\Models\Color;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colors = [
            "white","black","green","yellow","gray","blue",
        ];


        foreach ($colors as $color) {
            Color::create([
                 'name' => $color
                ]);
        }
    }
}
