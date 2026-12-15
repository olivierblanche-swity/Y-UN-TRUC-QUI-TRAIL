<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Post extends Model
{
    /**
     * Relation plusieurs-à-un : un article appartient à une seule catégorie.
     * La clé étrangère category_id se trouve dans la table posts.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relation plusieurs-à-plusieurs : un article possède plusieurs tags,
     * et un tag peut être associé à plusieurs articles.
     * La table pivot post_tag relie post_id et tag_id.
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }
}
