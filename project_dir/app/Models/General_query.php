<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class General_query extends Model
{
    protected $table="general_querys";
    protected $fillable = [
        'name','email','phone','subject','message','identity','visit_date','agree_status','loan_status','project_id'
    ];
	
	public function project()
	{
		return $this->hasOne('App\Models\Project','id','project_id');
	}
}