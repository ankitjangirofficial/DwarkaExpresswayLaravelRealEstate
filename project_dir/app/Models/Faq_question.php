<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq_question extends Model
{
    protected $table="faq_questions";
    protected $fillable = [
        'topic_id','name','description','status'
    ];
    
    public function topic()
    {
        return $this->hasMany('App\Models\Faq_topic','id','topic_id');
    }
}