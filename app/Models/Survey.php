<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    protected $guarded = [];

    public function Choices()
    {
        $choices = json_decode($this->answers);
        sort($choices);
        return $choices;
    }
}
