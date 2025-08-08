<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_detail extends Model
{
    protected $table="project_details";
    protected $fillable = [
        'project_id','name','value'
    ];
    public function project()
    {
        return $this->hasOne('App\Models\Project','id','project_id');
    }
}