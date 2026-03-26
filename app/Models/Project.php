<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'client_name', 
        'image_path', 'description', 'is_featured'
    ];
}
