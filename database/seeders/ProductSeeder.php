<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['Sac à dos 40L Trailwood', '89.00', 'Wild Life'],
            ['Gourde isotherme 750ml', '24.90', 'Vegan Style'],
            ['Bâtons de marche carbone', '59.00', 'Wild Life'],
            ['Barres véganes dattes et cacao - lot de 6', '12.50', 'Vegan Style'],
            ['Granola avoine et graines 500g', '7.90', 'Vegan Style'],
            ['Purée de cacahuètes 350g', '5.60', 'Vegan Style'],
            ['Chili végétal déshydraté', '8.90', 'Vegan Style'],
            ['Curry de lentilles déshydraté', '8.50', 'Vegan Style'],
            ['Gilet de trail 8L', '69.90', 'Équipement responsable'],
            ['Flasque souple 500ml', '14.90', 'Équipement responsable'],
            ['Boîte à collation réutilisable', '11.00', 'Équipement responsable'],
            ['Tour de cou en fibres recyclées', '16.90', 'Équipement responsable'],
        ];

        foreach ($products as [$name, $price, $category]) {
            DB::table('products')->updateOrInsert(['name' => $name], [
                'price' => $price,
                'picture' => null,
                'category_id' => DB::table('categories')->where('name', $category)->sole()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
