<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin_setting extends Model
{
    protected $table="admin_settings";
    protected $fillable = [
        'site_name', 'site_logo', 'tag_line', 'profile_logo', 'fav_icon', 'watermark', 'photo_logo', 'admin_name', 'web_message', 'company_address', 'terms_condition','privacy_policy','about','gst_number','mobile','support_mobile','email','support_email','fb_token','tax','maximum_module','linkedin','instagram','facebook','youtube','twitter'
    ];
}
