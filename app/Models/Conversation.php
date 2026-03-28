<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $guarded = [];

    public function Customer()
    {
        return $this->belongsTo(Customer::class, 'cus_id');
    }
    public function Trainer()
    {
        return $this->belongsTo(Trainer::class, 'trainer_id');
    }
    public function Messages()
    {
        return $this->hasMany(ConversationMessage::class, 'conv_id');
    }
    public function getLastMessageAttribute()
    {
        return $this->Messages()->whereNotNull('msg')->latest('id')->first();
    }
}
