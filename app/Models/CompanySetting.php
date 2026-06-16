<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [
        'company_name',
        'phone_primary',
        'phone_secondary',
        'whatsapp',
        'email',
        'address',
        'city',
        'state',
        'google_maps_embed',
        'instagram_url',
        'facebook_url',
        'site_url',
        'logo_path',
        'favicon_path',
    ];
}
