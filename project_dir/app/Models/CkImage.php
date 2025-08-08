<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CkImage extends Model
{
    protected $table="ck_images";
    protected $fillable = [
        'image','thumb','post_id'
    ];
    
    public function post()
    {
        return $this->hasOne('App\Models\Blog_post','id','post_id');
    }
}
