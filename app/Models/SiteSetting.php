<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'hero_title', 'hero_subtitle', 'contact_email', 
        'studio_address', 'instagram_url', 'linkedin_url', 'behance_url'
    ];
}
