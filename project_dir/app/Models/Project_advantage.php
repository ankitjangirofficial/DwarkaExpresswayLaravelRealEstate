<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_advantage extends Model
{
    protected $table="project_advantages";
    protected $fillable = [
        'project_id','value'
    ];
    public function project()
    {
        return $this->hasOne('App\Models\Project','id','project_id');
    }
}