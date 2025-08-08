<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $table="enquirys";
    protected $fillable = [
        'university_id','name','email','mobile','dob','message','type'
    ];
    public function university()
    {
        return $this->hasOne('App\Models\University', 'id', 'university_id');
    }
}