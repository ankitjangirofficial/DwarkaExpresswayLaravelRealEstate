<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq_topic extends Model
{
    protected $table="faq_topics";
    protected $fillable = [
        'name','icon','slug','status'
    ];
    
    public function question()
    {
        return $this->hasMany('App\Models\Faq_question','topic_id','id');
    }
}