<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Ingredient::create([

            'name'=>'Milk'
        ]);

        Ingredient::create([
            'name'=>'Sugar'
        ]);

        Ingredient::create([
            'name'=>'Flour'
        ]);
        Ingredient::create([
            'name'=>'Eggs'
        ]);
        Ingredient::create([
            'name'=>'Butter'
        ]);

        Ingredient::create([
            'name'=>'Sat'
        ]);
        Ingredient::create([
            'name'=>'Backing Powder'
        ]);
    }
}
