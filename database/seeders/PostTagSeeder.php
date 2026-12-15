<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostTagSeeder extends Seeder
{
    public function run(): void
    {
        $postTags = [
            'Recette Chili Sin Carne' => ['#vegan-diet', '#summer'],
            'Le tour des Écrins' => ['#trek', '#mountain'],
            'Barres maison dattes et avoine' => ['#vegan-diet', '#recette-vegane'],
            'Curry de lentilles corail au bivouac' => ['#vegan-diet', '#bivouac'],
            'Bowl de quinoa et pois chiches' => ['#vegan-diet', '#recuperation'],
            'Porridge végétal pomme cannelle' => ['#vegan-diet', '#recette-vegane'],
            'Première boucle trail en forêt' => ['#trail', '#foret'],
            'Apprivoiser les montées en trail' => ['#trail', '#endurance'],
            'Une sortie longue au fil des saisons' => ['#trail', '#endurance'],
            'Courir au lever du jour' => ['#foret', '#summer'],
            'Préparer un sac de trail léger' => ['#equipement', '#trail'],
            'Ravitaillement sans emballages jetables' => ['#zero-dechet', '#recette-vegane'],
        ];

        foreach ($postTags as $title => $tags) {
            $postId = DB::table('posts')->where('title', $title)->sole()->id;

            foreach ($tags as $tag) {
                DB::table('post_tag')->updateOrInsert([
                    'post_id' => $postId,
                    'tag_id' => DB::table('tags')->where('name', $tag)->sole()->id,
                ], [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
