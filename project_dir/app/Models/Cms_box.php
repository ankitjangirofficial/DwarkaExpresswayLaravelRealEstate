<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cms_box extends Model
{
    protected $table="cms_boxes";
    protected $fillable = [
        'cms_id','icon','title','description'
    ];
    
    public function cms()
    {
        return $this->hasOne('App\Models\Cms','id','cms_id');
    }
}