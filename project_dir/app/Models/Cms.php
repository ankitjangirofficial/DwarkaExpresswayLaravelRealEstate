<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cms extends Model
{
    protected $table="cms_pages";
    protected $fillable = [
        'title','subtitle','description','type','subtype','box_count','box_itmes','image','permission'
    ];
    
    public function meta()
    {
        return $this->hasOne('App\Models\Meta','content_id','id');
    }
    public function box()
    {
        return $this->hasMany('App\Models\Cms_box','cms_id','id');
    }
}