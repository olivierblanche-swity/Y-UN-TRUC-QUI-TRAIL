<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    /**
     * Relation plusieurs-à-un : un produit appartient à une seule catégorie.
     * La clé étrangère category_id se trouve dans la table products.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
