<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ingredient extends Model
{
    protected $fillable = ['name'];

    public function meal():BelongsToMany
    {
        return $this->belongsToMany(Meal::class,'ingredient_meal');
    }
}

