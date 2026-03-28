<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DietType extends Model
{
    protected $guarded = [];

    public function Diets()
    {
        return $this->hasMany(Diet::class, 'type_id');
    }
}
