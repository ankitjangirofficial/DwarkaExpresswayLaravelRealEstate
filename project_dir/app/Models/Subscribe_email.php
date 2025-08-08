<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscribe_email extends Model
{
    protected $table="subscribe_emails";
    protected $fillable = [
        'email','status',
    ];
}