<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $table="gallerys";
    protected $fillable = [
        'image','thumb','title','status',
    ];
}