<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meta extends Model
{
    protected $table="metas";
    protected $fillable = [
        'content_id','title','description','keyword','type'
    ];
}