<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_amenitie extends Model
{
    protected $table="project_amenities";
    protected $fillable = [
        'project_id','icon','value'
    ];
    public function project()
    {
        return $this->hasOne('App\Models\Project','id','project_id');
    }
}