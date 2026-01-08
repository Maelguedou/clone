<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable = ['name','id_meals'];

    public function meal():HasMany
    {
        return $this->hasMany(Meal::class);
    }
}
