<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table="locations";
    protected $fillable = [
        'name','discription','icon','slug','status'
    ];
	
	public function project()
    {
        return $this->hasMany('App\Models\Project','location_id','id');
    }
}