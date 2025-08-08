<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_image extends Model
{
    protected $table="project_images";
    protected $fillable = [
        'project_id','image','thumb'
    ];
    public function project()
    {
        return $this->hasOne('App\Models\Project','id','project_id');
    }
}