<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['#vegan-diet', '#summer', '#trek', '#mountain', '#trail', '#recette-vegane', '#endurance', '#zero-dechet', '#equipement', '#foret', '#recuperation', '#bivouac'] as $name) {
            DB::table('tags')->updateOrInsert(['name' => $name], [
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
