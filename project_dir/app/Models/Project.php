<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table="projects";
    protected $fillable = [
        'title','slug','short_description','description','price','cat_id','location_id','location_image','location_url','bed','bath','area','status',
    ];
    public function image()
    {
        return $this->hasMany('App\Models\Project_image','project_id','id');
    }
    public function first_image()
    {
        return $this->hasOne('App\Models\Project_image','project_id','id');
    }
    public function advantage()
    {
        return $this->hasMany('App\Models\Project_advantage','project_id','id');
    }
    public function amenitie()
    {
        return $this->hasMany('App\Models\Project_amenitie','project_id','id');
    }
	public function detail()
    {
        return $this->hasMany('App\Models\Project_detail','project_id','id');
    }
	public function feature()
    {
        return $this->hasMany('App\Models\Project_feature','project_id','id');
    }
    public function category()
    {
        return $this->hasOne('App\Models\Category','id','cat_id');
    }
    public function location()
    {
        return $this->hasOne('App\Models\Location','id','location_id');
    }
}