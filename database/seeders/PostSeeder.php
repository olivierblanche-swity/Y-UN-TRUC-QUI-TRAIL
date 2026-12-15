<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            ['Recette Chili Sin Carne', 'Vegan Style', '<p>Faites revenir un oignon et un poivron dans une cocotte. Ajoutez des haricots rouges, du maïs, des tomates concassées et du cumin. Laissez mijoter et servez avec du riz.</p>'],
            ['Le tour des Écrins', 'Wild Life', '<p>Un carnet de randonnée entre vallées et cols. Préparer les étapes, consulter les conditions locales et respecter les espaces protégés font partie du voyage.</p>'],
            ['Barres maison dattes et avoine', 'Vegan Style', '<p>Mixez des dattes dénoyautées avec des flocons d’avoine et de la purée de cacahuètes. Tassez dans un moule, réfrigérez puis découpez en barres à emporter.</p>'],
            ['Curry de lentilles corail au bivouac', 'Vegan Style', '<p>Faites cuire des lentilles corail avec du lait de coco, du curry et des légumes émincés. Servez avec de la semoule pour un repas végétal convivial.</p>'],
            ['Bowl de quinoa et pois chiches', 'Vegan Style', '<p>Assemblez du quinoa cuit, des pois chiches, des carottes râpées et du concombre. Ajoutez une sauce au tahini, au citron et à l’eau.</p>'],
            ['Porridge végétal pomme cannelle', 'Vegan Style', '<p>Chauffez des flocons d’avoine dans une boisson au soja. Ajoutez une pomme coupée, de la cannelle et quelques noix.</p>'],
            ['Première boucle trail en forêt', 'Trail et entraînement', '<p>Choisissez une courte boucle balisée et alternez course et marche selon vos sensations. Emportez de l’eau et prévenez un proche de votre parcours.</p>'],
            ['Apprivoiser les montées en trail', 'Trail et entraînement', '<p>Sur une côte familière, explorez une foulée plus courte et la marche active. Le but de cette sortie est de découvrir un rythme confortable.</p>'],
            ['Une sortie longue au fil des saisons', 'Trail et entraînement', '<p>Préparez votre itinéraire et une possibilité de retour plus court. Adaptez votre équipement à la météo annoncée et gardez le plaisir de la découverte.</p>'],
            ['Courir au lever du jour', 'Wild Life', '<p>Une sortie matinale permet de regarder autrement les sentiers familiers. Restez sur les chemins autorisés et laissez de la distance avec les animaux.</p>'],
            ['Préparer un sac de trail léger', 'Équipement responsable', '<p>Regroupez eau, protection contre la pluie, téléphone et matériel adapté au parcours. Vérifiez le contenu avant de partir et évitez les objets inutiles.</p>'],
            ['Ravitaillement sans emballages jetables', 'Équipement responsable', '<p>Préparez des portions maison dans des contenants réutilisables. Rapportez tous vos déchets et nettoyez votre matériel au retour.</p>'],
        ];

        foreach ($posts as [$title, $category, $content]) {
            DB::table('posts')->updateOrInsert(['title' => $title], [
                'content' => $content,
                'picture' => null,
                'category_id' => DB::table('categories')->where('name', $category)->sole()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
