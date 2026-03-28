<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;


class Trainer extends Authenticatable
{
    protected $guarded = [];

    public function Section()
    {
        return $this->belongsTo(Section::class);
    }

    protected $hidden = [
        'password',
    ];
}
