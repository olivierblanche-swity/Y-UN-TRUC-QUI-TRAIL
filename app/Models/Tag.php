<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    /**
     * Relation plusieurs-à-plusieurs : un tag est associé à plusieurs articles,
     * et un article peut posséder plusieurs tags.
     * La table pivot post_tag relie post_id et tag_id.
     */
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }
}
