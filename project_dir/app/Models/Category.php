<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table="categorys";
    protected $fillable = [
        'name','discription','icon','slug','meta_title','meta_description','meta_keyword','is_featured','status'
    ];
	
	public function project()
    {
        return $this->hasMany('App\Models\Project','cat_id','id');
    }
}