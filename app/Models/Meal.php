<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Meal extends Model
{
    protected $fillable = ['name','price'];

    public function ingredient():BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class,'ingredient_meal');
    }
    public function menu():BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }
} 
