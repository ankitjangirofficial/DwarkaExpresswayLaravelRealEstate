<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'image',
        'email',
        'mobile',
        'otp',
        'reset_otp',
        'password',
        'banned',
        'status',
        'name',
        'is_avanti_user',
        'address',
        'state',
        'city',
        'pincode',
        'is_otp_verified',
        'device_id',
        'device_type',
        'device_name',
        'ref_code',
        'refer_code'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    
    public function state_name()
    {
        return $this->hasOne('App\Models\State','id','state');
    }
    public function city_name()
    {
        return $this->hasOne('App\Models\Citie','id','city');
    }
}
