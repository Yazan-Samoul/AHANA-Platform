<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $guarded = [];

    public function Trainer()
    {
        return $this->belongsTo(Trainer::class);
    }
    public function Section()
    {
        return $this->belongsTo(Section::class);
    }
    public function Images()
    {
        return $this->hasMany(ArticleImage::class, 'article_id');
    }
}
