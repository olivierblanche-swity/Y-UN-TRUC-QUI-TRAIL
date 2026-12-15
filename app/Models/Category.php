<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /**
     * Relation un-à-plusieurs : une catégorie possède plusieurs articles.
     * La clé étrangère category_id se trouve dans la table posts.
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /**
     * Relation un-à-plusieurs : une catégorie possède plusieurs produits.
     * La clé étrangère category_id se trouve dans la table products.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
