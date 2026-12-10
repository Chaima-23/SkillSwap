<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'description', 'icon', 'color'])]
class Category extends Model
{
    public function skills()
    {
        return $this->hasMany(Skill::class);
    }

    // Offres de la catégorie : categories -> skills -> offers
    public function offers()
    {
        return $this->hasManyThrough(Offer::class, Skill::class);
    }
}
